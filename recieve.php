<?php

include "database.php";

header("Content-Type: application/json");

// Older single-alert endpoint. New sticks should use device_api.php.
// Like device_api.php, it requires the device's own key.

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid data"
    ]);
    exit;
}

$device_code = $data["device_code"] ?? "";
$alert_type = $data["alert_type"] ?? "";
$message = $data["message"] ?? "";

if ($device_code === "" || $alert_type === "") {
    echo json_encode([
        "success" => false,
        "message" => "device_code and alert_type are required"
    ]);
    exit;
}

$stmt = $pdo->prepare(
    "SELECT id, api_key FROM devices WHERE device_code = ?"
);

$stmt->execute([$device_code]);

$device = $stmt->fetch(PDO::FETCH_ASSOC);

$device_key = (string)($data["device_key"] ?? "");

if (!$device || !hash_equals((string)$device["api_key"], $device_key)) {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "Unknown device or wrong key"
    ]);
    exit;
}

$stmt = $pdo->prepare(
    "INSERT INTO alerts
     (device_id, alert_type, message, severity)
     VALUES (?, ?, ?, ?)"
);

$severity = "Warning";

if ($alert_type == "SOS" || $alert_type == "Fall detected") {
    $severity = "Urgent";
}

$stmt->execute([
    $device["id"],
    $alert_type,
    $message,
    $severity
]);

$update = $pdo->prepare(
    "UPDATE devices SET last_seen = NOW()
     WHERE id = ?"
);

$update->execute([$device["id"]]);

echo json_encode([
    "success" => true,
    "message" => "Alert received successfully"
]);

?>