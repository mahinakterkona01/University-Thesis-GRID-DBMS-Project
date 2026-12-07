<?php
include "config.php";
include "options.php";

$students_list = mysqli_query($conn, "SELECT student_id, name, university_id FROM students ORDER BY name");
$teachers_list = mysqli_query($conn, "SELECT teacher_id, name FROM teachers ORDER BY name");

$error = "";
$title = $student_id = $teacher_id = $submit_date = "";
$status = "Proposed";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST["title"]);
    $student_id = (int)$_POST["student_id"];
    $teacher_id = (int)$_POST["teacher_id"];
    $status = $_POST["status"];
    $submit_date = $_POST["submit_date"];

    if ($title == "" || $student_id == 0 || $teacher_id == 0 || $status == "") {
        $error = "Please fill in the title, student and supervisor.";
    } else {
        $date_value = ($submit_date == "") ? null : $submit_date;
        $stmt = mysqli_prepare($conn, "INSERT INTO thesis (title, student_id, teacher_id, status, submit_date) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "siiss", $title, $student_id, $teacher_id, $status, $date_value);
        mysqli_stmt_execute($stmt);
        header("Location: thesis.php?msg=added");
        exit;
    }
}

include "header.php";
?>
<div class="card">
    <h2>Add Thesis</h2>
    <?php if (mysqli_num_rows($students_list) == 0 || mysqli_num_rows($teachers_list) == 0) { ?>
        <div class="alert alert-error">Please add at least one student and one teacher before adding a thesis.</div>
    <?php } ?>
    <?php include "thesis_form.php"; ?>
</div>
<?php include "footer.php"; ?>
