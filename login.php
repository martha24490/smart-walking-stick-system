<?php
include "database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM admins WHERE username = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$username]);

    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    $passwordOk = $admin && (
        password_verify($password, $admin["password"]) ||
        $password === $admin["password"]
    );

    if ($passwordOk) {

        $_SESSION["admin_id"] = $admin["id"];
        $_SESSION["username"] = $admin["username"];

        header("Location: dashboard.php");
        exit;

    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Smart Walking Stick Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="login-container">

    <h1>Smart Walking Stick System</h1>

    <h2>Administrator Login</h2>

    <?php if ($error != ""): ?>
        <p style="color:red;">
            <?php echo $error; ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>

    </form>

    <p style="text-align:center;margin-top:20px;">
        No stick yet? <a href="simulator.html" target="_blank">Open the Stick Simulator</a>
    </p>

</div>

</body>
</html>