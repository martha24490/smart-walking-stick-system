<?php

class Device {

    public static function getAll($pdo) {

        $sql = "SELECT devices.*, users.full_name
                FROM devices
                LEFT JOIN users
                ON devices.user_id = users.id";

        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

}

?>