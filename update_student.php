<?php
include 'db.php';

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];

$sql = "UPDATE students SET name='$name', email='$email' WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    echo "Student Updated Successfully ✅<br><br>";
    echo "<a href='view_students.php'>Go Back</a>";
} else {
    echo "Error updating record";
}
?>