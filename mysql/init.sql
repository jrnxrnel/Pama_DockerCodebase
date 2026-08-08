CREATE DATABASE IF NOT EXISTS hotel_db;
USE hotel_db;

CREATE TABLE IF NOT EXISTS reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    guest_name VARCHAR(150) NOT NULL,
    guest_email VARCHAR(150) NOT NULL,
    checkin_date DATE NOT NULL,
    checkout_date DATE NOT NULL,
    room_type_id INT NOT NULL,
    room_type_name VARCHAR(100) NOT NULL,
    notes VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO reservations (guest_name, guest_email, checkin_date, checkout_date, room_type_id, room_type_name, notes)
VALUES
('Delmart Batak Asensi', 'delmart@example.com', '2026-08-10', '2026-08-12', 1, 'Standard Room', 'Late check-in requested'),
('Bien Paldo Panzo', 'bien@example.com', '2026-08-15', '2026-08-18', 2, 'Deluxe Room', 'Extra pillows');

CREATE DATABASE IF NOT EXISTS roomtype_db;
USE roomtype_db;

CREATE TABLE IF NOT EXISTS room_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price_per_night DECIMAL(10,2) NOT NULL,
    description VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO room_types (name, price_per_night, description) VALUES
('Standard Room', 1800.00, 'Queen bed, city view'),
('Deluxe Room', 2800.00, 'King bed, balcony'),
('Suite', 4500.00, 'Separate living area, ocean view'),
('Family Room', 3200.00, 'Two queen beds, sleeps 4');

CREATE USER IF NOT EXISTS 'appuser'@'%' IDENTIFIED WITH mysql_native_password BY 'apppass';
GRANT ALL PRIVILEGES ON hotel_db.* TO 'appuser'@'%';
GRANT ALL PRIVILEGES ON roomtype_db.* TO 'appuser'@'%';
FLUSH PRIVILEGES;
