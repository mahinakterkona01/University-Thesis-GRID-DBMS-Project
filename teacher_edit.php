<?php
include "config.php";

if (!isset($_GET["id"])) {
    header("Location: teachers.php");
    exit;
}

$id = (int)$_GET["id"];

$stmt = mysqli_prepare($conn, "SELECT * FROM teachers WHERE teacher_id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$teacher = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$teacher) {
    header("Location: teachers.php");
    exit;
}

$error = "";
$name = $teacher["name"];
$email = $teacher["email"];
$phone = $teacher["phone"];
$department = $teacher["department"];
$designation = $teacher["designation"];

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
        $check = mysqli_prepare($conn, "SELECT teacher_id FROM teachers WHERE email = ? AND teacher_id != ?");
        mysqli_stmt_bind_param($check, "si", $email, $id);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $error = "Another teacher already uses this email.";
        } else {
            $update = mysqli_prepare($conn, "UPDATE teachers SET name = ?, email = ?, phone = ?, department = ?, designation = ? WHERE teacher_id = ?");
            mysqli_stmt_bind_param($update, "sssssi", $name, $email, $phone, $department, $designation, $id);
            mysqli_stmt_execute($update);
            header("Location: teachers.php?msg=updated");
            exit;
        }
    }
}

include "header.php";
?>
<div class="card">
    <h2>Edit Teacher</h2>
    <?php include "teacher_form.php"; ?>
</div>
<?php include "footer.php"; ?>
