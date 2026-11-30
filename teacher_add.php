<?php
include "config.php";

$error = "";
$name = $email = $phone = $department = $designation = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $department = $_POST["department"];
    $designation = $_POST["designation"];

    if ($name == "" || $email == "" || $department == "" || $designation == "") {
        $error = "Please fill in all the required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email address is not valid.";
    } else {
        $check = mysqli_prepare($conn, "SELECT teacher_id FROM teachers WHERE email = ?");
        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $error = "A teacher with this email already exists.";
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO teachers (name, email, phone, department, designation) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sssss", $name, $email, $phone, $department, $designation);
            mysqli_stmt_execute($stmt);
            header("Location: teachers.php?msg=added");
            exit;
        }
    }
}

include "header.php";
?>
<div class="card">
    <h2>Add Teacher</h2>
    <?php include "teacher_form.php"; ?>
</div>
<?php include "footer.php"; ?>
