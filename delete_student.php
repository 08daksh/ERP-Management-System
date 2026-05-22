<?php
include 'db.php';

$id = $_GET['id'];

$sql = "DELETE FROM students WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    echo "Student Deleted ✅<br><br>";
    echo "<a href='view_students.php'>Go Back</a>";
} else {
    echo "Error deleting record";
}
?>