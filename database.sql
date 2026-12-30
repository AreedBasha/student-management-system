CREATE DATABASE IF NOT EXISTS student_project
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE student_project;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    `rank` INT NOT NULL,
    image VARCHAR(255) NOT NULL
);