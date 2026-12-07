<?php if ($error != "") { ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
<?php } ?>
<form method="post">
    <div class="form-group">
        <label>Thesis</label>
        <select name="thesis_id">
            <option value="">Select thesis</option>
            <?php while ($t = mysqli_fetch_assoc($thesis_list)) { ?>
                <option value="<?php echo $t["thesis_id"]; ?>" <?php if ($thesis_id == $t["thesis_id"]) { echo "selected"; } ?>><?php echo e($t["title"]); ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="form-group">
        <label>Milestone</label>
        <input type="text" name="milestone" value="<?php echo e($milestone); ?>">
    </div>
    <div class="form-group">
        <label>Status</label>
        <select name="status">
            <?php foreach ($progress_statuses as $st) { ?>
                <option value="<?php echo $st; ?>" <?php if ($status == $st) { echo "selected"; } ?>><?php echo $st; ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="form-group">
        <label>Due Date</label>
        <input type="date" name="due_date" value="<?php echo e($due_date); ?>">
    </div>
    <button class="btn" type="submit">Save</button>
    <a class="btn btn-gray" href="progress.php">Cancel</a>
</form>
