# University Thesis GRID

A simple DBMS lab project (CSE 2366) built with PHP, HTML, CSS and MySQL (XAMPP).

## Tables
- students
- teachers
- thesis (linked to students and teachers)
- thesis_progress (linked to thesis)

## Features
- Dashboard with totals and the latest thesis
- Students and teachers: add, view, search, edit, delete
- Thesis: add, view, search, edit, delete (list uses a join with students and teachers)
- Thesis progress: add, view, search, edit, delete (list uses a join with thesis)
- A student or teacher who has a thesis cannot be deleted
- Deleting a thesis also deletes its progress steps

## Join operations
- thesis + students ON thesis.student_id = students.student_id
- thesis + teachers ON thesis.teacher_id = teachers.teacher_id
- thesis_progress + thesis ON thesis_progress.thesis_id = thesis.thesis_id

## How to run
1. Copy this folder to `C:\xampp\htdocs\thesis_grid`
2. Start Apache and MySQL from the XAMPP Control Panel
3. Open phpMyAdmin, select the database tab and import `database.sql`
4. Open `http://localhost/thesis_grid/` in the browser

If the project is already running with the first update, import only `update_2.sql` (it keeps the students and teachers data).
