<?php
session_start();
include 'db.php';

$student_id = $_SESSION['student_id'];

$result = $conn->query("
SELECT subject,marks FROM grades 
WHERE student_id='$student_id'
");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Grades</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<?php include 'navbar.php'; ?>

<div class="container mt-5">

<h2>My Grades</h2>

<table class="table table-bordered shadow">
<tr><th>Subject</th><th>Marks</th></tr>

<?php while($row=$result->fetch_assoc()){ ?>
<tr>
<td><?= $row['subject'] ?></td>
<td><?= $row['marks'] ?></td>
</tr>
<?php } ?>

</table>

</div>
</body>
</html>