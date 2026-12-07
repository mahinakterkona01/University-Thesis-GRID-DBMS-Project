<?php
$ports = array(3306, 3307);
$conn = false;

foreach ($ports as $port) {
    try {
        $conn = @mysqli_connect("127.0.0.1", "root", "", "thesis_grid", $port);
    } catch (Exception $e) {
        $conn = false;
    }
    if ($conn) {
        break;
    }
}

if (!$conn) {
    die("Database connection failed. Please check that MySQL is running in XAMPP and the thesis_grid database is imported.");
}

$departments = array("CSE", "EEE", "BBA", "English", "Law");

function e($value)
{
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}
