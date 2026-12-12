<?php if ($error != "") { ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
<?php } ?>
<form method="post">
    <div class="form-group">
        <label>Thesis Title</label>
        <input type="text" name="title" value="<?php echo e($title); ?>" placeholder="Enter thesis title" required>
    </dinputiv>
    <div class="form-group">
        <label>Student</label>
        <select name="student_id" required>
            <option value="">Select student</option>
            <?php while ($s = mysqli_fetch_assoc($students_list)) { ?>
                <option value="<?php echo $s["student_id"]; ?>" <?php if ($student_id == $s["student_id"]) { echo "selected"; } ?>><?php echo e($s["name"]); ?> (<?php echo e($s["university_id"]); ?>)</option>
            <?php } ?>
        </select>
    </div>
    <div class="form-group">
        <label>Supervisor</label>
        <select name="teacher_id">
            <option value="">Select teacher</option>
            <?php while ($t = mysqli_fetch_assoc($teachers_list)) { ?>
                <option value="<?php echo $t["teacher_id"]; ?>" <?php if ($teacher_id == $t["teacher_id"]) { echo "selected"; } ?>><?php echo e($t["name"]); ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="form-group">
        <label>Status</label>
        <select name="status">
            <?php foreach ($thesis_statuses as $st) { ?>
                <option value="<?php echo $st; ?>" <?php if ($status == $st) { echo "selected"; } ?>><?php echo $st; ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="form-group">
        <label>Submit Date</label>
        <input type="date" name="submit_date" value="<?php echo e($submit_date); ?>">
    </div>
    <button class="btn" type="submit">Save</button>
    <a class="btn btn-gray" href="thesis.php">Cancel</a>
</form>
