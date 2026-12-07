<?php
include "config.php";
include "options.php";

if (!isset($_GET["id"])) {
    header("Location: progress.php");
    exit;
}

$id = (int)$_GET["id"];

$stmt = mysqli_prepare($conn, "SELECT * FROM thesis_progress WHERE progress_id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$step = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$step) {
    header("Location: progress.php");
    exit;
}

$thesis_list = mysqli_query($conn, "SELECT thesis_id, title FROM thesis ORDER BY title");

$error = "";
$thesis_id = $step["thesis_id"];
$milestone = $step["milestone"];
$status = $step["status"];
$due_date = $step["due_date"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $thesis_id = (int)$_POST["thesis_id"];
    $milestone = trim($_POST["milestone"]);
    $status = $_POST["status"];
    $due_date = $_POST["due_date"];

    if ($thesis_id == 0 || $milestone == "" || $status == "") {
        $error = "Please select a thesis and write the milestone.";
    } else {
        $date_value = ($due_date == "") ? null : $due_date;
        $update = mysqli_prepare($conn, "UPDATE thesis_progress SET thesis_id = ?, milestone = ?, status = ?, due_date = ? WHERE progress_id = ?");
        mysqli_stmt_bind_param($update, "isssi", $thesis_id, $milestone, $status, $date_value, $id);
        mysqli_stmt_execute($update);
        header("Location: progress.php?msg=updated");
        exit;
    }
}

include "header.php";
?>
<div class="card">
    <h2>Edit Progress Step</h2>
    <?php include "progress_form.php"; ?>
</div>
<?php include "footer.php"; ?>
