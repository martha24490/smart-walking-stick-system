<?php

include "database.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

$error = "";

if (isset($_POST["register_device"])) {

    $code = trim($_POST["device_code"]);
    $user_id = $_POST["user_id"];

    $sql = "INSERT INTO devices (device_code, user_id, api_key)
            VALUES (?, ?, ?)";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$code, $user_id, generate_device_key()]);

        header("Location: devices.php");
        exit;
    } catch (PDOException $e) {
        $error = "Could not register device. Is the device code already in use?";
    }
}

$users = $pdo->query("SELECT * FROM users")->fetchAll();

$devices = $pdo->query(
    "SELECT devices.*, users.full_name,
            TIMESTAMPDIFF(SECOND, devices.last_seen, NOW()) AS seconds_ago
     FROM devices
     LEFT JOIN users ON devices.user_id = users.id"
)->fetchAll();

function cm($value) {
    return $value === null ? "-" : (int)$value . " cm";
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Devices</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php include "nav.php"; ?>

<div class="main">

    <h1>Manage Walking Sticks</h1>

    <div class="panel">

        <h2>Register Device</h2>

        <?php if ($error != ""): ?>
            <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="POST">

            <input type="text"
                   name="device_code"
                   placeholder="Device code"
                   required>

            <select name="user_id" required>

                <option value="">Select user</option>

                <?php foreach ($users as $user): ?>

                <option value="<?php echo $user["id"]; ?>">
                    <?php echo htmlspecialchars($user["full_name"]); ?>
                </option>

                <?php endforeach; ?>

            </select>

            <button name="register_device">
                Register Device
            </button>

        </form>

    </div>

    <div class="panel">

        <h2>Registered Devices</h2>

        <p>
            Each stick (real or the <a href="simulator.html" target="_blank">simulator</a>)
            connects with its <b>device code</b> and <b>device key</b>.
            Readings update live.
        </p>

        <div class="table-scroll">
        <table>

            <tr>
                <th>Device Code</th>
                <th>Device Key</th>
                <th>User</th>
                <th>Connection</th>
                <th>Front</th>
                <th>Left</th>
                <th>Right</th>
                <th>Battery</th>
                <th>Last Seen</th>
            </tr>

            <?php foreach ($devices as $device): ?>

            <?php
            $online = $device["seconds_ago"] !== null
                && (int)$device["seconds_ago"] <= DEVICE_ONLINE_SECONDS;
            ?>

            <tr data-device-id="<?php echo (int)$device["id"]; ?>">
                <td><?php echo htmlspecialchars($device["device_code"]); ?></td>
                <td><span class="device-key"><?php echo htmlspecialchars($device["api_key"] ?? ""); ?></span></td>
                <td><?php echo htmlspecialchars($device["full_name"] ?? "Unassigned"); ?></td>
                <td>
                    <span data-field="online" class="badge <?php echo $online ? "online" : "offline"; ?>">
                        <?php echo $online ? "Online" : "Offline"; ?>
                    </span>
                </td>
                <td data-field="front"><?php echo cm($device["front_cm"]); ?></td>
                <td data-field="left"><?php echo cm($device["left_cm"]); ?></td>
                <td data-field="right"><?php echo cm($device["right_cm"]); ?></td>
                <td data-field="battery"><?php echo (int)$device["battery_percent"]; ?>%</td>
                <td data-field="last_seen"><?php echo htmlspecialchars($device["last_seen"] ?? "Not connected"); ?></td>
            </tr>

            <?php endforeach; ?>

        </table>
        </div>

    </div>

</div>

</body>
</html>
