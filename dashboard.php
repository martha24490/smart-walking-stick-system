<?php

include "database.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

$users = $pdo->query(
    "SELECT COUNT(*) FROM users"
)->fetchColumn();

$devices = $pdo->query(
    "SELECT COUNT(*) FROM devices"
)->fetchColumn();

$active = $pdo->query(
    "SELECT COUNT(*) FROM devices
     WHERE last_seen >= NOW() - INTERVAL " . DEVICE_ONLINE_SECONDS . " SECOND"
)->fetchColumn();

$alerts = $pdo->query(
    "SELECT COUNT(*) FROM alerts WHERE acknowledged=0"
)->fetchColumn();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php include "nav.php"; ?>

<div class="main">

    <h1>Smart Walking Stick Dashboard</h1>

    <p>Welcome, Administrator!</p>

    <div class="cards">

        <div class="card">
            <h3>Registered Users</h3>
            <h1><?php echo $users; ?></h1>
        </div>

        <div class="card">
            <h3>Registered Devices</h3>
            <h1><?php echo $devices; ?></h1>
        </div>

        <div class="card">
            <h3>Online Now</h3>
            <h1 data-live="online"><?php echo $active; ?></h1>
        </div>

        <div class="card">
            <h3>Pending Alerts</h3>
            <h1 data-live="pending"><?php echo $alerts; ?></h1>
        </div>

    </div>

    <h2>System Overview</h2>

    <p>
        This system helps monitor registered smart walking sticks
        and displays alerts received from connected devices.
    </p>

</div>

</body>
</html>