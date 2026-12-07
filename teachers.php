<?php
include "config.php";

$q = isset($_GET["q"]) ? trim($_GET["q"]) : "";

if ($q != "") {
    $like = "%" . $q . "%";
    $stmt = mysqli_prepare($conn, "SELECT * FROM teachers WHERE name LIKE ? OR email LIKE ? ORDER BY teacher_id DESC");
    mysqli_stmt_bind_param($stmt, "ss", $like, $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($conn, "SELECT * FROM teachers ORDER BY teacher_id DESC");
}

$message = "";
$message_type = "success";
if (isset($_GET["msg"])) {
    if ($_GET["msg"] == "added") { $message = "Teacher added successfully."; }
    if ($_GET["msg"] == "updated") { $message = "Teacher updated successfully."; }
    if ($_GET["msg"] == "linked") { $message = "This teacher has a thesis, so it cannot be deleted. Delete or change the thesis first."; $message_type = "error"; }
    if ($_GET["msg"] == "deleted") { $message = "Teacher deleted successfully."; }
}

include "header.php";
?>
<div class="card">
    <h2>Teachers</h2>
    <?php if ($message != "") { ?>
        <div class="alert alert-<?php echo $message_type; ?>"><?php echo $message; ?></div>
    <?php } ?>
    <div class="top-bar">
        <form class="search-form" method="get" action="teachers.php">
            <input type="text" name="q" placeholder="Search by name or email" value="<?php echo e($q); ?>">
            <button class="btn" type="submit">Search</button>
        </form>
        <a class="btn" href="teacher_add.php">+ Add Teacher</a>
    </div>
    <table>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Department</th>
            <th>Designation</th>
            <th>Action</th>
        </tr>
        <?php if (mysqli_num_rows($result) == 0) { ?>
            <tr><td colspan="7" class="empty">No teachers found.</td></tr>
        <?php } ?>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row["teacher_id"]; ?></td>
            <td><?php echo e($row["name"]); ?></td>
            <td><?php echo e($row["email"]); ?></td>
            <td><?php echo e($row["phone"]); ?></td>
            <td><?php echo e($row["department"]); ?></td>
            <td><?php echo e($row["designation"]); ?></td>
            <td>
                <a class="btn btn-edit" href="teacher_edit.php?id=<?php echo $row["teacher_id"]; ?>">Edit</a>
                <form class="inline" method="post" action="teacher_delete.php" onsubmit="return confirm('Delete this teacher?');">
                    <input type="hidden" name="id" value="<?php echo $row["teacher_id"]; ?>">
                    <button class="btn btn-delete" type="submit">Delete</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
<?php include "footer.php"; ?>
