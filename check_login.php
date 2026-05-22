<?php
session_start();
include 'db.php';

$username = $_POST['username'];
$password = $_POST['password'];

$result = $conn->query("SELECT * FROM users WHERE username='$username' AND password='$password'");

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    $_SESSION['user'] = $row['username'];
    $_SESSION['role'] = $row['role'];
    $_SESSION['student_id'] = $row['student_id']; // important for student

    // Redirect based on role
    if ($row['role'] == 'admin') {
        header("Location: admin_dashboard.php");
    } elseif ($row['role'] == 'teacher') {
        header("Location: teacher_dashboard.php");
    } else {
        header("Location: student_dashboard.php");
    }

} else {
    echo "<h3 style='color:red;text-align:center;'>Invalid Login ❌</h3>";
}
?>