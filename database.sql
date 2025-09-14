-- إنشاء قاعدة البيانات
CREATE DATABASE IF NOT EXISTS noor_islamic_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE noor_islamic_db;

-- جدول المستخدمين
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role TINYINT(1) DEFAULT 0,  -- 0: مستخدم عادي, 1: إدمن
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول الأذكار
CREATE TABLE adhkar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    content TEXT NOT NULL,
    type ENUM('morning', 'evening', 'general') NOT NULL,
    source VARCHAR(255)
);

-- جدول المسبحة
CREATE TABLE tasbeeh (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    count INT DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- جدول كاش القرآن
CREATE TABLE quran_cache (
    id INT AUTO_INCREMENT PRIMARY KEY,
    surah_name VARCHAR(255) NOT NULL,
    ayah_number INT NOT NULL,
    text_ar TEXT NOT NULL,
    translation TEXT,
    UNIQUE KEY (surah_name, ayah_number)
);

-- جدول كاش الأحاديث
CREATE TABLE hadith_cache (
    id INT AUTO_INCREMENT PRIMARY KEY,
    text TEXT NOT NULL,
    source VARCHAR(255),
    sahabi_name VARCHAR(255)
);

-- بيانات افتراضية للأذكار (من HTML)
INSERT INTO adhkar (content, type, source) VALUES
('أَعُوذُ بِاللَّهِ مِنَ الشَّيْطَانِ الرَّجِيمِ: اللَّهُ لَا إِلَٰهَ إِلَّا هُوَ الْحَيُّ الْقَيُّومُ...', 'morning', 'آية الكرسي - البقرة 255'),
('بِسْمِ اللَّهِ الَّذِي لَا يَضُرُّ مَعَ اسْمِهِ شَيْءٌ فِي الْأَرْضِ وَلَا فِي السَّمَاءِ وَهُوَ السَّمِيعُ الْعَلِيمُ (ثلاث مرات)', 'morning', 'رواه أبو داود والترمذي');

-- إدمن افتراضي (كلمة مرور: password)
INSERT INTO users (name, email, password, role) VALUES ('Admin', 'admin@example.com', MD5('password'), 1);