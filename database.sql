-- =============================================
-- N-KOLLEJ LOCAL OPENSERVER DATABASE
-- Import qiling: phpMyAdmin -> Import -> database.sql
-- =============================================

CREATE DATABASE IF NOT EXISTS kollej_web_local CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kollej_web_local;

DROP TABLE IF EXISTS applications;
DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS programs;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'student') NOT NULL DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_users_role_created (role, created_at)
) ENGINE=InnoDB;

CREATE TABLE programs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    short_description VARCHAR(255) NOT NULL,
    duration_years TINYINT UNSIGNED NOT NULL DEFAULT 2,
    tuition_fee DECIMAL(12,2) NOT NULL DEFAULT 0,
    capacity SMALLINT UNSIGNED NOT NULL DEFAULT 30,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_programs_active_name (is_active, name)
) ENGINE=InnoDB;

CREATE TABLE applications (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    program_id INT UNSIGNED NOT NULL,
    birth_date DATE NOT NULL,
    phone VARCHAR(30) NOT NULL,
    address VARCHAR(255) NOT NULL,
    school_name VARCHAR(255) NOT NULL,
    about TEXT NULL,
    photo_path VARCHAR(255) NULL,
    status ENUM('new', 'reviewing', 'accepted', 'rejected') NOT NULL DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_app_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_app_program FOREIGN KEY (program_id) REFERENCES programs(id) ON DELETE RESTRICT,
    INDEX idx_applications_created (created_at),
    INDEX idx_applications_status_created (status, created_at),
    INDEX idx_applications_user_created (user_id, created_at),
    INDEX idx_applications_program_created (program_id, created_at)
) ENGINE=InnoDB;

CREATE TABLE contact_messages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(180) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_contact_created (created_at)
) ENGINE=InnoDB;

INSERT INTO users (first_name, last_name, username, email, password_hash, role) VALUES
('Admin', 'User', 'admin', 'admin@nkollej.local', '$2y$10$GdW4d0no0aEg40P0r6Nsueohxqz1WY5Avzkdxl3pNGdisz8Iky3U6', 'admin');
-- admin123

INSERT INTO programs (name, short_description, duration_years, tuition_fee, capacity) VALUES
('Axborot texnologiyalari', 'Dasturlash, tarmoq va tizimlar bo‘yicha chuqur tayyorgarlik', 3, 8500000, 120),
('Iqtisodiyot va buxgalteriya', 'Korxona hisobi, audit va iqtisodiy tahlil yo‘nalishi', 2, 7200000, 80),
('Maktabgacha ta’lim', 'Bolalar rivoji va pedagogik metodika yo‘nalishi', 2, 6800000, 90),
('Avtomexanika', 'Avtomobil diagnostikasi va servis texnologiyalari', 3, 7900000, 70),
('Dizayn va media', 'Grafik dizayn, video montaj va reklama ishlab chiqish', 2, 7600000, 60);
