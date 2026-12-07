<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id"])) {
    $id = (int)$_POST["id"];

    $check = mysqli_prepare($conn, "SELECT thesis_id FROM thesis WHERE teacher_id = ?");
    mysqli_stmt_bind_param($check, "i", $id);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);

    if (mysqli_stmt_num_rows($check) > 0) {
        header("Location: teachers.php?msg=linked");
        exit;
    }

    $stmt = mysqli_prepare($conn, "DELETE FROM teachers WHERE teacher_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    header("Location: teachers.php?msg=deleted");
    exit;
}

header("Location: teachers.php");
exit;
