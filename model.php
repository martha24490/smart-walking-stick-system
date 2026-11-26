<?php

class User {

    public static function getAll($pdo) {

        $sql = "SELECT * FROM users ORDER BY id DESC";

        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function addUser(
        $pdo,
        $name,
        $phone,
        $contact
    ) {

        $sql = "INSERT INTO users
                (full_name, phone, emergency_contact)
                VALUES (?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            $name,
            $phone,
            $contact
        ]);
    }
}

?>