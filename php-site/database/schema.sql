CREATE DATABASE IF NOT EXISTS deidea_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE deidea_db;

CREATE TABLE IF NOT EXISTS site_settings (
    setting_key VARCHAR(100) PRIMARY KEY,
    setting_value MEDIUMTEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS projects (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(191) NOT NULL UNIQUE,
    title VARCHAR(255) NOT NULL,
    category VARCHAR(120) DEFAULT 'Architecture & Design',
    expertise VARCHAR(120) DEFAULT 'Architecture',
    typology VARCHAR(120) DEFAULT 'Culture',
    construction_status VARCHAR(80) DEFAULT 'Complete',
    country VARCHAR(100) DEFAULT 'Israel',
    region VARCHAR(100) DEFAULT 'Middle East',
    city VARCHAR(120) NULL,
    client VARCHAR(180) NULL,
    project_date VARCHAR(80) NULL,
    image VARCHAR(255) NULL,
    gallery_json MEDIUMTEXT NULL,
    description TEXT NULL,
    note TEXT NULL,
    is_featured TINYINT(1) DEFAULT 0,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS team_members (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(191) NOT NULL UNIQUE,
    full_name VARCHAR(180) NOT NULL,
    role_title VARCHAR(180) NULL,
    credentials VARCHAR(120) NULL,
    short_bio TEXT NULL,
    full_bio TEXT NULL,
    headshot_url VARCHAR(255) NULL,
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS posts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(191) NOT NULL UNIQUE,
    title VARCHAR(255) NOT NULL,
    category_slug VARCHAR(80) NOT NULL DEFAULT 'news-events',
    category_name VARCHAR(100) NOT NULL DEFAULT 'News & Events',
    published_date VARCHAR(60) NULL,
    image VARCHAR(255) NULL,
    excerpt TEXT NULL,
    content MEDIUMTEXT NULL,
    external_url VARCHAR(255) NULL,
    sort_order INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS offices (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    office_code VARCHAR(50) NOT NULL UNIQUE,
    city_name VARCHAR(100) NOT NULL,
    role_label VARCHAR(150) NULL,
    phone_display VARCHAR(50) NOT NULL,
    phone_tel VARCHAR(50) NOT NULL,
    email VARCHAR(150) NOT NULL,
    social_handle VARCHAR(100) NULL,
    sort_order INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS contact_submissions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    target_office VARCHAR(50) DEFAULT 'general',
    sender_name VARCHAR(150) NOT NULL,
    sender_email VARCHAR(255) NOT NULL,
    subject VARCHAR(255) NULL,
    message_body TEXT NOT NULL,
    ip_address VARCHAR(45) NULL,
    status ENUM('unread', 'replied', 'archived') DEFAULT 'unread',
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
