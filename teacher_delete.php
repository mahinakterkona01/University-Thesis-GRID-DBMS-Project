<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id"])) {
    $id = (int)$_POST["id"];
    $stmt = mysqli_prepare($conn, "DELETE FROM teachers WHERE teacher_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    header("Location: teachers.php?msg=deleted");
    exit;
}

header("Location: teachers.php");
exit;
