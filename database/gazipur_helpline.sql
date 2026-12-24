CREATE DATABASE IF NOT EXISTS gazipur_helpline CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gazipur_helpline;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS train_reports;
DROP TABLE IF EXISTS bus_routes;
DROP TABLE IF EXISTS notices;
DROP TABLE IF EXISTS helplines;
DROP TABLE IF EXISTS trains;
DROP TABLE IF EXISTS buses;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    mobile VARCHAR(15) NOT NULL UNIQUE,
    birth_date DATE NOT NULL,
    email VARCHAR(100) DEFAULT NULL UNIQUE,
    address VARCHAR(200) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    status ENUM('active', 'suspended') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_role (role),
    INDEX idx_status (status)
) ENGINE=InnoDB;

CREATE TABLE trains (
    id INT AUTO_INCREMENT PRIMARY KEY,
    train_name VARCHAR(120) NOT NULL,
    train_code VARCHAR(30) NOT NULL,
    station_name VARCHAR(100) NOT NULL,
    origin VARCHAR(100) NOT NULL,
    destination VARCHAR(100) NOT NULL,
    departure_time VARCHAR(40) NOT NULL,
    arrival_time VARCHAR(40) NOT NULL,
    off_day VARCHAR(40) NOT NULL DEFAULT 'None',
    platform_no VARCHAR(20) NOT NULL DEFAULT '1',
    delay_minutes INT NOT NULL DEFAULT 0,
    current_status ENUM('On Time', 'Delayed', 'Arrived', 'Departed') NOT NULL DEFAULT 'On Time',
    schedule_notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_station (station_name),
    INDEX idx_status (current_status)
) ENGINE=InnoDB;

CREATE TABLE train_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    train_id INT NOT NULL,
    station_name VARCHAR(100) NOT NULL,
    reported_status ENUM('On Time', 'Delayed', 'Arrived', 'Departed') NOT NULL,
    reported_delay_minutes INT NOT NULL DEFAULT 0,
    platform_no VARCHAR(20) DEFAULT '1',
    report_note TEXT NOT NULL,
    approval_status ENUM('Pending', 'Approved', 'Rejected') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_tr_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_tr_train FOREIGN KEY (train_id) REFERENCES trains(id) ON DELETE CASCADE,
    INDEX idx_tr_approval (approval_status)
) ENGINE=InnoDB;

CREATE TABLE buses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    operator_name VARCHAR(120) NOT NULL,
    service_type VARCHAR(60) NOT NULL DEFAULT 'Local Sitting / Counter',
    operating_hours VARCHAR(80) NOT NULL DEFAULT '5:30 AM - 11:00 PM',
    operator_description TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE bus_routes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bus_id INT DEFAULT NULL,
    user_id INT DEFAULT NULL,
    operator_name VARCHAR(120) NOT NULL,
    origin VARCHAR(100) NOT NULL,
    destination VARCHAR(100) NOT NULL,
    major_stops TEXT NOT NULL,
    estimated_fare VARCHAR(60) NOT NULL,
    operating_hours VARCHAR(80) NOT NULL DEFAULT '6:00 AM - 10:30 PM',
    route_notes TEXT DEFAULT NULL,
    approval_status ENUM('Pending', 'Approved', 'Rejected') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_br_bus FOREIGN KEY (bus_id) REFERENCES buses(id) ON DELETE SET NULL,
    CONSTRAINT fk_br_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_br_approval (approval_status)
) ENGINE=InnoDB;

CREATE TABLE notices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    title VARCHAR(180) NOT NULL,
    category ENUM('Vaccination', 'Election', 'Public Notice', 'Education', 'Event/Concert', 'Road & Utility') NOT NULL,
    location VARCHAR(120) NOT NULL,
    publication_date DATE NOT NULL,
    description TEXT NOT NULL,
    published_by VARCHAR(100) NOT NULL DEFAULT 'Citizen Submission',
    approval_status ENUM('Pending', 'Approved', 'Rejected') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_not_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_not_category (category),
    INDEX idx_not_approval (approval_status),
    INDEX idx_not_date (publication_date)
) ENGINE=InnoDB;

CREATE TABLE helplines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    service_name VARCHAR(150) NOT NULL,
    category ENUM('Hospital', 'Ambulance Service', 'Police Station', 'Fire Service', 'Government Office', 'Utility Emergency') NOT NULL,
    location VARCHAR(120) NOT NULL,
    contact_number VARCHAR(60) NOT NULL,
    details TEXT DEFAULT NULL,
    is_verified TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_hlp_cat (category),
    INDEX idx_hlp_ver (is_verified)
) ENGINE=InnoDB;

