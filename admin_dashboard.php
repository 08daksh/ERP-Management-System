<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<?php include 'navbar.php'; ?>

<div class="container mt-5 text-center">
<h2>Admin Dashboard</h2>

<a href="index.php" class="btn btn-dark m-2">Students</a>
<a href="attendance.php" class="btn btn-warning m-2">Attendance</a>
<a href="grades.php" class="btn btn-success m-2">Grades</a>
<a href="schedule.php" class="btn btn-info m-2">Schedule</a>

</div>
</body>
</html>