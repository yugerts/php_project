<?php
session_start();
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "qrmedlinkdb";

$conn = new mysqli($host, $user, $pass, $dbname);

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION["student_id"];
$msg = "";

// Handle request form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST["message"])) {
    $message = $_POST["message"];
    $sql = "INSERT INTO requests (student_id, message) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $student_id, $message);

    if ($stmt->execute()) {
        $msg = "✅ Request sent to nurse!";
    } else {
        $msg = "❌ Error: " . $conn->error;
    }
}

// Fetch student info for profile
$sql = "SELECT fname, mname, lname, lrn, grade_section, parent_name, parent_contact, parent_fb, address, profile_pic 
        FROM students WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Portal</title>
    <link rel="stylesheet" href="stylesheet.css">
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; }
        .navbar {
            background: #0077cc; padding: 15px; display: flex; justify-content: space-between; align-items: center;
        }
        .navbar a {
            color: white; margin: 0 15px; text-decoration: none; font-weight: bold;
        }
        .navbar a:hover { text-decoration: underline; }
        .container {
            max-width: 700px; margin: 30px auto; background: white; padding: 20px;
            border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        h2 { color: #333; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .profile-info p { margin: 5px 0; }
        .profile-pic { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; margin-bottom: 10px; }
        textarea { width: 100%; height: 100px; padding: 10px; margin-bottom: 10px; border-radius: 6px; border: 1px solid #ccc; }
        button {
            background: #0077cc; color: white; border: none; padding: 10px 20px;
            border-radius: 6px; cursor: pointer;
        }
        button:hover { background: #005fa3; }
    </style>
</head>
<body>

<!-- NAVIGATION BAR -->
<div class="navbar">
    <div>
        <a href="student_dashboard.php">🏠 Dashboard</a>
        <a href="#profile">👤 Profile</a>
        <a href="send_request.php">📩 Send Request</a>
    </div>
    <div>
        <form action="logout.php" method="POST" style="display:inline">
            <button type="submit" class="link-button" 
                    style="background:none;border:none;color:#fff;cursor:pointer;font-weight:700;">
                🚪 Logout
            </button>
        </form>
    </div>
</div>

<!-- REQUEST FORM -->
<div class="container">
    <h2>📩 Send Request</h2>
    <?php if (!empty($msg)) echo "<p class='".(strpos($msg,'✅')!==false?'success':'error')."'>$msg</p>"; ?>
    
    <form method="POST">
        <textarea name="message" placeholder="Write your request here..." required></textarea>
        <button type="submit">Send</button>
    </form>
</div>

<!-- PROFILE SECTION -->
<div class="container" id="profile">
    <h2>👤 Student Profile</h2>
    <div class="profile-info">
        <!-- Profile Picture -->
        <img src="uploads/<?php echo $student['profile_pic'] ?: 'default.png'; ?>" 
             alt="Profile Picture" class="profile-pic">

        <p><strong>LRN:</strong> <?php echo htmlspecialchars($student["lrn"]); ?></p>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($student["fname"]." ".$student["mname"]." ".$student["lname"]); ?></p>
        <p><strong>Grade & Section:</strong> <?php echo htmlspecialchars($student["grade_section"] ?? "Not set"); ?></p>
        <p><strong>Guardian Name:</strong> <?php echo htmlspecialchars($student["parent_name"] ?? "Not set"); ?></p>
        <p><strong>Guardian Contact:</strong> <?php echo htmlspecialchars($student["parent_contact"] ?? "Not set"); ?></p>
        <p><strong>Guardian Facebook:</strong> <?php echo htmlspecialchars($student["parent_fb"] ?? "Not set"); ?></p>
        <p><strong>Address:</strong> <?php echo htmlspecialchars($student["address"] ?? "Not set"); ?></p>
    </div>
</div>

</body>
</html>
