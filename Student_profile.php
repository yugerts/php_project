<?php
session_start();
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "qrmedlinkdb";

$conn = new mysqli($host, $user, $pass, $dbname);

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit;
}

$student_id = $_SESSION["student_id"];
$sql = "SELECT * FROM students WHERE id='$student_id'";
$result = $conn->query($sql);
$student = $result->fetch_assoc();

// Handle form submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $grade_section = $_POST["grade_section"];
    $parent_name   = $_POST["parent_name"];
    $parent_contact = $_POST["parent_contact"];
    $address       = $_POST["address"];

    // handle profile pic
    $profile_pic = $student["profile_pic"];
    if (!empty($_FILES["profile_pic"]["name"])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $file_name = time() . "_" . basename($_FILES["profile_pic"]["name"]);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file)) {
            $profile_pic = $file_name;
        }
    }

    // update database
    $sql = "UPDATE students 
            SET grade_section='$grade_section',
                parent_name='$parent_name',
                parent_contact='$parent_contact',
                address='$address',
                profile_pic='$profile_pic'
            WHERE id='$student_id'";

    if ($conn->query($sql)) {
        header("Location: student_dashboard.php"); // redirect after save
        exit;
    } else {
        $msg = "❌ Error updating profile.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Profile</title>
    <style>
        body { font-family: Arial; background: #f4f4f9; padding: 20px; }
        .profile-card { background: #fff; padding: 20px; border-radius: 12px; max-width: 450px; margin: auto; box-shadow: 0 4px 12px rgba(0,0,0,.1);}
        .profile-card img { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; margin-bottom: 10px; }
        .btn { padding: 10px 15px; background: #22c55e; color: #fff; border: none; border-radius: 6px; cursor: pointer; }
        .btn:hover { background: #16a34a; }
        input, textarea { width: 100%; padding: 8px; margin: 5px 0; border-radius: 6px; border: 1px solid #ccc; }
    </style>
</head>
<body>
    <div class="profile-card">
        <h2>👤 Student Profile</h2>
        <?php if (!empty($msg)) echo "<p>$msg</p>"; ?>

        <form method="POST" enctype="multipart/form-data">
            <!-- Show current profile picture -->
            <img src="uploads/<?php echo $student["profile_pic"] ?: 'default.png'; ?>" alt="Profile Picture"><br>
            <input type="file" name="profile_pic" accept="image/*">

            <p><strong>Name:</strong> <?php echo $student["fname"] . " " . $student["lname"]; ?></p>
            <p><strong>LRN:</strong> <?php echo $student["lrn"]; ?></p>

            <label>Grade & Section:</label>
            <input type="text" name="grade_section" value="<?php echo $student["grade_section"] ?? ''; ?>" required>

            <label>Guardian Full Name:</label>
            <input type="text" name="parent_name" value="<?php echo $student["parent_name"] ?? ''; ?>" required>

            <label>Guardian Contact:</label>
            <input type="text" name="parent_contact" value="<?php echo $student["parent_contact"] ?? ''; ?>" required>

            <label>Address:</label>
            <textarea name="address" required><?php echo $student["address"] ?? ''; ?></textarea>

            <button type="submit" class="btn">💾 Save & Continue</button>
        </form>

        <br>
        <form action="logout.php" method="POST">
            <button type="submit" class="btn" style="background:#ef4444">🚪 Logout</button>
        </form>
    </div>
</body>
</html>
