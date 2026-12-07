<?php
$thesis_statuses = array("Proposed", "In Progress", "Submitted", "Completed");
$progress_statuses = array("Pending", "In Progress", "Done");

function badge($status)
{
    return "badge badge-" . strtolower(str_replace(" ", "-", $status));
}
