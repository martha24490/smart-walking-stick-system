<?php

include "../database.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../admin/login.php");
    exit;
}

$sql = "SELECT alerts.*, devices.device_code
        FROM alerts
        LEFT JOIN devices
        ON alerts.device_id = devices.id
        ORDER BY alerts.created_at DESC";

$alerts = $pdo->query($sql)->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Alerts</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<?php include "../admin/nav.php"; ?>

<div class="main">

    <h1>System Alerts</h1>

    <div class="panel">

        <table>

            <tr>
                <th>Device</th>
                <th>Alert Type</th>
                <th>Message</th>
                <th>Severity</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php foreach ($alerts as $alert): ?>

            <tr>

                <td><?php echo htmlspecialchars($alert["device_code"] ?? "Unknown"); ?></td>

                <td><?php echo htmlspecialchars($alert["alert_type"]); ?></td>

                <td><?php echo htmlspecialchars($alert["message"]); ?></td>

                <td><?php echo htmlspecialchars($alert["severity"]); ?></td>

                <td><?php echo $alert["created_at"]; ?></td>

                <td>
                    <?php
                    echo $alert["acknowledged"]
                    ? "Acknowledged"
                    : "Pending";
                    ?>
                </td>

                <td>

                    <?php if (!$alert["acknowledged"]): ?>

                    <form method="POST" action="acknowledge.php">

                        <input type="hidden"
                               name="id"
                               value="<?php echo $alert["id"]; ?>">

                        <button type="submit">
                            Acknowledge
                        </button>

                    </form>

                    <?php endif; ?>

                </td>

            </tr>

            <?php endforeach; ?>

        </table>

    </div>

</div>

</body>
</html>