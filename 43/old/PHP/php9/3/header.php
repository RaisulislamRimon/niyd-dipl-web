<?php
// Bootstrap 5 from a CDN (needs internet)
$bs = "https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $title; ?> - Student MS</title>
    <link rel="stylesheet" href="<?php echo $bs; ?>/css/bootstrap.min.css">
</head>

<body class="bg-light">
    <?php if (isset($_SESSION['user'])) { ?>
        <!-- Top menu: shown only after login -->
        <nav class="navbar navbar-expand navbar-dark bg-dark mb-4">
            <div class="container">
                <a class="navbar-brand" href="index.php">Student MS</a>
                <div class="navbar-nav me-auto">
                    <a class="nav-link" href="index.php">Dashboard</a>
                    <a class="nav-link" href="students.php">Students</a>
                    <a class="nav-link" href="departments.php">Departments</a>
                </div>
                <span class="navbar-text me-3">
                    Hi,
                    <?php echo htmlspecialchars($_SESSION['user']); ?>
                </span>
                <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
            </div>
        </nav>
    <?php } ?>
    <div class="container">