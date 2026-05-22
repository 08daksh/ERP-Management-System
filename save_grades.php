<?php
include 'db.php';

$conn->query("INSERT INTO grades (student_id,subject,marks)
VALUES ('$_POST[student_id]','$_POST[subject]','$_POST[marks]')");

echo "Saved";
?>