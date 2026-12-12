<?php
include "config.php";

$error = "";
$name = $university_id = $email = $phone = $department = $semester = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
   $name = trim($_POST["name"] ?? "");
$university_id = trim($_POST["university_id"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$department = trim($_POST["department"] ?? "");
$semester = trim($_POST["semester"] ?? "");

    if ($name == "" || $university_id == "" || $email == "" || $department == "" || $semester == "") {
        $error = "Please fill in all the required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email address is not valid.";
    } else {
        $check = mysqli_prepare($conn, "SELECT student_id FROM students WHERE university_id = ? OR email = ?");
        mysqli_stmt_bind_param($check, "ss", $university_id, $email);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $error = "A student with this ID or email already exists.";
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO students (name, university_id, email, phone, department, semester) VALUES (?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sssssi", $name, $university_id, $email, $phone, $department, $semester);
            try {
    if (mysqli_stmt_execute($stmt)) {
        header("Location: students.php?msg=added");
        exit;
    } else {
        $error = "Unable to add student.";
    }
} catch (mysqli_sql_exception $e) {
    $error = "Unable to add student.";
}
        }
    }
}

include "header.php";
?>
<div class="card">
    <h2>Add Student</h2>
    <?php include "student_form.php"; ?>
</div>
<?php include "footer.php"; ?>
