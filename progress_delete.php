<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id"])) {
    $id = (int)$_POST["id"];
    $stmt = mysqli_prepare($conn, "DELETE FROM thesis_progress WHERE progress_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    header("Location: progress.php?msg=deleted");
    exit;
}

header("Location: progress.php");
exit;
