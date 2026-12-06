<?php

$conn = mysqli_connect("localhost", "root", "", "project1");

if (!$conn) {
    die("Connection failed." . mysqli_connect_error());
}

$id = $_GET["id"];

mysqli_query($conn, "DELETE FROM students WHERE id = $id");

header("Location: index.php");
exit;

