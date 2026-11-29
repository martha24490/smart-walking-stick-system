<?php

include "database.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST["id"])) {
    $id = $_POST["id"];

    $stmt = $pdo->prepare(
        "UPDATE alerts SET acknowledged = 1 WHERE id = ?"
    );
    $stmt->execute([$id]);
}

header("Location: alerts.php");
exit;
