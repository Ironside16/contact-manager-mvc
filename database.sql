CREATE DATABASE IF NOT EXISTS contact_manager_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE contact_manager_db;

-- جدول جهات الاتصال
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول المستخدمين (الأدمن)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- إضافة حساب أدمن افتراضي (كلمة المرور: password)
INSERT INTO users (username, password) VALUES (
    'admin',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
) ON DUPLICATE KEY UPDATE username = username;

-- بيانات تجريبية لجهات الاتصال
INSERT INTO contacts (name, email, phone) VALUES
('Ahmed Al-Otaibi', 'ahmed@example.com', '0501234567'),
('Sara Al-Harbi', 'sara@example.com', '0559876543');
