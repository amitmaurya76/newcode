
==============================================
SARKARI NAUKRI 2025 - COMPLETE JOB PORTAL
==============================================

INSTALLATION INSTRUCTIONS:
1. Create a MySQL database named 'sarkari_naukri'
2. Run the SQL code below to create tables
3. Update database credentials in config.php
4. Default admin login: admin@sarkarinaukri.com / admin123

DATABASE SETUP SQL:
-------------------



CREATE DATABASE sarkari_naukri;
USE sarkari_naukri;

CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE jobs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    organization VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    qualification VARCHAR(255) NOT NULL,
    total_posts INT NOT NULL,
    location VARCHAR(255) NOT NULL,
    salary VARCHAR(100),
    last_date DATE NOT NULL,
    application_fee VARCHAR(100),
    age_limit VARCHAR(100),
    description TEXT,
    how_to_apply TEXT,
    important_links TEXT,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    link VARCHAR(255),
    type ENUM('info', 'warning', 'success', 'danger') DEFAULT 'info',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE results (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    organization VARCHAR(255) NOT NULL,
    exam_name VARCHAR(255) NOT NULL,
    result_date DATE NOT NULL,
    result_link VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin user (password: admin123)
INSERT INTO users (email, password, name, role) 
VALUES ('admin@sarkarinaukri.com', '123456', 'Admin User', 'admin');