-- Seed Users (Admin: 01711001100 / Admin@12345 | Citizen: 01811002200 / Citizen@12345)
INSERT INTO users (id, name, mobile, birth_date, email, address, password, role, status) VALUES
(1, 'Shawon Saha', '01711001100', '2003-05-14', 'admin@gazipurhelpline.local', 'Joydebpur Sadar, Gazipur', '$2y$10$mEny960BCoiTajfzIBQg.e2wQQulRxp6mKDvPtmVWOvbY5c6hPI9G', 'admin', 'active'),
(2, 'Tanvir Ahmed', '01811002200', '2002-09-20', 'tanvir@example.com', 'Chandna Chowrasta, Gazipur', '$2y$10$1sf7WM5aA6HbXpGLho04eO0DNxekPm42Jg80sw37Zxu3BKU1IRG3q', 'user', 'active');

-- Seed Trains
INSERT INTO trains (id, train_name, train_code, station_name, origin, destination, departure_time, arrival_time, off_day, platform_no, delay_minutes, current_status, schedule_notes) VALUES
(1, 'Jamuna Express', '745', 'Joydebpur Junction', 'Tarakandi / Jamalpur', 'Dhaka (Kamalapur)', '08:15 AM', '09:10 AM', 'None', '2', 20, 'Delayed', 'Stops at Joydebpur Junction, Tongi Junction, and Airport Station.'),
(2, 'Turag Commuter', '4', 'Tongi Junction', 'Dhaka (Kamalapur)', 'Joydebpur Junction', '09:10 AM', '09:55 AM', 'Friday', '1', 0, 'On Time', 'Daily commuter train connecting Dhaka, Tongi, Dhirasrom, and Joydebpur.'),
(3, 'Tangail Commuter', 'TC-102', 'Mouchak Station', 'Dhaka (Kamalapur)', 'Tangail', '05:40 PM', '07:30 PM', 'Saturday', '1', 15, 'Delayed', 'Serves Tongi, Joydebpur, Mouchak, and Bangabandhu Hi-Tech City.'),
(4, 'Dhumketu Express', '769', 'Bangabandhu Hi-Tech City', 'Dhaka (Kamalapur)', 'Rajshahi', '06:50 AM', '11:40 AM', 'Thursday', '1', 10, 'Arrived', 'Intercity train passing through Kaliakair Bangabandhu Hi-Tech City Station.'),
(5, 'Titas Commuter', '33', 'Dhirasrom Station', 'Akhaura / Brahmanbaria', 'Dhaka (Kamalapur)', '07:30 AM', '08:25 AM', 'None', '1', 5, 'On Time', 'Commuter schedule passing through Tongi and Dhirasrom corridor.');

INSERT INTO train_reports (user_id, train_id, station_name, reported_status, reported_delay_minutes, platform_no, report_note, approval_status) VALUES
(2, 1, 'Joydebpur Junction', 'Delayed', 20, '2', 'Waiting for signal clearance near Rajendrapur outer loop.', 'Approved'),
(2, 2, 'Tongi Junction', 'On Time', 0, '1', 'Departed Platform 1 right on schedule.', 'Pending');

-- Seed Buses & Bus Routes
INSERT INTO buses (id, operator_name, service_type, operating_hours, operator_description) VALUES
(1, 'Balaka Paribahan', 'Sitting / Gate Lock Service', '5:30 AM - 11:00 PM', 'Major daily commuter bus connecting Gazipur Sadar and Dhaka via Tongi-Airport.'),
(2, 'Gazipur Paribahan', 'Local & Counter Service', '6:00 AM - 10:30 PM', 'Connects ShibBari Mor and Joydebpur with Motijheel via Rampura.'),
(3, 'Ajmeri Glory', 'Highway Sitting Service', '5:00 AM - 11:30 PM', 'Operates from Chandra and Konabari through Chandna Chowrasta to Sadarghat.');

