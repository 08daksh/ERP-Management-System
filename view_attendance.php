<?php
include 'db.php';

echo "<h2>Attendance Report</h2>";

// Filter Form
echo "<form method='GET'>
    Select Date: <input type='date' name='date'>
    <button type='submit'>Filter</button>
</form><br>";

$date_filter = "";

if (isset($_GET['date']) && $_GET['date'] != "") {
    $date = $_GET['date'];
    $date_filter = "WHERE attendance.date = '$date'";
}

// JOIN students + attendance
$sql = "SELECT students.name, attendance.date, attendance.status 
        FROM attendance
        JOIN students ON students.id = attendance.student_id
        $date_filter
        ORDER BY attendance.date DESC";

$result = $conn->query($sql);

// Table
echo "<table border='1' cellpadding='10'>
<tr>
    <th>Student Name</th>
    <th>Date</th>
    <th>Status</th>
</tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>".$row['name']."</td>
        <td>".$row['date']."</td>
        <td>".$row['status']."</td>
    </tr>";
}

echo "</table>";

echo "<br><a href='attendance.php'>Mark Attendance</a>";
?>