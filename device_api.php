<?php

/*
 * The single entry point for walking sticks - real (ESP32) or simulated.
 *
 * POST JSON:
 * {
 *   "device_code": "SW001",
 *   "device_key":  "<key shown on the Devices page>",
 *   "front": 120, "left": 200, "right": 45,   // distances in cm
 *   "battery": 86,                           // percent
 *   "sos": 0,                                // 1 while SOS is pressed
 *   "fall": 0                                // 1 when a fall is detected
 * }
 */

include "database.php";

header("Content-Type: application/json");
header("Cache-Control: no-store");

function respond($code, $payload) {
    http_response_code($code);
    echo json_encode($payload);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    respond(405, ["success" => false, "message" => "Use POST"]);
}

$data = json_decode(file_get_contents("php://input"), true);
if (!is_array($data)) {
    respond(400, ["success" => false, "message" => "Invalid JSON"]);
}

$code = trim((string)($data["device_code"] ?? ""));
$key = (string)($data["device_key"] ?? "");

if ($code === "" || $key === "") {
    respond(400, ["success" => false, "message" => "device_code and device_key are required"]);
}

$stmt = $pdo->prepare("SELECT * FROM devices WHERE device_code = ?");
$stmt->execute([$code]);
$device = $stmt->fetch();

if (!$device || !hash_equals((string)$device["api_key"], $key)) {
    respond(401, ["success" => false, "message" => "Unknown device or wrong key"]);
}

// Read and clamp sensor values. Missing distances are stored as NULL.
function distance($value) {
    if ($value === null || $value === "" || !is_numeric($value)) {
        return null;
    }
    return max(0, min(400, (int)$value));
}

$front = distance($data["front"] ?? null);
$left = distance($data["left"] ?? null);
$right = distance($data["right"] ?? null);

$battery = isset($data["battery"]) && is_numeric($data["battery"])
    ? max(0, min(100, (int)$data["battery"]))
    : (int)$device["battery_percent"];

$sos = !empty($data["sos"]);
$fall = !empty($data["fall"]);

$deviceId = (int)$device["id"];
$created = [];

function add_alert($pdo, $deviceId, $type, $message, $severity) {
    $stmt = $pdo->prepare(
        "INSERT INTO alerts (device_id, alert_type, message, severity)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([$deviceId, $type, $message, $severity]);
}

// Only one SOS / fall alert per device per minute while it is still pending,
// so a held button (sent several times a second) does not flood the dashboard.
function recent_pending($pdo, $deviceId, $type) {
    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM alerts
         WHERE device_id = ? AND alert_type = ? AND acknowledged = 0
           AND created_at >= NOW() - INTERVAL 60 SECOND"
    );
    $stmt->execute([$deviceId, $type]);
    return $stmt->fetchColumn() > 0;
}

$readings = sprintf(
    "Front %s cm, Left %s cm, Right %s cm, Battery %d%%",
    $front ?? "-", $left ?? "-", $right ?? "-", $battery
);

if ($sos && !recent_pending($pdo, $deviceId, "SOS")) {
    add_alert($pdo, $deviceId, "SOS", "SOS button pressed. $readings", "Urgent");
    $created[] = "SOS";
}

if ($fall && !recent_pending($pdo, $deviceId, "Fall detected")) {
    add_alert($pdo, $deviceId, "Fall detected", "Possible fall detected. $readings", "Urgent");
    $created[] = "Fall detected";
}

// Low battery: alert once when it drops below the limit, re-arm after charging.
$lowAlerted = (int)$device["low_battery_alerted"];
if ($battery < LOW_BATTERY_PERCENT && !$lowAlerted) {
    add_alert($pdo, $deviceId, "Low battery", "Battery is at $battery%. Please charge the stick.", "Warning");
    $created[] = "Low battery";
    $lowAlerted = 1;
} elseif ($battery >= LOW_BATTERY_RESET_PERCENT) {
    $lowAlerted = 0;
}

$update = $pdo->prepare(
    "UPDATE devices
     SET front_cm = ?, left_cm = ?, right_cm = ?, battery_percent = ?,
         low_battery_alerted = ?, last_seen = NOW()
     WHERE id = ?"
);
$update->execute([$front, $left, $right, $battery, $lowAlerted, $deviceId]);

respond(200, [
    "success" => true,
    "message" => "Data received",
    "alerts_created" => $created,
]);
