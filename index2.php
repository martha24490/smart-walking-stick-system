<?php

include "../database.php";

header("Content-Type: application/json");

$sql = "SELECT device_code, status, battery_percent, last_seen
        FROM devices";

$stmt = $pdo->query($sql);

$devices = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($devices, JSON_PRETTY_PRINT);

?>