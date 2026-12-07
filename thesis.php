<?php
include "config.php";
include "options.php";

$q = isset($_GET["q"]) ? trim($_GET["q"]) : "";

$sql = "SELECT thesis.thesis_id, thesis.title, thesis.status, thesis.submit_date,
        students.name AS student_name, students.university_id,
        teachers.name AS teacher_name
        FROM thesis
        JOIN students ON thesis.student_id = students.student_id
        JOIN teachers ON thesis.teacher_id = teachers.teacher_id";

if ($q != "") {
    $like = "%" . $q . "%";
    $stmt = mysqli_prepare($conn, $sql . " WHERE thesis.title LIKE ? OR students.name LIKE ? ORDER BY thesis.thesis_id DESC");
    mysqli_stmt_bind_param($stmt, "ss", $like, $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($conn, $sql . " ORDER BY thesis.thesis_id DESC");
}

$message = "";
if (isset($_GET["msg"])) {
    if ($_GET["msg"] == "added") { $message = "Thesis added successfully."; }
    if ($_GET["msg"] == "updated") { $message = "Thesis updated successfully."; }
    if ($_GET["msg"] == "deleted") { $message = "Thesis deleted successfully."; }
}

include "header.php";
?>
<div class="card">
    <h2>Thesis</h2>
    <?php if ($message != "") { ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php } ?>
    <p class="note">This list joins the thesis table with the students and teachers tables to show names instead of IDs.</p>
    <div class="top-bar">
        <form class="search-form" method="get" action="thesis.php">
            <input type="text" name="q" placeholder="Search by title or student" value="<?php echo e($q); ?>">
            <button class="btn" type="submit">Search</button>
        </form>
        <a class="btn" href="thesis_add.php">+ Add Thesis</a>
    </div>
    <table>
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Student</th>
            <th>Supervisor</th>
            <th>Status</th>
            <th>Submit Date</th>
            <th>Action</th>
        </tr>
        <?php if (mysqli_num_rows($result) == 0) { ?>
            <tr><td colspan="7" class="empty">No thesis found.</td></tr>
        <?php } ?>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row["thesis_id"]; ?></td>
            <td><?php echo e($row["title"]); ?></td>
            <td><?php echo e($row["student_name"]); ?> (<?php echo e($row["university_id"]); ?>)</td>
            <td><?php echo e($row["teacher_name"]); ?></td>
            <td><span class="<?php echo badge($row["status"]); ?>"><?php echo e($row["status"]); ?></span></td>
            <td><?php echo e($row["submit_date"]); ?></td>
            <td>
                <a class="btn btn-small" href="progress.php?thesis_id=<?php echo $row["thesis_id"]; ?>">Progress</a>
                <a class="btn btn-edit" href="thesis_edit.php?id=<?php echo $row["thesis_id"]; ?>">Edit</a>
                <form class="inline" method="post" action="thesis_delete.php" onsubmit="return confirm('Delete this thesis and its progress steps?');">
                    <input type="hidden" name="id" value="<?php echo $row["thesis_id"]; ?>">
                    <button class="btn btn-delete" type="submit">Delete</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
<?php include "footer.php"; ?>
