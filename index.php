<?php include 'navbar.php'; ?>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>ERP System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4">Add Student</h2>

    <div class="card p-4 shadow">
        <form action="add_student.php" method="POST">
            
            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="text" name="email" class="form-control" required>
            </div>

            <button class="btn btn-primary w-100">Add Student</button>
        </form>
    </div>

    <br>
    <a href="view_students.php" class="btn btn-success">View Students</a>
</div>

</body>
</html>