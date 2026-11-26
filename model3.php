<?php

class Alert {

    public static function getAll($pdo) {

        $sql = "SELECT * FROM alerts
                ORDER BY created_at DESC";

        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function addAlert(
        $pdo,
        $device_id,
        $type,
        $message,
        $severity
    ) {

        $sql = "INSERT INTO alerts
                (device_id, alert_type, message, severity)
                VALUES (?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            $device_id,
            $type,
            $message,
            $severity
        ]);
    }

}

?>