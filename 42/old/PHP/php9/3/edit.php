<?php
include "auth.php";
include "db.php";
// Get the student id from the URL, e.g. edit.php?id=3
$id = (int) $_GET['id'];
// When the form is submitted, update the student
if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $roll = mysqli_real_escape_string($conn, $_POST['roll']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $department_id = (int) $_POST['department_id'];

    $sql = "UPDATE students
SET name = '$name', roll = '$roll', phone = '$phone',
email = '$email', department_id = $department_id
WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        header("Location: students.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
// Load the current data of this student
$sql = "SELECT * FROM students WHERE id = $id";
$result = mysqli_query($conn, $sql);
$student = mysqli_fetch_assoc($result);
// Get all departments for the dropdown
$departments = mysqli_query($conn, "SELECT * FROM departments");

$title = "Edit Student";
include "header.php";
?>
<div class="card card-body col-md-6">
    <h4 class="mb-3">Edit Student</h4>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" required
                value="<?php echo htmlspecialchars($student['name']); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Roll</label>
            <input type="text" name="roll" class="form-control" required
                value="<?php echo htmlspecialchars($student['roll']); ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control"
                value="<?php echo htmlspecialchars($student['phone']); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control"
                value="<?php echo htmlspecialchars($student['email']); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Department</label>
            <select name="department_id" class="form-select" required>
                <?php
                while ($d = mysqli_fetch_assoc($departments)) {
                    // Pre-select the student's current department
                    $selected = "";
                    if ($d['id'] == $student['department_id']) {
                        $selected = "selected";
                    }
                    ?>

                    <option value="<?php echo $d['id']; ?>" <?php echo $selected; ?>>
                        <?php echo htmlspecialchars($d['name']); ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <button type="submit" name="update" class="btn btn-primary">Update</button>
        <a href="students.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php include "footer.php"; ?>