INSERT INTO bus_routes (bus_id, user_id, operator_name, origin, destination, major_stops, estimated_fare, operating_hours, route_notes, approval_status) VALUES
(1, 1, 'Balaka Paribahan', 'Joydebpur (ShibBari)', 'Sayedabad (Dhaka)', 'ShibBari -> Chandna Chowrasta -> Board Bazar -> College Gate -> Tongi -> Airport -> Mohakhali -> Sayedabad', '15 - 80 BDT', '5:30 AM - 11:00 PM', 'Frequent service every 10 minutes during peak hours.', 'Approved'),
(2, 1, 'Gazipur Paribahan', 'ShibBari Mor (Gazipur)', 'Motijheel (Dhaka)', 'Joydebpur -> Chandna Chowrasta -> Signboard -> Board Bazar -> Tongi -> Uttara -> Badda -> Rampura -> Motijheel', '20 - 90 BDT', '6:00 AM - 10:30 PM', 'Uses Pragati Sarani / Badda-Rampura corridor.', 'Approved'),
(3, 1, 'Ajmeri Glory', 'Chandra (Kaliakair)', 'Sadarghat (Dhaka)', 'Chandra -> Shafipur -> Konabari -> Chandna Chowrasta -> Board Bazar -> Tongi -> Airport -> Farmgate -> Sadarghat', '15 - 100 BDT', '5:00 AM - 11:30 PM', 'Connects Kaliakair industrial belt with central Gazipur and Dhaka.', 'Approved'),
(NULL, 2, 'Takwa Paribahan (Local Mini)', 'Joydebpur Rail Gate', 'Chandra Mor (Kaliakair)', 'Joydebpur -> ShibBari -> Chandna Chowrasta -> Konabari -> Kashimpur -> Shafipur -> Chandra', '10 - 50 BDT', '6:00 AM - 10:00 PM', 'Suggested by commuter for local short-distance travel inside Gazipur.', 'Pending');

-- Seed Notices
INSERT INTO notices (user_id, title, category, location, publication_date, description, published_by, approval_status) VALUES
(1, 'National Polio & Vitamin-A Plus Immunization Campaign', 'Vaccination', 'Joydebpur Sadar (Rani Bilashmoni Govt. Boys High School)', '2026-11-15', 'Free oral polio vaccination and Vitamin-A capsules for children aged 0 to 5 years from 8:00 AM to 4:00 PM.', 'Health Information Desk', 'Approved'),
(1, 'Local Ward Voter Information Slip Distribution Schedule', 'Election', 'Chandna Chowrasta (Chandna High School Ground)', '2026-11-20', 'Residents can verify voter serial numbers and polling center information by bringing their National ID card.', 'Civic Information Desk', 'Approved'),
(1, 'Night-Time Highway Drainage & Overpass Maintenance Advisory', 'Road & Utility', 'Tongi Station Road to Cherag Ali', '2026-11-12', 'Heavy vehicles are advised to use alternative lanes between 11:00 PM and 5:00 AM during scheduled drainage cleaning.', 'Road Maintenance Cell', 'Approved'),
(2, 'Autumn Cultural & Folk Music Festival at Hi-Tech Park', 'Event/Concert', 'Kaliakair Hi-Tech Park Amphitheatre', '2026-11-25', 'Open cultural evening and folk music program for students and local residents.', 'Tanvir Ahmed', 'Pending');

-- Seed Helplines
INSERT INTO helplines (service_name, category, location, contact_number, details, is_verified) VALUES
('National Emergency Service Bangladesh', 'Police Station', 'All Gazipur Thanas (Toll-Free)', '999', 'Official national toll-free emergency helpline for Police, Fire Service, and Ambulance support.', 1),
('National Government Information & Helpline', 'Government Office', 'Gazipur District & Nationwide', '333', 'Official national helpline for public service information and civic inquiries.', 1),
('Shaheed Tajuddin Ahmad Medical College Hospital', 'Hospital', 'Joydebpur, Gazipur Sadar', 'DEMO-HOSP-001', 'Major public hospital in Gazipur Sadar. Demonstration placeholder contact.', 0),
('Joydebpur Fire Service & Civil Defense Station', 'Fire Service', 'Joydebpur Station Road, Gazipur', 'DEMO-FIRE-002', 'Fire and rescue station covering Joydebpur and Chandna Chowrasta.', 0),
('Tongi 24/7 Emergency Ambulance Support', 'Ambulance Service', 'Tongi Station Road, Gazipur', 'DEMO-AMB-003', 'Emergency ambulance listing for Tongi and Board Bazar corridor.', 0),
('Gazipur Palli Bidyut Samity Complaint Desk', 'Utility Emergency', 'Chandna Chowrasta / Kaliakair', 'DEMO-PWR-004', 'Electricity outage reporting desk for Gazipur district.', 0);
