<?php

include "database.php";
include "contacts.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

$sql = "SELECT alerts.*, devices.device_code,
               users.full_name, users.phone AS user_phone,
               users.emergency_contact, users.emergency_relationship,
               users.emergency_phone
        FROM alerts
        LEFT JOIN devices ON alerts.device_id = devices.id
        LEFT JOIN users ON devices.user_id = users.id
        ORDER BY alerts.created_at DESC, alerts.id DESC";

$alerts = $pdo->query($sql)->fetchAll();

$pending = array_filter($alerts, function ($alert) {
    return !$alert["acknowledged"];
});

function e($value, $fallback = "") {
    return htmlspecialchars($value ?? $fallback);
}

function contact_label($alert) {
    $name = $alert["emergency_contact"] ?: "Emergency contact";
    if (!empty($alert["emergency_relationship"])) {
        $name .= " (" . $alert["emergency_relationship"] . ")";
    }
    return $name;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Alerts</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body data-page="alerts">

<?php include "nav.php"; ?>

<div class="main">

    <h1>System Alerts</h1>

    <h2>Needs Attention (<?php echo count($pending); ?>)</h2>

    <?php if (!$pending): ?>
        <div class="panel">No pending alerts. Everyone is safe.</div>
    <?php endif; ?>

    <div class="alert-cards">

        <?php foreach ($pending as $alert): ?>

        <div class="alert-card <?php echo $alert["severity"] === "Urgent" ? "urgent" : "warning"; ?>">

            <div class="alert-card-head">
                <strong><?php echo e($alert["alert_type"]); ?></strong>
                <span><?php echo e($alert["severity"]); ?> &middot; <?php echo e($alert["created_at"]); ?></span>
            </div>

            <p><?php echo e($alert["message"]); ?></p>

            <div class="alert-card-people">

                <div>
                    <h4>Person</h4>
                    <p>
                        <b><?php echo e($alert["full_name"], "Unassigned device"); ?></b><br>
                        Stick: <?php echo e($alert["device_code"], "Unknown"); ?>
                    </p>
                    <?php echo contact_buttons($alert["user_phone"] ?? ""); ?>
                </div>

                <div>
                    <h4>Emergency Contact</h4>
                    <p>
                        <b><?php echo e(contact_label($alert)); ?></b><br>
                        <?php echo e($alert["emergency_phone"], "No number saved"); ?>
                    </p>
                    <?php echo contact_buttons($alert["emergency_phone"] ?? "", alert_sms_text($alert)); ?>
                </div>

            </div>

            <form method="POST" action="acknowledge.php">
                <input type="hidden" name="id" value="<?php echo (int)$alert["id"]; ?>">
                <button type="submit">Mark as Handled</button>
            </form>

        </div>

        <?php endforeach; ?>

    </div>

    <div class="panel">

        <h2>All Alerts</h2>

        <div class="table-scroll">
        <table>

            <tr>
                <th>Device</th>
                <th>Person</th>
                <th>Alert Type</th>
                <th>Message</th>
                <th>Severity</th>
                <th>Date</th>
                <th>Emergency Contact</th>
                <th>Status</th>
            </tr>

            <?php foreach ($alerts as $alert): ?>

            <tr>
                <td><?php echo e($alert["device_code"], "Unknown"); ?></td>
                <td><?php echo e($alert["full_name"], "Unassigned"); ?></td>
                <td><?php echo e($alert["alert_type"]); ?></td>
                <td><?php echo e($alert["message"]); ?></td>
                <td><?php echo e($alert["severity"]); ?></td>
                <td><?php echo e($alert["created_at"]); ?></td>
                <td>
                    <?php echo e(contact_label($alert)); ?><br>
                    <?php if (!empty($alert["emergency_phone"])): ?>
                        <a href="tel:<?php echo e(clean_phone($alert["emergency_phone"])); ?>">
                            <?php echo e($alert["emergency_phone"]); ?>
                        </a>
                    <?php endif; ?>
                </td>
                <td><?php echo $alert["acknowledged"] ? "Handled" : "Pending"; ?></td>
            </tr>

            <?php endforeach; ?>

        </table>
        </div>

    </div>

</div>

</body>
</html>
