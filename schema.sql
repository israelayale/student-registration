CREATE DATABASE IF NOT EXISTS student_registration CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_registration;
CREATE TABLE IF NOT EXISTS users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('student','admin') NOT NULL DEFAULT 'student',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS students (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 student_code VARCHAR(24) UNIQUE,
 user_id INT UNSIGNED NOT NULL UNIQUE,
 full_name VARCHAR(160) NOT NULL,
 gender ENUM('Female','Male','Other','Prefer not to say') NOT NULL,
 date_of_birth DATE NOT NULL,
 phone VARCHAR(30) NOT NULL,
 department VARCHAR(120) NOT NULL,
 study_year ENUM('Year 1','Year 2','Year 3','Year 4','Year 5','Other') NOT NULL,
 address VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_students_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
