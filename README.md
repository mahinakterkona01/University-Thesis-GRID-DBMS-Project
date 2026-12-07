# University Thesis GRID

A simple web-based system to manage students, teachers and thesis work in a university. This is our DBMS lab project (CSE 2367) at Northern University Bangladesh.

## Team Thesis Tech

| Name | Student ID |
|---|---|
| Mahin Akter Kona | 41250102723 |
| Sohanul Haque Rana | 41250102694 |
| Israt Jahan | 41250102729 |

Course: Database Management System Lab (CSE2366)

University: Northern University Bangladesh

Section: 6C

## About the Project

In many universities, student and teacher information for thesis work is kept in separate files and papers, which makes it hard to search and easy to lose. University Thesis GRID solves this problem with a simple web system where students, teachers, thesis topics and thesis progress are stored in one database and managed from one place.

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

## Relationships

- One student can write many thesis (students 1 : N thesis)
- One teacher can supervise many thesis (teachers 1 : N thesis)
- One thesis has many progress steps (thesis 1 : N thesis_progress)

  ## ER Diagram

```mermaid
erDiagram
    STUDENTS ||--o{ THESIS : writes
    TEACHERS ||--o{ THESIS : supervises
    THESIS ||--o{ THESIS_PROGRESS : has

    STUDENTS {
        int student_id PK
        string name
        string university_id
        string email
        string phone
        string department
        int semester
    }
    TEACHERS {
        int teacher_id PK
        string name
        string email
        string phone
        string department
        string designation
    }
    THESIS {
        int thesis_id PK
        string title
        int student_id FK
        int teacher_id FK
        string status
        date submit_date
    }
    THESIS_PROGRESS {
        int progress_id PK
        int thesis_id FK
        string milestone
        string status
        date due_date
    }
```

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

If the first update is already running, import only `update_2.sql`. It keeps the existing students and teachers data.

The database connection in `config.php` tries MySQL port 3306 first and then 3307, so it works on both common XAMPP setups.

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

