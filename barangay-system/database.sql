-- CREATE DATABASE
CREATE DATABASE IF NOT EXISTS barangay_clearance_system;
USE barangay_clearance_system;

-- USERS TABLE (for login)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'staff') DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- RESIDENTS TABLE
CREATE TABLE residents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    middle_name VARCHAR(50),
    address TEXT NOT NULL,
    birthdate DATE,
    contact_number VARCHAR(20),
    gender ENUM('Male', 'Female', 'Other'),
    civil_status ENUM('Single', 'Married', 'Widowed', 'Separated'),
    occupation VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- CLEARANCES TABLE
CREATE TABLE clearances (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resident_id INT NOT NULL,
    clearance_number VARCHAR(20) UNIQUE,
    purpose VARCHAR(255) NOT NULL,
    date_issued DATE NOT NULL,
    expiry_date DATE NOT NULL,
    remarks TEXT,
    issued_by INT NOT NULL,
    FOREIGN KEY (resident_id) REFERENCES residents(id),
    FOREIGN KEY (issued_by) REFERENCES users(id)
);

-- OFFICIALS TABLE
CREATE TABLE officials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    position VARCHAR(100) NOT NULL,
    name VARCHAR(100) NOT NULL,
    contact VARCHAR(20),
    term_start DATE,
    term_end DATE,
    is_current BOOLEAN DEFAULT TRUE,
    position_order INT DEFAULT 0
);

-- CERTIFICATES TABLE
CREATE TABLE certificates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resident_id INT NOT NULL,
    certificate_type ENUM('Residency', 'Indigency', 'Good Moral', 'Business Permit') NOT NULL,
    certificate_number VARCHAR(20) UNIQUE,
    purpose TEXT NOT NULL,
    date_issued DATE NOT NULL,
    issued_by INT NOT NULL,
    FOREIGN KEY (resident_id) REFERENCES residents(id),
    FOREIGN KEY (issued_by) REFERENCES users(id)
);

-- SAMPLE DATA INSERTION

-- DEFAULT ADMIN USER (username: admin, password: admin123)
INSERT INTO users (username, password, full_name, role) 
VALUES ('admin', 'olivar', 'Administrator', 'admin');

-- SAMPLE RESIDENTS
INSERT INTO residents (first_name, last_name, address, birthdate, contact_number, gender, civil_status) VALUES
('Juan', 'Dela Cruz', '123 Main St, Barangay 1', '1985-05-15', '09123456789', 'Male', 'Married'),
('Maria', 'Santos', '456 Oak St, Barangay 2', '1990-08-21', '09234567890', 'Female', 'Single'),
('Pedro', 'Bautista', '789 Pine St, Barangay 3', '1978-11-30', '09345678901', 'Male', 'Widowed');

-- SAMPLE OFFICIALS
INSERT INTO officials (position, name, contact, term_start, term_end, is_current) VALUES
('Barangay Captain', 'Roberto Garcia', '09112233445', '2023-01-01', '2025-12-31', TRUE),
('Barangay Secretary', 'Angelina Reyes', '09223344556', '2023-01-01', '2025-12-31', TRUE),
('Barangay Treasurer', 'Carlos Mendoza', '09334455667', '2023-01-01', '2025-12-31', TRUE);

-- SAMPLE CLEARANCE
INSERT INTO clearances (resident_id, clearance_number, purpose, date_issued, expiry_date, issued_by) VALUES
(1, 'BC-2023-001', 'Business Permit Application', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 6 MONTH), 1);

-- SAMPLE CERTIFICATE
INSERT INTO certificates (resident_id, certificate_type, certificate_number, purpose, date_issued, issued_by) VALUES
(2, 'Residency', 'RC-2023-001', 'School Enrollment', CURDATE(), 1);