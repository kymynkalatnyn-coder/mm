-- قاعدة بيانات بسيطة لملفات الأكاديمية
CREATE DATABASE IF NOT EXISTS academy_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE academy_db;

CREATE TABLE IF NOT EXISTS files (
  id INT AUTO_INCREMENT PRIMARY KEY,
  filename VARCHAR(300) NOT NULL,
  original_name VARCHAR(300) NOT NULL,
  title VARCHAR(200) DEFAULT NULL,
  description TEXT,
  size BIGINT DEFAULT 0,
  uploaded_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
