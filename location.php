<?php

include "../database.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../admin/login.php");
    exit;
}

if (isset($_POST["id"])) {

    $id = $_POST["id"];

    $sql = "UPDATE alerts
            SET acknowledged = 1
            WHERE id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
}

header("Location: index.php");

exit;

?>