<?php
include "config.php";
include "options.php";

$thesis_list = mysqli_query($conn, "SELECT thesis_id, title FROM thesis ORDER BY title");

$error = "";
$milestone = $due_date = "";
$status = "Pending";
$thesis_id = isset($_GET["thesis_id"]) ? (int)$_GET["thesis_id"] : "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $thesis_id = (int)$_POST["thesis_id"];
    $milestone = trim($_POST["milestone"]);
    $status = $_POST["status"];
    $due_date = $_POST["due_date"];

    if ($thesis_id == 0 || $milestone == "" || $status == "") {
        $error = "Please select a thesis and write the milestone.";
    } else {
        $date_value = ($due_date == "") ? null : $due_date;
        $stmt = mysqli_prepare($conn, "INSERT INTO thesis_progress (thesis_id, milestone, status, due_date) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "isss", $thesis_id, $milestone, $status, $date_value);
        mysqli_stmt_execute($stmt);
        header("Location: progress.php?msg=added");
        exit;
    }
}

include "header.php";
?>
<div class="card">
    <h2>Add Progress Step</h2>
    <?php if (mysqli_num_rows($thesis_list) == 0) { ?>
        <div class="alert alert-error">Please add a thesis before adding progress steps.</div>
    <?php } ?>
    <?php include "progress_form.php"; ?>
</div>
<?php include "footer.php"; ?>
