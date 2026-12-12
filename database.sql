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


DROP TABLE IF EXISTS thesis_progress;
DROP TABLE IF EXISTS thesis;

CREATE TABLE thesis (
    thesis_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    student_id INT NOT NULL,
    teacher_id INT NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Proposed',
    submit_date DATE,
    FOREIGN KEY (student_id) REFERENCES students(student_id),
    FOREIGN KEY (teacher_id) REFERENCES teachers(teacher_id)
);

CREATE TABLE thesis_progress (
    progress_id INT AUTO_INCREMENT PRIMARY KEY,
    thesis_id INT NOT NULL,
    milestone VARCHAR(100) NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Pending',
    due_date DATE,
    FOREIGN KEY (thesis_id) REFERENCES thesis(thesis_id) ON DELETE CASCADE
);

INSERT INTO thesis (title, student_id, teacher_id, status, submit_date)
SELECT 'AI Based Crop Disease Detection', s.student_id, t.teacher_id, 'In Progress', '2026-12-15'
FROM students s, teachers t
WHERE s.university_id = '11230101' AND t.email = 'kamal@example.com';

INSERT INTO thesis (title, student_id, teacher_id, status, submit_date)
SELECT 'Smart Library Management System', s.student_id, t.teacher_id, 'Proposed', '2027-01-10'
FROM students s, teachers t
WHERE s.university_id = '11230102' AND t.email = 'farzana@example.com';

INSERT INTO thesis (title, student_id, teacher_id, status, submit_date)
SELECT 'IoT Based Smart Home Automation', s.student_id, t.teacher_id, 'Submitted', '2026-11-30'
FROM students s, teachers t
WHERE s.university_id = '11230103' AND t.email = 'saiful@example.com';

INSERT INTO thesis_progress (thesis_id, milestone, status, due_date)
SELECT thesis_id, 'Proposal Submission', 'Done', '2026-09-15' FROM thesis WHERE title = 'AI Based Crop Disease Detection';
INSERT INTO thesis_progress (thesis_id, milestone, status, due_date)
SELECT thesis_id, 'Literature Review', 'Done', '2026-10-15' FROM thesis WHERE title = 'AI Based Crop Disease Detection';
INSERT INTO thesis_progress (thesis_id, milestone, status, due_date)
SELECT thesis_id, 'Data Collection', 'In Progress', '2026-11-20' FROM thesis WHERE title = 'AI Based Crop Disease Detection';
INSERT INTO thesis_progress (thesis_id, milestone, status, due_date)
SELECT thesis_id, 'Proposal Submission', 'Pending', '2026-12-20' FROM thesis WHERE title = 'Smart Library Management System';
INSERT INTO thesis_progress (thesis_id, milestone, status, due_date)
SELECT thesis_id, 'Final Report', 'Done', '2026-11-30' FROM thesis WHERE title = 'IoT Based Smart Home Automation';

CREATE OR REPLACE VIEW thesis_details AS
SELECT thesis.thesis_id, thesis.title,
       students.name AS student_name,
       teachers.name AS supervisor_name,
       thesis.status, thesis.submit_date
FROM thesis
JOIN students ON thesis.student_id = students.student_id
JOIN teachers ON thesis.teacher_id = teachers.teacher_id;

SELECT thesis.title, students.name AS student, teachers.name AS supervisor
FROM thesis
JOIN students ON thesis.student_id = students.student_id
JOIN teachers ON thesis.teacher_id = teachers.teacher_id;
