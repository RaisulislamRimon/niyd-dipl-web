<?php
// Every protected page includes this file first
session_start();
// Not logged in? Send the user to the login page
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>