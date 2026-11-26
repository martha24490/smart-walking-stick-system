<?php

include "../database.php";

header("Content-Type: application/json");

$sql = "SELECT id, full_name, phone, emergency_contact
        FROM users";

$stmt = $pdo->query($sql);

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($users, JSON_PRETTY_PRINT);

?>