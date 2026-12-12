# University Thesis GRID

A simple web-based system to manage students, teachers and thesis work in a university. This is our DBMS lab project (CSE 2367) at Northern University Bangladesh.

## Team Thesis Tech

| Name | Student ID |
|---|---|
| Mahin Akter Kona | 41250102723 |
| Sohanul Haque Rana | 41250102694 |
| Israt Jahan | 41250102729 |

Course: Database Management System Lab (CSE2367)

University: Northern University Bangladesh

Section: 6C

## About the Project

In many universities, student and teacher information for thesis work is kept in separate files and papers, which makes it hard to search and easy to lose. University Thesis GRID solves this problem with a simple web system where students, teachers, thesis topics and thesis progress are stored in one database and managed from one place.


## Project Objectives

- Manage student and teacher information.
- Store thesis records in a central database.
- Track thesis progress and deadlines.
- Reduce manual paperwork.
- Maintain relationships between database tables.
- Make thesis information easy to search and update.

## Technologies Used

- PHP (mysqli)
- HTML 
- MySQL 

## Database Tables

| Table | Purpose |
|---|---|
| students | Student information (name, university ID, email, phone, department, semester) |
| teachers | Teacher information (name, email, phone, department, designation) |
| thesis | Thesis title, student, supervisor, status and submit date |
| thesis_progress | Progress steps of each thesis (milestone, status, due date) |


## Database Keys

### Primary Keys
- students: student_id
- teachers: teacher_id
- thesis: thesis_id
- thesis_progress: progress_id

### Foreign Keys
- thesis.student_id references students.student_id
- thesis.teacher_id references teachers.teacher_id
- thesis_progress.thesis_id references thesis.thesis_id

Primary keys uniquely identify each record, while foreign keys maintain relationships and data integrity between tables.

## Relationships

- One student can write many thesis (students 1 : N thesis)
- One teacher can supervise many thesis (teachers 1 : N thesis)
- One thesis has many progress steps (thesis 1 : N thesis_progress)

## Join Operations

- `thesis` + `students` ON `thesis.student_id = students.student_id`
- `thesis` + `teachers` ON `thesis.teacher_id = teachers.teacher_id`
- `thesis_progress` + `thesis` ON `thesis_progress.thesis_id = thesis.thesis_id`

## Features

- Dashboard with totals and the latest thesis
- Students: add, view, search, edit, delete
- Teachers: add, view, search, edit, delete
- Thesis: add, view, search, edit, delete (list shows student and supervisor names using a join)
- Thesis progress: add, view, search, edit, delete (list shows thesis title using a join)
- A student or teacher who has a thesis cannot be deleted
- Deleting a thesis also deletes its progress steps

## Project Updates

- **Update 1:** Students and teachers modules
- **Update 2 (final):** Thesis and thesis progress modules with join operations

## How to Run

1. Copy this folder to `C:\xampp\htdocs\thesis_grid`
2. Start **Apache** and **MySQL** from the XAMPP Control Panel
3. Open `http://localhost/phpmyadmin` and import `database.sql`
4. Open `http://localhost/thesis_grid/` in the browser

## Project Structure

thesis_grid/
├── config.php          database connection
├── options.php         status lists and badge helper
├── header.php          page header and menu
├── footer.php          page footer
├── style.css           styling
├── index.php           dashboard
├── students.php        student list
├── student_*.php       student add, edit, delete, form
├── teachers.php        teacher list
├── teacher_*.php       teacher add, edit, delete, form
├── thesis.php          thesis list (join)
├── thesis_*.php        thesis add, edit, delete, form
├── progress.php        progress list (join)
├── progress_*.php      progress add, edit, delete, form
├── database.sql        full database
└── update_2.sql        tables added in update 2
└── update_2.sql     tables added in update 2

## ER Diagram

The ER diagram represents the relationships between Students, Teachers, Thesis, and Thesis Progress.

![ER Diagram](ER_Diagram.jpeg)
## Future Improvements

- Role-based login for students and teachers.
- Automatic thesis deadline reminders.
- Thesis document upload and download.
- Supervisor feedback and evaluation.
- Thesis progress report generation.
- Advanced search and filtering.

