<?php
session_start();
include 'db.php';

// Restrict access
if ($_SESSION['role'] != 'teacher' && $_SESSION['role'] != 'admin') {
    echo "Access Denied ❌";
    exit();
}

$result = $conn->query("SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
<title>Mark Attendance</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<?php include 'navbar.php'; ?>

<div class="container mt-5">

<h2 class="text-center mb-4">Mark Attendance</h2>

<form action="save_attendance.php" method="POST">

<table class="table table-bordered shadow">
<tr class="table-dark">
    <th>Name</th>
    <th>Attendance</th>
</tr>

<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['name'] ?></td>
    <td>
        <input type="radio" name="attendance[<?= $row['id'] ?>]" value="Present" required> Present
        <input type="radio" name="attendance[<?= $row['id'] ?>]" value="Absent"> Absent
    </td>
</tr>
<?php } ?>

</table>

<button class="btn btn-primary w-100">Save Attendance</button>

</form>

</div>

</body>
</html>