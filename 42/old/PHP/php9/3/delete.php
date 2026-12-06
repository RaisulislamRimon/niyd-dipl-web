<?php
include "auth.php";
include "db.php";
// Get the student id from the URL, e.g. delete.php?id=3
$id = (int) $_GET['id'];
// Delete the student
mysqli_query($conn, "DELETE FROM students WHERE id = $id");
// Go back to the list
header("Location: students.php");
exit;
?>