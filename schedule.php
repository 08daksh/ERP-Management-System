<?php include 'db.php'; ?>

<form method="POST" class="container mt-5">
<h3>Add Schedule</h3>

<input name="subject" class="form-control mb-2">
<input name="time" class="form-control mb-2">

<button class="btn btn-primary">Add</button>
</form>

<?php
if($_POST){
$conn->query("INSERT INTO schedule(subject,time)
VALUES('$_POST[subject]','$_POST[time]')");
}
?>