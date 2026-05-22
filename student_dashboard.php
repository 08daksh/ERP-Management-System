<?php
session_start();
include 'db.php';

if ($_SESSION['role'] != 'student') {
    echo "Access Denied";
    exit();
}

$student_id = $_SESSION['student_id'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<?php include 'navbar.php'; ?>

<div class="container mt-5">

<h2 class="text-center mb-4">Student Dashboard</h2>

<div class="row g-4">

<div class="col-md-4">
<div class="card shadow text-center p-3">
<h5>My Attendance</h5>
<a href="my_attendance.php" class="btn btn-primary">View</a>
</div>
</div>

<div class="col-md-4">
<div class="card shadow text-center p-3">
<h5>My Grades</h5>
<a href="my_grades.php" class="btn btn-success">View</a>
</div>
</div>

<div class="col-md-4">
<div class="card shadow text-center p-3">
<h5>Schedule</h5>
<a href="schedule.php" class="btn btn-info">View</a>
</div>
</div>

</div>

</div>
</body>
</html>