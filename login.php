<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {background: linear-gradient(135deg,#667eea,#764ba2);}
</style>
</head>

<body class="d-flex justify-content-center align-items-center vh-100">

<div class="card p-4 shadow" style="width:350px;border-radius:15px;">
<h3 class="text-center">ERP Login</h3>

<form action="check_login.php" method="POST">
<input class="form-control mb-3" name="username" placeholder="Username">
<input class="form-control mb-3" name="password" type="password" placeholder="Password">
<button class="btn btn-primary w-100">Login</button>
</form>

</div>
</body>
</html>