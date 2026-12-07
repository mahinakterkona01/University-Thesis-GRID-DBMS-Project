USE thesis_grid;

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
