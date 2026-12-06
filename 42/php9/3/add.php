<?php
include "auth.php";
include "db.php";
// When the form is submitted
if (isset($_POST['submit'])) {
    // Read form values (escape text to keep the SQL safe)
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $roll = mysqli_real_escape_string($conn, $_POST['roll']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $department_id = (int) $_POST['department_id']; // number only
// Insert the new student
    $sql = "INSERT INTO students
(name, roll, phone, email, department_id)
VALUES ('$name', '$roll', '$phone', '$email', $department_id)";

    if (mysqli_query($conn, $sql)) {
        header("Location: students.php"); // go back to the list
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
// Get all departments for the dropdown
$departments = mysqli_query($conn, "SELECT * FROM departments");
$title = "Add Student";
include "header.php";
?>
<div class="card card-body col-md-6">
    <h4 class="mb-3">Add Student</h4>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Roll</label>
            <input type="text" name="roll" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Department</label>
            <select name="department_id" class="form-select" required>
                <option value="">-- Select Department --</option>
                <?php while ($d = mysqli_fetch_assoc($departments)) { ?>
                    <option value="<?php echo $d['id']; ?>">
                        <?php echo htmlspecialchars($d['name']); ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <button type="submit" name="submit" class="btn btn-primary">Save</button>
        <a href="students.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php include "footer.php"; ?>