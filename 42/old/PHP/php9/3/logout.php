<?php
session_start();
session_destroy(); // forget the login
header("Location: login.php");
exit();