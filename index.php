<?php
include "config.php";

$students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM students"));
$teachers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM teachers"));

include "header.php";
?>
<div class="card">
    <h2>Welcome to University Thesis GRID</h2>
    <p>A simple system to manage students and teachers for thesis work in the university.</p>
    <div class="stats">
        <div class="stat">
            <div class="number"><?php echo $students["total"]; ?></div>
            <div>Total Students</div>
        </div>
        <div class="stat">
            <div class="number"><?php echo $teachers["total"]; ?></div>
            <div>Total Teachers</div>
        </div>
    </div>
    <a class="btn" href="students.php">Manage Students</a>
    <a class="btn" href="teachers.php">Manage Teachers</a>
</div>
<?php include "footer.php"; ?>
