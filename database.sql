CREATE DATABASE IF NOT EXISTS thesis_grid;
USE thesis_grid;

CREATE TABLE IF NOT EXISTS students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    university_id VARCHAR(30) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    department VARCHAR(50) NOT NULL,
    semester INT NOT NULL
);

CREATE TABLE IF NOT EXISTS teachers (
    teacher_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    department VARCHAR(50) NOT NULL,
    designation VARCHAR(50) NOT NULL
);

INSERT IGNORE INTO students (name, university_id, email, phone, department, semester) VALUES
('Rahim Uddin', '11230101', 'rahim@example.com', '01711000001', 'CSE', 6),
('Nusrat Jahan', '11230102', 'nusrat@example.com', '01711000002', 'CSE', 6),
('Tanvir Hasan', '11230103', 'tanvir@example.com', '01711000003', 'EEE', 8);

INSERT IGNORE INTO teachers (name, email, phone, department, designation) VALUES
('Dr. Kamal Hossain', 'kamal@example.com', '01811000001', 'CSE', 'Associate Professor'),
('Farzana Akter', 'farzana@example.com', '01811000002', 'CSE', 'Lecturer'),
('Md. Saiful Islam', 'saiful@example.com', '01811000003', 'EEE', 'Assistant Professor');
