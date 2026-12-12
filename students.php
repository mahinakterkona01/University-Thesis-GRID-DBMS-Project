<?php
include "config.php";

// Get the search keyword from the URL
$q = isset($_GET["q"]) ? trim($_GET["q"]) : "";

// Search students by name or university ID
// Use a prepared statement for safe searching
if ($q != "") {
    $like = "%" . $q . "%";
    $stmt = mysqli_prepare($conn, "SELECT * FROM students WHERE name LIKE ? OR university_id LIKE ? ORDER BY student_id DESC");
    mysqli_stmt_bind_param($stmt, "ss", $like, $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    // Retrieve all students when no search keyword is given
    $result = mysqli_query($conn, "SELECT * FROM students ORDER BY student_id DESC");
}
// Handle messages for add, update and delete operations
$message = "";
$message_type = "success";
if (isset($_GET["msg"])) {
    if ($_GET["msg"] == "added") { $message = "Student added successfully."; }
    if ($_GET["msg"] == "updated") { $message = "Student updated successfully."; }
    if ($_GET["msg"] == "linked") { $message = "This student has a thesis, so it cannot be deleted. Delete or change the thesis first."; $message_type = "error"; }
    if ($_GET["msg"] == "deleted") { $message = "Student deleted successfully."; }
}

include "header.php";
?>
<div class="card">
    <h2>Students</h2>
    <?php if ($message != "") { ?>
        <div class="alert alert-<?php echo $message_type; ?>"><?php echo $message; ?></div>
    <?php } ?>
    <div class="top-bar">
        <form class="search-form" method="get" action="students.php">
            <input type="text" name="q" placeholder="Search by name or ID" value="<?php echo e($q); ?>">
            <button class="btn" type="submit">Search</button>
        </form>
        <a class="btn" href="student_add.php">+ Add Student</a>
    </div>
    <table>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>University ID</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Department</th>
            <th>Semester</th>
            <th>Action</th>
        </tr>
        <?php if (mysqli_num_rows($result) == 0) { ?>
            <tr><td colspan="8" class="empty">No students found.</td></tr>
        <?php } ?>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row["student_id"]; ?></td>
            <td><?php echo e($row["name"]); ?></td>
            <td><?php echo e($row["university_id"]); ?></td>
            <td><?php echo e($row["email"]); ?></td>
            <td><?php echo e($row["phone"]); ?></td>
            <td><?php echo e($row["department"]); ?></td>
            <td><?php echo $row["semester"]; ?></td>
            <td>
                <a class="btn btn-edit" href="student_edit.php?id=<?php echo $row["student_id"]; ?>">Edit</a>
                <form class="inline" method="post" action="student_delete.php" onsubmit="return confirm('Delete this student?');">
                    <input type="hidden" name="id" value="<?php echo $row["student_id"]; ?>">
                    <button class="btn btn-delete" type="submit">Delete</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
<?php include "footer.php"; ?>
