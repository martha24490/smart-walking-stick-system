-- Safe to run more than once. Used by startup.sh on Render.

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    emergency_contact VARCHAR(100),
    emergency_phone VARCHAR(20) NULL,
    emergency_relationship VARCHAR(50) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS devices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    device_code VARCHAR(50) UNIQUE,
    user_id INT,
    status VARCHAR(30) DEFAULT 'Active',
    battery_percent INT DEFAULT 100,
    last_seen DATETIME,
    api_key VARCHAR(64) NULL,
    front_cm INT NULL,
    left_cm INT NULL,
    right_cm INT NULL,
    low_battery_alerted TINYINT NOT NULL DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS alerts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    device_id INT,
    alert_type VARCHAR(100),
    message TEXT,
    severity VARCHAR(30),
    acknowledged TINYINT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (device_id) REFERENCES devices(id)
);

-- Demo seed data. Change the admin password after your first login.
INSERT INTO admins (username, password)
VALUES ('admin', 'admin123')
ON DUPLICATE KEY UPDATE username = username;

-- Seed rows must only use the original columns: on an existing database this
-- file runs before schema.php adds newer columns (see ensure_device_schema).
INSERT INTO users (full_name, phone, emergency_contact)
SELECT 'Demo User', '0700000000', 'Demo Contact'
WHERE NOT EXISTS (
    SELECT 1 FROM users WHERE full_name = 'Demo User'
);

INSERT INTO devices (device_code, user_id, status, battery_percent)
SELECT 'SW001', id, 'Active', 90
FROM users
WHERE full_name = 'Demo User'
  AND NOT EXISTS (
      SELECT 1 FROM devices WHERE device_code = 'SW001'
  );
