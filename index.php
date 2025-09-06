<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>QR MedLink • Home</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background: #f4f6f9;
      color: #333;
    }
    header {
      background: #2c3e50;
      color: #fff;
      padding: 15px;
      text-align: center;
    }
    nav {
      margin-top: 10px;
    }
    nav a {
      margin: 0 10px;
      text-decoration: none;
      color: #fff;
      font-weight: bold;
    }
    .container {
      max-width: 900px;
      margin: 40px auto;
      padding: 20px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    h1, h2 {
      text-align: center;
    }
    p {
      line-height: 1.6;
      text-align: justify;
    }
    .buttons {
      display: flex;
      justify-content: center;
      gap: 15px;
      margin-top: 25px;
    }
    .btn {
      background: #27ae60;
      color: white;
      padding: 12px 20px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
      transition: 0.2s;
    }
    .btn:hover {
      background: #219150;
    }
    footer {
      background: #2c3e50;
      color: #fff;
      text-align: center;
      padding: 15px;
      margin-top: 40px;
    }
  </style>
</head>
<body>

  <header>
    <h1>QR MedLink</h1>
    <nav>
      <a href="#about">About</a>
      <a href="register.php">Register</a>
      <a href="login.php">Login</a>
    </nav>
  </header>

  <div class="container" id="about">
    <h2>About Our Research</h2>
    <p>
      The <strong>QR MedLink System</strong> is a research-based project designed to improve 
      health assistance in schools using QR code technology. Students can register, 
      log in, and send health requests directly to the school nurse without the need 
      to leave their classroom. This system aims to:
    </p>
    <ul>
      <li>Provide faster response from the clinic staff.</li>
      <li>Ensure student safety and convenience.</li>
      <li>Minimize disruption during class hours.</li>
      <li>Promote technology-driven healthcare solutions in education.</li>
    </ul>
    <p>
      By simply scanning a QR code, students can access the system, send their 
      symptoms (e.g., headache, stomach pain), and the nurse receives an alert 
      instantly for immediate action.
    </p>

    <div class="buttons">
      <a class="btn" href="register.php">Create Account</a>
      <a class="btn" href="login.php">Student Login</a>
    </div>
  </div>

  <footer>
    © <span id="year"></span> QR MedLink Research Project
  </footer>

  <script>
    document.getElementById("year").textContent = new Date().getFullYear();
  </script>

</body>
</html>
