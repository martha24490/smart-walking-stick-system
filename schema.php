<?php

/*
 * Small, safe-to-repeat schema upgrades so existing databases (local XAMPP
 * or the hosted MySQL) get the columns the device API needs.
 */

// A device that has not sent data for this many seconds is shown as Offline.
const DEVICE_ONLINE_SECONDS = 30;

// Battery levels for the low-battery alert (alert below LOW, re-arm at/above RESET).
const LOW_BATTERY_PERCENT = 20;
const LOW_BATTERY_RESET_PERCENT = 30;

function generate_device_key() {
    return bin2hex(random_bytes(8));
}

function ensure_device_schema(PDO $pdo) {
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;

    try {
        $columns = $pdo->query("SHOW COLUMNS FROM devices")
                       ->fetchAll(PDO::FETCH_COLUMN);

        $wanted = [
            "api_key" => "VARCHAR(64) NULL",
            "front_cm" => "INT NULL",
            "left_cm" => "INT NULL",
            "right_cm" => "INT NULL",
            "low_battery_alerted" => "TINYINT NOT NULL DEFAULT 0",
        ];

        foreach ($wanted as $name => $definition) {
            if (!in_array($name, $columns, true)) {
                $pdo->exec("ALTER TABLE devices ADD COLUMN $name $definition");
            }
        }

        // Emergency contact details for each person using a stick.
        $userColumns = $pdo->query("SHOW COLUMNS FROM users")
                           ->fetchAll(PDO::FETCH_COLUMN);

        $wantedUser = [
            "emergency_phone" => "VARCHAR(20) NULL",
            "emergency_relationship" => "VARCHAR(50) NULL",
        ];

        foreach ($wantedUser as $name => $definition) {
            if (!in_array($name, $userColumns, true)) {
                $pdo->exec("ALTER TABLE users ADD COLUMN $name $definition");
            }
        }

        // Give every device a secret key it must send with its data.
        $missing = $pdo->query(
            "SELECT id FROM devices WHERE api_key IS NULL OR api_key = ''"
        )->fetchAll(PDO::FETCH_COLUMN);

        $update = $pdo->prepare("UPDATE devices SET api_key = ? WHERE id = ?");
        foreach ($missing as $id) {
            $update->execute([generate_device_key(), $id]);
        }
    } catch (PDOException $e) {
        // Tables may not exist yet (fresh database). Do not break the page.
        error_log("Schema check failed: " . $e->getMessage());
    }
}
