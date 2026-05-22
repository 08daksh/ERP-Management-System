<?php include 'db.php'; ?>

<form action="save_grades.php" method="POST" class="container mt-5">

<h3>Add Grades</h3>

<select name="student_id" class="form-control mb-2">
<?php
$r=$conn->query("SELECT * FROM students");
while($row=$r->fetch_assoc()){
echo "<option value='".$row['id']."'>".$row['name']."</option>";
}
?>
</select>

<input name="subject" class="form-control mb-2" placeholder="Subject">
<input name="marks" class="form-control mb-2" placeholder="Marks">

<button class="btn btn-success">Save</button>
</form>