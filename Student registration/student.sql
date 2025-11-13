CREATE DATABASE IF NOT EXISTS student_db;
USE student_db;

CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  age INT,
  dob DATE,
  bloodgroup VARCHAR(5),
  email VARCHAR(100),
  phone VARCHAR(15)
);