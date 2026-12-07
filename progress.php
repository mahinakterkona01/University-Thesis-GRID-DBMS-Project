<?php
include "config.php";
include "options.php";

$q = isset($_GET["q"]) ? trim($_GET["q"]) : "";
$thesis_id = isset($_GET["thesis_id"]) ? (int)$_GET["thesis_id"] : 0;

$sql = "SELECT thesis_progress.progress_id, thesis_progress.milestone, thesis_progress.status, thesis_progress.due_date, thesis.title
        FROM thesis_progress
        JOIN thesis ON thesis_progress.thesis_id = thesis.thesis_id";

if ($thesis_id > 0) {
    $stmt = mysqli_prepare($conn, $sql . " WHERE thesis_progress.thesis_id = ? ORDER BY thesis_progress.due_date");
    mysqli_stmt_bind_param($stmt, "i", $thesis_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} elseif ($q != "") {
    $like = "%" . $q . "%";
    $stmt = mysqli_prepare($conn, $sql . " WHERE thesis_progress.milestone LIKE ? OR thesis.title LIKE ? ORDER BY thesis.title, thesis_progress.due_date");
    mysqli_stmt_bind_param($stmt, "ss", $like, $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($conn, $sql . " ORDER BY thesis.title, thesis_progress.due_date");
}

$message = "";
if (isset($_GET["msg"])) {
    if ($_GET["msg"] == "added") { $message = "Progress step added successfully."; }
    if ($_GET["msg"] == "updated") { $message = "Progress step updated successfully."; }
    if ($_GET["msg"] == "deleted") { $message = "Progress step deleted successfully."; }
}

include "header.php";
?>
<div class="card">
    <h2>Thesis Progress</h2>
    <?php if ($message != "") { ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php } ?>
    <p class="note">This list joins the thesis_progress table with the thesis table to show the thesis title.
        <?php if ($thesis_id > 0) { ?>
            Showing steps of one thesis. <a href="progress.php">Show all</a>
        <?php } ?>
    </p>
    <div class="top-bar">
        <form class="search-form" method="get" action="progress.php">
            <input type="text" name="q" placeholder="Search by step or thesis" value="<?php echo e($q); ?>">
            <button class="btn" type="submit">Search</button>
        </form>
        <a class="btn" href="progress_add.php<?php if ($thesis_id > 0) { echo '?thesis_id=' . $thesis_id; } ?>">+ Add Step</a>
    </div>
    <table>
        <tr>
            <th>#</th>
            <th>Thesis</th>
            <th>Milestone</th>
            <th>Status</th>
            <th>Due Date</th>
            <th>Action</th>
        </tr>
        <?php if (mysqli_num_rows($result) == 0) { ?>
            <tr><td colspan="6" class="empty">No progress steps found.</td></tr>
        <?php } ?>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row["progress_id"]; ?></td>
            <td><?php echo e($row["title"]); ?></td>
            <td><?php echo e($row["milestone"]); ?></td>
            <td><span class="<?php echo badge($row["status"]); ?>"><?php echo e($row["status"]); ?></span></td>
            <td><?php echo e($row["due_date"]); ?></td>
            <td>
                <a class="btn btn-edit" href="progress_edit.php?id=<?php echo $row["progress_id"]; ?>">Edit</a>
                <form class="inline" method="post" action="progress_delete.php" onsubmit="return confirm('Delete this progress step?');">
                    <input type="hidden" name="id" value="<?php echo $row["progress_id"]; ?>">
                    <button class="btn btn-delete" type="submit">Delete</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
<?php include "footer.php"; ?>
