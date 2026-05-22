<?php
include 'db.php';

$sql = "SELECT students.name,
        COUNT(attendance.id) AS total_days,
        SUM(attendance.status='Present') AS present_days
        FROM students
        LEFT JOIN attendance ON students.id = attendance.student_id
        GROUP BY students.id";

$result = $conn->query($sql);

echo "<h2>Attendance Percentage</h2>";

echo "<table border='1' cellpadding='10'>
<tr>
    <th>Name</th>
    <th>Total Days</th>
    <th>Present</th>
    <th>Percentage</th>
</tr>";

while ($row = $result->fetch_assoc()) {
    $percentage = ($row['total_days'] > 0) 
        ? round(($row['present_days'] / $row['total_days']) * 100) 
        : 0;

    echo "<tr>
        <td>".$row['name']."</td>
        <td>".$row['total_days']."</td>
        <td>".$row['present_days']."</td>
        <td>".$percentage."%</td>
    </tr>";
}

echo "</table>";
?>