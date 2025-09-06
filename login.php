<?php
session_start();
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "qrmedlinkdb";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $lrn = $_POST["lrn"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM students WHERE lrn='$lrn'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $student = $result->fetch_assoc();
        if (password_verify($password, $student["password"])) {
            $_SESSION["student_id"] = $student["id"];
            $_SESSION["student_name"] = $student["fname"] . " " . $student["lname"];

            // ✅ Check if profile is already filled
            if (
                empty($student["grade_section"]) ||
                empty($student["parent_name"]) ||
                empty($student["parent_contact"]) ||
                empty($student["address"])
            ) {
                // Redirect to profile setup
                header("Location: student_profile.php");
                exit;
            } else {
                // Redirect to dashboard if complete
                header("Location: student_dashboard.php");
                exit;
            }

        } else {
            $message = "❌ Invalid password.";
        }
    } else {
        $message = "❌ No account found with that LRN.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - SCAN N' GO</title>
    <link rel="stylesheet" href="stylesheet.css">
</head>
<body class="login-bg">
  <div class="main-container">
    <div class="form-container">
      <h2>Login</h2>
      <?php if (!empty($message)) echo "<p>$message</p>"; ?>
      <?php
      if (isset($_GET['msg']) && $_GET['msg'] === 'loggedout') {
          echo "<p style='color:green; font-weight:bold;'>✅ You have been logged out.</p>";
      }
      ?>
      
      <form method="POST" action="">
        <input type="text" name="lrn" placeholder="LRN / Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <br>
        <a href="register.php">Don't have an account?</a>
        <button type="submit">Login</button>
      </form>
      <br>
      <button onclick="window.location.href='index.php'">Go Back</button>
    </div>
  </div>
</body>
</html>
