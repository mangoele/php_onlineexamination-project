
-- Create database (run in phpMyAdmin or mysql)
CREATE DATABASE IF NOT EXISTS online_exam;
USE online_exam;


-- users table (admin, examiner, student)
CREATE TABLE users (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100) NOT NULL,
email VARCHAR(150) NOT NULL UNIQUE,
password VARCHAR(255) NOT NULL,
role ENUM('admin','examiner','student') NOT NULL DEFAULT 'student',
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- subjects
CREATE TABLE subjects (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100) NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- exams
CREATE TABLE exams (
id INT AUTO_INCREMENT PRIMARY KEY,
title VARCHAR(255) NOT NULL,
subject_id INT,
examiner_id INT,
start_time DATETIME,
end_time DATETIME,
duration_minutes INT DEFAULT 30,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE SET NULL,
FOREIGN KEY (examiner_id) REFERENCES users(id) ON DELETE SET NULL
);


-- questions (MCQ)
CREATE TABLE questions (
id INT AUTO_INCREMENT PRIMARY KEY,
exam_id INT NOT NULL,
question_text TEXT NOT NULL,
option_a VARCHAR(255),
option_b VARCHAR(255),
option_c VARCHAR(255),
option_d VARCHAR(255),
correct CHAR(1) NOT NULL,
marks INT DEFAULT 1,
FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE
);


-- results
CREATE TABLE results (
id INT AUTO_INCREMENT PRIMARY KEY,
student_id INT NOT NULL,
exam_id INT NOT NULL,
score INT NOT NULL,
total_marks INT NOT NULL,
submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE
);


-- sample admin account
INSERT INTO users (name, email, password, role) VALUES (