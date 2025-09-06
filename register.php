<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "qrmedlinkdb"; 

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fname = trim($_POST["fname"]);
    $mname = trim($_POST["mname"]);
    $lname = trim($_POST["lname"]);
    $lrn = trim($_POST["lrn"]);
    $parent_fb = trim($_POST["parent_fb"]);
    $password = $_POST["password"];

    // ✅ Validation
    if (!preg_match("/^[0-9]{12}$/", $lrn)) {
        $message = "❌ LRN must be exactly 12 digits.";
    } elseif (strlen($password) < 8) {
        $message = "❌ Password must be at least 8 characters long.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        $sql = "INSERT INTO students (fname, mname, lname, lrn, parent_fb, password) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss", $fname, $mname, $lname, $lrn, $parent_fb, $hashed_password);

        if ($stmt->execute()) {
            $message = "✅ Register success! Redirecting to login...";
            $success = true;
        } else {
            $message = "❌ Error: " . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="stylesheet.css">
    <meta http-equiv="refresh" content="<?php echo $success ? '3;url=login.php' : ''; ?>">
</head>
<body class="register-bg">
  <div class="register-container">
    <div class="registe-container">
      <h2>Create Account</h2>
      <?php if (!empty($message)) echo "<p>$message</p>"; ?>
      <form action="register.php" method="POST">
        <h3>Student Info</h3>
        <input type="number" name="lrn" placeholder="LRN (12 digits)"
       required minlength="12" maxlength="12"
       oninput="if(this.value.length > 12) this.value = this.value.slice(0,12);">
        <input type="password" name="password" placeholder="Password (min 8 chars)" required minlength="8">
        <input type="text" name="fname" placeholder="First Name" required>
        <input type="text" name="mname" placeholder="Middle Name">
        <input type="text" name="lname" placeholder="Last Name" required>
        
        <h3>Parent/Guardian Info</h3>
        <input type="text" name="parent_fb" placeholder="Parent Facebook" required>
        <a href="login.php">Already have an account?</a>
        <button type="submit">Register</button>
      </form>
      <br>
       
    </div>
  </div>
</body>
</html>
