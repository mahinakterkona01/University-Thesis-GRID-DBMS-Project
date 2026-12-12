<?php
include "config.php";

if (!isset($_GET["id"])) {
    header("Location: students.php");
    exit;
}

$id = (int)$_GET["id"];

$stmt = mysqli_prepare($conn, "SELECT * FROM students WHERE student_id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$student = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$student) {
    header("Location: students.php");
    exit;
}

$error = "";
$name = $student["name"];
$university_id = $student["university_id"];
$email = $student["email"];
$phone = $student["phone"];
$department = $student["department"];
$semester = $student["semester"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
   $name = trim($_POST["name"] ?? "");
$university_id = trim($_POST["university_id"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$department = $_POST["department"] ?? "";
$semester = $_POST["semester"] ?? "";

    if ($name == "" || $university_id == "" || $email == "" || $department == "" || $semester == "") {
        $error = "Please fill in all the required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email address is not valid.";
    } else {
        $check = mysqli_prepare($conn, "SELECT student_id FROM students WHERE (university_id = ? OR email = ?) AND student_id != ?");
        mysqli_stmt_bind_param($check, "ssi", $university_id, $email, $id);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $error = "Another student already uses this ID or email.";
        } else {
            $update = mysqli_prepare($conn, "UPDATE students SET name = ?, university_id = ?, email = ?, phone = ?, department = ?, semester = ? WHERE student_id = ?");
            mysqli_stmt_bind_param($update, "sssssii", $name, $university_id, $email, $phone, $department, $semester, $id);
            mysqli_stmt_execute($update);
            header("Location: students.php?msg=updated");
            exit;
        }
    }
}

include "header.php";
?>
<div class="card">
    <h2>Edit Student</h2>
    <?php include "student_form.php"; ?>
</div>
<?php include "footer.php"; ?>
