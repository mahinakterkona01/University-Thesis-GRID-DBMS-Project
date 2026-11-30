<?php if ($error != "") { ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
<?php } ?>
<form method="post">
    <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="name" value="<?php echo e($name); ?>">
    </div>
    <div class="form-group">
        <label>University ID</label>
        <input type="text" name="university_id" value="<?php echo e($university_id); ?>">
    </div>
    <div class="form-group">
        <label>Email</label>
        <input type="text" name="email" value="<?php echo e($email); ?>">
    </div>
    <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" value="<?php echo e($phone); ?>">
    </div>
    <div class="form-group">
        <label>Department</label>
        <select name="department">
            <option value="">Select department</option>
            <?php foreach ($departments as $d) { ?>
                <option value="<?php echo $d; ?>" <?php if ($department == $d) { echo "selected"; } ?>><?php echo $d; ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="form-group">
        <label>Semester</label>
        <input type="number" name="semester" min="1" max="12" value="<?php echo e($semester); ?>">
    </div>
    <button class="btn" type="submit">Save</button>
    <a class="btn btn-gray" href="students.php">Cancel</a>
</form>
