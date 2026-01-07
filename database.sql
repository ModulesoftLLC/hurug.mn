-- Hurug.mn Мэдээний сайтын өгөгдлийн сан
-- MySQL Database Schema

CREATE DATABASE IF NOT EXISTS hurug_news
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE hurug_news;

-- Админ хэрэглэгчийн хүснэгт
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Анхдагч админ (username: admin, password: admin123)
INSERT INTO admins (username, password, full_name, email) VALUES 
('admin', '$2y$10$PWxF5N6YF86AFMHnJyvVAesFDcTUQCFbCwxmJjg0vvmegIKktoMM6', 'Админ', 'admin@hurug.mn');

-- Ангилал хүснэгт
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Анхдагч ангилалууд
INSERT INTO categories (name, slug, description) VALUES
('Улс төр', 'politics', 'Улс төрийн мэдээ мэдээлэл'),
('Эдийн засаг', 'economy', 'Эдийн засгийн мэдээ'),
('Нийгэм', 'society', 'Нийгмийн мэдээ'),
('Спорт', 'sports', 'Спортын мэдээ'),
('Технологи', 'technology', 'Технологийн мэдээ'),
('Соёл урлаг', 'culture', 'Соёл урлагийн мэдээ'),
('Дэлхий', 'world', 'Дэлхийн мэдээ');

-- Мэдээний хүснэгт
CREATE TABLE IF NOT EXISTS news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    title VARCHAR(500) NOT NULL,
    slug VARCHAR(500) NOT NULL,
    summary TEXT NOT NULL,
    content LONGTEXT NOT NULL,
    image VARCHAR(255),
    video VARCHAR(255),
    views INT DEFAULT 0,
    is_featured TINYINT(1) DEFAULT 0,
    is_published TINYINT(1) DEFAULT 1,
    admin_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE SET NULL,
    INDEX idx_created_at (created_at),
    INDEX idx_category (category_id),
    INDEX idx_featured (is_featured),
    INDEX idx_published (is_published)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Жишээ мэдээнүүд
INSERT INTO news (category_id, title, slug, summary, content, is_featured, admin_id) VALUES
(1, 'Монгол Улсын эдийн засгийн өсөлт 5.8 хувьд хүрэв', 'mongol-ulsiin-ediin-zasgiin-osolt', 
'Монгол Улсын эдийн засаг 2025 онд 5.8 хувийн өсөлттэй гарлаа.', 
'<p>Монгол Улсын эдийн засаг 2025 онд 5.8 хувийн өсөлттэй гарсан бөгөөд энэ нь өнгөрсөн оны мөн үетэй харьцуулахад 1.2 хувиар өссөн үзүүлэлт юм.</p>
<p>Уул уурхай, барилга, үйлчилгээний салбаруудын өсөлт эдийн засгийн нийт өсөлтөд голлох хувь нэмэр оруулжээ.</p>
<p>Засгийн газрын хэрэгжүүлж буй эдийн засгийн шинэчлэлийн бодлого үр дүнгээ өгч эхэлж байгааг эдийн засагчид онцолж байна.</p>', 
1, 1),

(3, 'Улаанбаатар хотод шинэ нийтийн тээврийн систем нэвтрүүлнэ', 'ulaanbaatar-hotod-shine-niitiin-teevriin-system', 
'Улаанбаатар хотын нийтийн тээврийн үйлчилгээг сайжруулах төсөл эхэллээ.', 
'<p>Улаанбаатар хотын захиргаа нийтийн тээврийн үйлчилгээг үндсээр нь шинэчлэх төслийг эхлүүллээ.</p>
<p>Энэхүү төслийн хүрээнд 500 гаруй шинэ автобус авах, GPS систем нэвтрүүлэх, цахим төлбөрийн системийг бүрэн нэвтрүүлэх зэрэг ажлууд хийгдэнэ.</p>
<p>Төсөл 2026 оны эцэс гэхэд бүрэн хэрэгжих төлөвлөгөөтэй байна.</p>', 
1, 1),

(5, 'Монголын стартап компани олон улсын шагнал хүртлээ', 'mongoliin-startup-kompani-olon-ulsiin-shagnal', 
'Монголын технологийн стартап олон улсын тэмцээнд тэргүүлэв.', 
'<p>Монголын залуу программистуудын байгуулсан стартап компани Азийн бүсийн технологийн тэмцээнд оролцож, эхний байр эзэлжээ.</p>
<p>Тэд хиймэл оюун ухааны технологи ашиглан хөдөө аж ахуйн салбарт зориулсан шийдэл боловсруулсан байна.</p>
<p>Энэхүү амжилт Монголын технологийн салбарын хөгжилд том дэвшил болж байгааг мэргэжилтнүүд тэмдэглэж байна.</p>', 
0, 1),

(4, 'Монголын шигшээ баг ФИФА рейтингт 10 байр ахилаа', 'mongoliin-shigshee-bag-fifa-reytingt-ahilaa', 
'Монголын хөлбөмбөгийн шигшээ баг ФИФА-гийн рейтингт 10 байраар ахиж, 139-р байранд орлоо.', 
'<p>Монголын хөлбөмбөгийн шигшээ баг ФИФА-гийн шинэ рейтингт 10 байраар ахиж, 139-р байранд оржээ.</p>
<p>Сүүлийн хэдэн сарын турш хийсэн найрсаг тоглолтуудад үзүүлсэн амжилттай үр дүн энэхүү ахиц дэвшилд нөлөөлсөн байна.</p>
<p>Хөлбөмбөгийн холбоо ирэх жилд Азийн цомын шатанд амжилттай оролцох зорилт тавьж байгаагаа мэдэгдлээ.</p>', 
0, 1);

