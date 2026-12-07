<?php
include "config.php";
include "options.php";

if (!isset($_GET["id"])) {
    header("Location: thesis.php");
    exit;
}

$id = (int)$_GET["id"];

$stmt = mysqli_prepare($conn, "SELECT * FROM thesis WHERE thesis_id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$thesis = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$thesis) {
    header("Location: thesis.php");
    exit;
}

$students_list = mysqli_query($conn, "SELECT student_id, name, university_id FROM students ORDER BY name");
$teachers_list = mysqli_query($conn, "SELECT teacher_id, name FROM teachers ORDER BY name");

$error = "";
$title = $thesis["title"];
$student_id = $thesis["student_id"];
$teacher_id = $thesis["teacher_id"];
$status = $thesis["status"];
$submit_date = $thesis["submit_date"];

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
        $update = mysqli_prepare($conn, "UPDATE thesis SET title = ?, student_id = ?, teacher_id = ?, status = ?, submit_date = ? WHERE thesis_id = ?");
        mysqli_stmt_bind_param($update, "siissi", $title, $student_id, $teacher_id, $status, $date_value, $id);
        mysqli_stmt_execute($update);
        header("Location: thesis.php?msg=updated");
        exit;
    }
}

include "header.php";
?>
<div class="card">
    <h2>Edit Thesis</h2>
    <?php include "thesis_form.php"; ?>
</div>
<?php include "footer.php"; ?>
