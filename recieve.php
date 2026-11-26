<?php

include "../database.php";

header("Content-Type: application/json");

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

$stmt = $pdo->prepare(
    "SELECT id FROM devices WHERE device_code = ?"
);

$stmt->execute([$device_code]);

$device = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$device) {
    echo json_encode([
        "success" => false,
        "message" => "Device not found"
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