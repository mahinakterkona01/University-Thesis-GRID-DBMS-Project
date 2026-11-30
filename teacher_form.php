<?php $designations = array("Lecturer", "Senior Lecturer", "Assistant Professor", "Associate Professor", "Professor"); ?>
<?php if ($error != "") { ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
<?php } ?>
<form method="post">
    <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="name" value="<?php echo e($name); ?>">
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
        <label>Designation</label>
        <select name="designation">
            <option value="">Select designation</option>
            <?php foreach ($designations as $d) { ?>
                <option value="<?php echo $d; ?>" <?php if ($designation == $d) { echo "selected"; } ?>><?php echo $d; ?></option>
            <?php } ?>
        </select>
    </div>
    <button class="btn" type="submit">Save</button>
    <a class="btn btn-gray" href="teachers.php">Cancel</a>
</form>
