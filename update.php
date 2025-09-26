<?php include "db_connect.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include "navbar.php"; ?>

<div class="container mt-5" style="max-width: 600px;">
    <?php
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM students WHERE id=$id");
    $row = $result->fetch_assoc();
    ?>
    <div class="card shadow">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">✏️ Edit Student</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">👤 Name</label>
                    <input type="text" name="name" class="form-control" value="<?php echo $row['name']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">📧 Email</label>
                    <input type="email" name="email" class="form-control" value="<?php echo $row['email']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">📘 Course</label>
                    <input type="text" name="course" class="form-control" value="<?php echo $row['course']; ?>" required>
                </div>
                <button type="submit" name="update" class="btn btn-primary w-100">💾 Update Student</button>
            </form>

            <?php
            if (isset($_POST['update'])) {
                $name = $_POST['name'];
                $email = $_POST['email'];
                $course = $_POST['course'];

                $sql = "UPDATE students SET name='$name', email='$email', course='$course' WHERE id=$id";
                if ($conn->query($sql) === TRUE) {
                    echo "<div class='alert alert-success mt-3'>✅ Student updated successfully!</div>";
                    echo "<a href='select.php' class='btn btn-secondary mt-2'>⬅️ Back to List</a>";
                } else {
                    echo "<div class='alert alert-danger mt-3'>❌ Error: " . $conn->error . "</div>";
                }
            }
            ?>
        </div>
    </div>
</div>

</body>
</html>
