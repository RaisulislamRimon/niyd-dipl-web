<?php
include "auth.php";
include "db.php";
// Add a new department
if (isset($_POST['add'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $sql = "INSERT INTO departments (name) VALUES ('$name')";
    mysqli_query($conn, $sql);
    header("Location: departments.php");
    exit;
}

// Get all departments with how many students each has
$sql = "SELECT departments.id, departments.name,
COUNT(students.id) AS total
FROM departments
LEFT JOIN students ON students.department_id = departments.id
GROUP BY departments.id, departments.name";
$result = mysqli_query($conn, $sql);
$title = "Departments";
include "header.php";
?>
<h3 class="mb-3">Departments</h3>
<!-- Add department form -->
<form method="POST" class="d-flex gap-2 mb-4 col-md-6">
    <input type="text" name="name" class="form-control" required placeholder="Department name">
    <button type="submit" name="add" class="btn btn-primary">Add</button>
</form>

<table class="table table-bordered bg-white">
    <tr class="table-dark">
        <th>ID</th>
        <th>Department</th>
        <th>Total Students</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td>
                <?php echo $row['id']; ?>
            </td>
            <td>
                <?php echo htmlspecialchars($row['name']); ?>
            </td>
            <td>
                <?php echo $row['total']; ?>
            </td>
        </tr>
    <?php } ?>
</table>
<?php include "footer.php"; ?>