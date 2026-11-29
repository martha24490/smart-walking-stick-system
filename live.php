<?php

/*
 * Live data for the admin pages (polled every few seconds by assets/js/live.js).
 */

include "database.php";

header("Content-Type: application/json");
header("Cache-Control: no-store");

if (!isset($_SESSION["admin_id"])) {
    http_response_code(401);
    echo json_encode(["success" => false, "message" => "Login required"]);
    exit;
}

$devices = $pdo->query(
    "SELECT devices.id, devices.device_code, devices.battery_percent,
            devices.front_cm, devices.left_cm, devices.right_cm,
            devices.last_seen,
            TIMESTAMPDIFF(SECOND, devices.last_seen, NOW()) AS seconds_ago
     FROM devices"
)->fetchAll();

$online = 0;
foreach ($devices as &$device) {
    $device["online"] = $device["seconds_ago"] !== null
        && (int)$device["seconds_ago"] <= DEVICE_ONLINE_SECONDS;
    if ($device["online"]) {
        $online++;
    }
}
unset($device);

$pending = (int)$pdo->query(
    "SELECT COUNT(*) FROM alerts WHERE acknowledged = 0"
)->fetchColumn();

$latest = $pdo->query(
    "SELECT alerts.id, alerts.alert_type, alerts.severity, alerts.message,
            devices.device_code, users.full_name, users.emergency_contact,
            users.emergency_relationship, users.emergency_phone
     FROM alerts
     LEFT JOIN devices ON alerts.device_id = devices.id
     LEFT JOIN users ON devices.user_id = users.id
     ORDER BY alerts.id DESC
     LIMIT 1"
)->fetch() ?: null;

echo json_encode([
    "success" => true,
    "devices" => $devices,
    "online_devices" => $online,
    "pending_alerts" => $pending,
    "latest_alert" => $latest,
]);
