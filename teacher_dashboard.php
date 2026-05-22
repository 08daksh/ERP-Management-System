<?php
session_start();

if ($_SESSION['role'] != 'teacher') {
    echo "Access Denied ❌";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Teacher Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<?php include 'navbar.php'; ?>

<div class="container mt-5">

<h2 class="text-center mb-4">Teacher Dashboard</h2>

<div class="row g-4">

    <div class="col-md-6">
        <div class="card shadow text-center p-4" style="border-radius:15px;">
            <h5>Mark Attendance</h5>
            <a href="attendance.php" class="btn btn-warning mt-3">Open</a>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow text-center p-4" style="border-radius:15px;">
            <h5>Add Grades</h5>
            <a href="grades.php" class="btn btn-success mt-3">Open</a>
        </div>
    </div>

</div>

</div>

</body>
</html>