<?php

include "../database.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST["add_user"])) {

    $name = $_POST["full_name"];
    $phone = $_POST["phone"];
    $contact = $_POST["emergency_contact"];

    $sql = "INSERT INTO users
            (full_name, phone, emergency_contact)
            VALUES (?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$name, $phone, $contact]);

    header("Location: manage_users.php");
    exit;
}

$users = $pdo->query(
    "SELECT * FROM users ORDER BY id DESC"
)->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<?php include "nav.php"; ?>

<div class="main">

    <h1>Manage Users</h1>

    <div class="panel">

        <h2>Register New User</h2>

        <form method="POST">

            <input type="text"
                   name="full_name"
                   placeholder="Full name"
                   required>

            <input type="text"
                   name="phone"
                   placeholder="Phone number">

            <input type="text"
                   name="emergency_contact"
                   placeholder="Emergency contact">

            <button type="submit" name="add_user">
                Register User
            </button>

        </form>

    </div>

    <div class="panel">

        <h2>Registered Users</h2>

        <table>

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Emergency Contact</th>
            </tr>

            <?php foreach ($users as $user): ?>

            <tr>

                <td><?php echo $user["id"]; ?></td>

                <td><?php echo htmlspecialchars($user["full_name"]); ?></td>

                <td><?php echo htmlspecialchars($user["phone"] ?? ""); ?></td>

                <td><?php echo htmlspecialchars($user["emergency_contact"] ?? ""); ?></td>

            </tr>

            <?php endforeach; ?>

        </table>

    </div>

</div>

</body>
</html>