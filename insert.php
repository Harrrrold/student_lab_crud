<?php include "db_connect.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include "navbar.php"; ?>

<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">➕ Add New Student</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">👤 Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter full name" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">📧 Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter email address" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">📘 Course</label>
                    <input type="text" name="course" class="form-control" placeholder="Enter course (e.g. BSIT)" required>
                </div>
                <button type="submit" name="save" class="btn btn-success w-100">💾 Save Student</button>
            </form>

            <?php
            if (isset($_POST['save'])) {
                $name = $_POST['name'];
                $email = $_POST['email'];
                $course = $_POST['course'];

                $sql = "INSERT INTO students (name, email, course) VALUES ('$name', '$email', '$course')";
                if ($conn->query($sql) === TRUE) {
                    echo "<div class='alert alert-success mt-3'>✅ Student added successfully!</div>";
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
