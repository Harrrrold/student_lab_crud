<?php
include "db_connect.php";
$id = $_GET['id'];

$sql = "DELETE FROM students WHERE id=$id";
if ($conn->query($sql) === TRUE) {
    echo "<script>alert('🗑️ Student deleted successfully!'); window.location='select.php';</script>";
} else {
    echo "Error deleting record: " . $conn->error;
}
?>
