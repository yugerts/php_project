<?php
session_start();
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "qrmedlinkdb";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION["student_id"])) {
    $student_id = $_SESSION["student_id"];
    $message = $_POST["message"];

    $sql = "INSERT INTO requests (student_id, message) VALUES ('$student_id', '$message')";
    if ($conn->query($sql) === TRUE) {
        $msg = "✅ Request sent to nurse!";
    } else {
        $msg = "❌ Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Send Request</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Send Request</h2>
    <p><?php echo $msg; ?></p>
    <a href="student_dashboard.php">⬅ Back to Dashboard</a>
</div>
</body>
</html>
