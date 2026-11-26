<?php

include "../database.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

$reports = $pdo->query(
    "SELECT alerts.*, devices.device_code
     FROM alerts
     LEFT JOIN devices ON alerts.device_id = devices.id
     ORDER BY alerts.created_at DESC"
)->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Reports</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<?php include "nav.php"; ?>

<div class="main">

    <h1>System Reports</h1>

    <button onclick="window.print()">
        Print Report
    </button>

    <div class="panel">

        <table>

            <tr>
                <th>Device</th>
                <th>Alert</th>
                <th>Message</th>
                <th>Severity</th>
                <th>Date</th>
            </tr>

            <?php foreach ($reports as $report): ?>

            <tr>

                <td><?php echo htmlspecialchars($report["device_code"] ?? "Unknown"); ?></td>

                <td><?php echo htmlspecialchars($report["alert_type"]); ?></td>

                <td><?php echo htmlspecialchars($report["message"]); ?></td>

                <td><?php echo htmlspecialchars($report["severity"]); ?></td>

                <td><?php echo $report["created_at"]; ?></td>

            </tr>

            <?php endforeach; ?>

        </table>

    </div>

</div>

</body>
</html>