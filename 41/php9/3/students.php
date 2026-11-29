<?php
include "auth.php";
include "db.php";
// Get all students with their department name (JOIN)
$sql = "SELECT students.*, departments.name AS dept_name
FROM students
LEFT JOIN departments ON students.department_id = departments.id
ORDER BY students.id DESC";
$result = mysqli_query($conn, $sql);
$title = "Students";
include "header.php";
?>


<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Students</h3>
    <a href="add.php" class="btn btn-primary">+ Add Student</a>
</div>
<table class="table table-bordered table-striped bg-white">
    <tr class="table-dark">
        <th>ID</th>
        <th>Name</th>
        <th>Roll</th>
        <th>Phone</th>
        <th>Email</th>
        <th>Department</th>
        <th>Action</th>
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
                <?php echo htmlspecialchars($row['roll']); ?>
            </td>
            <td>
                <?php echo htmlspecialchars($row['phone']); ?>
            </td>
            <td>
                <?php echo htmlspecialchars($row['email']); ?>
            </td>
            <td>
                <?php echo htmlspecialchars($row['dept_name']); ?>
            </td>
            <td>
                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger"
                    onclick="return confirm('Delete this student?')">Delete</a>
            </td>
        </tr>
    <?php } ?>
</table>
<?php include "footer.php"; ?>