<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "qrmedlinkdb";

$conn = new mysqli($host, $user, $pass, $dbname);

$sql = "SELECT r.id, s.name, r.message, r.status, r.created_at 
        FROM requests r 
        JOIN students s ON r.student_id = s.id 
        ORDER BY r.created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Nurse Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Nurse Dashboard</h2>
    <table>
        <tr>
            <th>Student</th>
            <th>Message</th>
            <th>Status</th>
            <th>Time</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row["name"]; ?></td>
            <td><?php echo $row["message"]; ?></td>
            <td><?php echo $row["status"]; ?></td>
            <td><?php echo $row["created_at"]; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
