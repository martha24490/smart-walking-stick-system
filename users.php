<?php

include "database.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

function field($name) {
    $value = trim($_POST[$name] ?? "");
    return $value === "" ? null : $value;
}

if (isset($_POST["add_user"]) || isset($_POST["update_user"])) {

    $values = [
        field("full_name"),
        field("phone"),
        field("emergency_contact"),
        field("emergency_relationship"),
        field("emergency_phone"),
    ];

    if (isset($_POST["update_user"])) {
        $sql = "UPDATE users
                SET full_name = ?, phone = ?, emergency_contact = ?,
                    emergency_relationship = ?, emergency_phone = ?
                WHERE id = ?";
        $values[] = (int)$_POST["id"];
    } else {
        $sql = "INSERT INTO users
                (full_name, phone, emergency_contact,
                 emergency_relationship, emergency_phone)
                VALUES (?, ?, ?, ?, ?)";
    }

    $stmt = $pdo->prepare($sql);

    $stmt->execute($values);

    header("Location: users.php");
    exit;
}

// Editing an existing user?
$editing = null;

if (isset($_GET["edit"])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([(int)$_GET["edit"]]);
    $editing = $stmt->fetch() ?: null;
}

$users = $pdo->query(
    "SELECT * FROM users ORDER BY id DESC"
)->fetchAll(PDO::FETCH_ASSOC);

function value($user, $key) {
    return htmlspecialchars($user[$key] ?? "");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php include "nav.php"; ?>

<div class="main">

    <h1>Manage Users</h1>

    <div class="panel">

        <h2><?php echo $editing ? "Edit User" : "Register New User"; ?></h2>

        <form method="POST" action="users.php">

            <?php if ($editing): ?>
                <input type="hidden" name="id" value="<?php echo (int)$editing["id"]; ?>">
            <?php endif; ?>

            <h3>Person using the stick</h3>

            <input type="text"
                   name="full_name"
                   placeholder="Full name"
                   value="<?php echo value($editing, "full_name"); ?>"
                   required>

            <input type="tel"
                   name="phone"
                   placeholder="Their phone number"
                   value="<?php echo value($editing, "phone"); ?>">

            <h3>Emergency contact</h3>

            <input type="text"
                   name="emergency_contact"
                   placeholder="Contact name"
                   value="<?php echo value($editing, "emergency_contact"); ?>">

            <input type="text"
                   name="emergency_relationship"
                   placeholder="Relationship (e.g. Daughter)"
                   value="<?php echo value($editing, "emergency_relationship"); ?>">

            <input type="tel"
                   name="emergency_phone"
                   placeholder="Contact phone (e.g. +2567...)"
                   value="<?php echo value($editing, "emergency_phone"); ?>">

            <br>

            <?php if ($editing): ?>
                <button type="submit" name="update_user">Save Changes</button>
                <a href="users.php">Cancel</a>
            <?php else: ?>
                <button type="submit" name="add_user">Register User</button>
            <?php endif; ?>

        </form>

    </div>

    <div class="panel">

        <h2>Registered Users</h2>

        <div class="table-scroll">
        <table>

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Emergency Contact</th>
                <th>Relationship</th>
                <th>Contact Phone</th>
                <th></th>
            </tr>

            <?php foreach ($users as $user): ?>

            <tr>

                <td><?php echo $user["id"]; ?></td>

                <td><?php echo value($user, "full_name"); ?></td>

                <td><?php echo value($user, "phone"); ?></td>

                <td><?php echo value($user, "emergency_contact"); ?></td>

                <td><?php echo value($user, "emergency_relationship"); ?></td>

                <td>
                    <?php if (!empty($user["emergency_phone"])): ?>
                        <?php echo value($user, "emergency_phone"); ?>
                    <?php else: ?>
                        <span class="missing">Missing</span>
                    <?php endif; ?>
                </td>

                <td><a href="users.php?edit=<?php echo (int)$user["id"]; ?>">Edit</a></td>

            </tr>

            <?php endforeach; ?>

        </table>
        </div>

    </div>

</div>

</body>
</html>
