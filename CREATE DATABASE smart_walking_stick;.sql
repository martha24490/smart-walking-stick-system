CREATE DATABASE smart_walking_stick;
USE smart_walking_stick;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    emergency_contact VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE devices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    device_code VARCHAR(50) UNIQUE,
    user_id INT,
    status VARCHAR(30) DEFAULT 'Active',
    battery_percent INT DEFAULT 100,
    last_seen DATETIME,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE alerts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    device_id INT,
    alert_type VARCHAR(100),
    message TEXT,
    severity VARCHAR(30),
    acknowledged TINYINT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (device_id) REFERENCES devices(id)
);

INSERT INTO admins (username, password)
VALUES ('admin', 'admin123');

INSERT INTO users (full_name, phone, emergency_contact)
VALUES ('Demo User', '0700000000', 'Emergency Contact');

INSERT INTO devices (device_code, user_id, status, battery_percent)
VALUES ('SW001', 1, 'Active', 90);