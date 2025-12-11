-- Taxi Service Management Database (Group 4 & 8)

CREATE DATABASE IF NOT EXISTS taxi_management;
USE taxi_management;

-- Taxi Drivers
CREATE TABLE IF NOT EXISTS taxi_drivers (
    driver_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20),
    license_number VARCHAR(50) UNIQUE NOT NULL,
    experience_years INT DEFAULT 0,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Taxi Vehicles
CREATE TABLE IF NOT EXISTS taxi_vehicles (
    vehicle_id INT AUTO_INCREMENT PRIMARY KEY,
    type VARCHAR(50) NOT NULL, -- e.g., Sedan, SUV, Van
    capacity INT NOT NULL,
    registration_number VARCHAR(50) UNIQUE,
    rate_per_km DECIMAL(10,2) NOT NULL DEFAULT 1.50,
    status ENUM('available','unavailable','maintenance') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Service Offerings (exposed to consumers)
CREATE TABLE IF NOT EXISTS taxi_service_offerings (
    offering_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL, -- e.g., City Ride, Airport Transfer
    description TEXT,
    vehicle_type VARCHAR(50) NOT NULL,
    capacity INT NOT NULL,
    rate_per_km DECIMAL(10,2) NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Taxi Bookings
CREATE TABLE IF NOT EXISTS taxi_bookings (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    pickup_location VARCHAR(255) NOT NULL,
    destination VARCHAR(255) NOT NULL,
    pickup_time DATETIME NOT NULL,
    passengers INT NOT NULL DEFAULT 1,
    status ENUM('pending','confirmed','completed','cancelled') DEFAULT 'pending',
    estimated_cost DECIMAL(10,2) DEFAULT 0.00,
    assigned_driver_id INT NULL,
    assigned_vehicle_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (assigned_driver_id) REFERENCES taxi_drivers(driver_id) ON DELETE SET NULL,
    FOREIGN KEY (assigned_vehicle_id) REFERENCES taxi_vehicles(vehicle_id) ON DELETE SET NULL
);

-- Seed sample drivers
INSERT INTO taxi_drivers (name, email, phone, license_number, experience_years)
VALUES
('John Doe', 'john.doe@taxi.com', '+123456780', 'LIC-12345', 5),
('Jane Smith', 'jane.smith@taxi.com', '+123456781', 'LIC-67890', 3);

-- Seed sample vehicles
INSERT INTO taxi_vehicles (type, capacity, registration_number, rate_per_km)
VALUES
('Sedan', 4, 'REG-ABC-123', 1.50),
('SUV', 6, 'REG-XYZ-789', 2.00),
('Van', 8, 'REG-VAN-456', 2.50);

-- Seed service offerings
INSERT INTO taxi_service_offerings (name, description, vehicle_type, capacity, rate_per_km)
VALUES
('City Ride', 'Standard city ride service', 'Sedan', 4, 1.50),
('Airport Transfer', 'Dedicated airport pickup and drop-off', 'SUV', 6, 2.00),
('Group Shuttle', 'Group transport for events', 'Van', 8, 2.50);