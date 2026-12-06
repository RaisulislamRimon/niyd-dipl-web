<?php
// Database connection settings
$host = "localhost";
$user = "root";
$pass = ""; // your MySQL password (empty on most local setups)
$dbname = "student_db";
// Show SQL errors with our own if/else (PHP 8 would crash the page)
mysqli_report(MYSQLI_REPORT_OFF);
// Connect to MySQL
$conn = mysqli_connect($host, $user, $pass, $dbname);
// Stop the page if the connection fails
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>