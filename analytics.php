<?php

include "../database.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

$totalUsers = $pdo->query(
    "SELECT COUNT(*) FROM users"
)->fetchColumn();

$totalDevices = $pdo->query(
    "SELECT COUNT(*) FROM devices"
)->fetchColumn();

$totalAlerts = $pdo->query(
    "SELECT COUNT(*) FROM alerts"
)->fetchColumn();

$alertTypes = $pdo->query(
    "SELECT alert_type, COUNT(*) AS total
     FROM alerts
     GROUP BY alert_type"
)->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Analytics</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<?php include "nav.php"; ?>

<div class="main">

    <h1>System Analytics</h1>

    <div class="cards">

        <div class="card">
            <h3>Total Users</h3>
            <h1><?php echo $totalUsers; ?></h1>
        </div>

        <div class="card">
            <h3>Total Devices</h3>
            <h1><?php echo $totalDevices; ?></h1>
        </div>

        <div class="card">
            <h3>Total Alerts</h3>
            <h1><?php echo $totalAlerts; ?></h1>
        </div>

    </div>

    <div class="panel">

        <h2>Alerts by Type</h2>

        <table>

            <tr>
                <th>Alert Type</th>
                <th>Total</th>
            </tr>

            <?php foreach ($alertTypes as $type): ?>

            <tr>

                <td>
                    <?php echo htmlspecialchars($type["alert_type"]); ?>
                </td>

                <td>
                    <?php echo $type["total"]; ?>
                </td>

            </tr>

            <?php endforeach; ?>

        </table>

    </div>

</div>

</body>
</html>