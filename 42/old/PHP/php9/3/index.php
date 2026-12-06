<?php
include "auth.php";
include "db.php";
// Card 1: total students
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM students");
$row = mysqli_fetch_assoc($result);
$total_students = $row['total'];
// Card 2: total departments
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM departments");
$row = mysqli_fetch_assoc($result);
$total_departments = $row['total'];

// Table 1: how many students in each department
$sql = "SELECT departments.name, COUNT(students.id) AS total
FROM departments
LEFT JOIN students ON students.department_id = departments.id
GROUP BY departments.id, departments.name";
$dept_counts = mysqli_query($conn, $sql);
// Table 2: the 5 newest students
$sql = "SELECT students.name, students.roll,
departments.name AS dept
FROM students
LEFT JOIN departments ON students.department_id = departments.id
ORDER BY students.id DESC
LIMIT 5";
$latest = mysqli_query($conn, $sql);
$title = "Dashboard";
include "header.php";
?>

<h3 class="mb
-4">Dashboard</h3>
<!-- Summary cards -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card card-body text-bg-primary">
            <h6>Total Students</h6>
            <h2><?php echo $total_students; ?></h2>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-body text-bg-success">
            <h6>Total Departments</h6>
            <h2><?php echo $total_departments; ?></h2>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Students per department -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Students per Department</div>
            <table class="table mb-0">
                <?php while ($d = mysqli_fetch_assoc($dept_counts)) { ?>
                    <tr>
                        <td>
                            <?php echo htmlspecialchars($d['name']); ?>
                        </td>
                        <td class="text-end">
                            <?php echo $d['total']; ?>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>


    <!-- Newest students -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Newest Students</div>
            <table class="table mb-0">
                <?php while ($s = mysqli_fetch_assoc($latest)) { ?>
                    <tr>
                        <td>
                            <?php echo htmlspecialchars($s['name']); ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($s['roll']); ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($s['dept']); ?>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>