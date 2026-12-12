<?php
// Load database connection and helper functions
include "config.php";
include "options.php";

// Count total students, teachers, thesis and progress records
// These values are used in the dashboard statistics
$students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM students"));
$teachers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM teachers"));
$thesis = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM thesis"));
$progress = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM thesis_progress"));

// Retrieve the five latest thesis records
// Join student and teacher tables to display their names
$recent = mysqli_query($conn, "SELECT thesis.title, thesis.status, students.name AS student_name, teachers.name AS teacher_name
    FROM thesis
    JOIN students ON thesis.student_id = students.student_id
    JOIN teachers ON thesis.teacher_id = teachers.teacher_id
    ORDER BY thesis.thesis_id DESC LIMIT 5");

include "header.php";
?>
<div class="card">
    <h2>Welcome to University Thesis GRID</h2>
    <p>A simple system to manage students, teachers and thesis work in the university.</p>
    <div class="stats">
        <div class="stat">
            <div class="number"><?php echo $students["total"]; ?></div>
            <div>Students</div>
        </div>
        <div class="stat">
            <div class="number"><?php echo $teachers["total"]; ?></div>
            <div>Teachers</div>
        </div>
        <div class="stat">
            <div class="number"><?php echo $thesis["total"]; ?></div>
            <div>Thesis</div>
        </div>
        <div class="stat">
            <div class="number"><?php echo $progress["total"]; ?></div>
            <div>Progress Steps</div>
        </div>
    </div>

    <h3>Latest Thesis</h3>
    <table>
        <tr>
            <th>Title</th>
            <th>Student</th>
            <th>Supervisor</th>
            <th>Status</th>
        </tr>
        <?php if (mysqli_num_rows($recent) == 0) { ?>
            <tr><td colspan="4" class="empty">No thesis added yet.</td></tr>
        <?php } ?>
        <?php while ($row = mysqli_fetch_assoc($recent)) { ?>
        <tr>
            <td><?php echo e($row["title"]); ?></td>
            <td><?php echo e($row["student_name"]); ?></td>
            <td><?php echo e($row["teacher_name"]); ?></td>
            <td><span class="<?php echo badge($row["status"]); ?>"><?php echo e($row["status"]); ?></span></td>
        </tr>
        <?php } ?>
    </table>
    <p>
        <a class="btn" href="students.php">Students</a>
        <a class="btn" href="teachers.php">Teachers</a>
        <a class="btn" href="thesis.php">Thesis</a>
        <a class="btn" href="progress.php">Progress</a>
    </p>
</div>
<?php include "footer.php"; ?>
