<?php
include('../includes/db.php');  
session_start();

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        // Successful login
        $_SESSION['user_id'] = $user['id']; 
        header("Location: ../index.php"); 
        exit();
    } else {
        $error_message = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f9f9f9;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .login-container {
      background: #fff;
      width: 350px;
      border-radius: 15px;
      box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
      overflow: hidden;
    }

    .login-header {
      background: #0e5523ff;
      padding: 30px;
      text-align: center;
      color: white;
      font-size: 22px;
      font-weight: bold;
      border-radius: 15px 15px 0 0;
    }

    .login-body {
      padding: 30px 25px;
      text-align: center;
    }

    .input-field {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: none;
      border-radius: 25px;
      background: #f0f0f0;
      font-size: 15px;
    }

    .forgot-link {
      display: block;
      margin: 8px 0 20px;
      font-size: 13px;
      color: #0e5523ff;
      text-decoration: none;
    }

    .forgot-link:hover {
      text-decoration: underline;
    }

    .btn {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 25px;
      background: #0e5523ff;
      color: white;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }

    .btn:hover {
      background: #0e5523ff;
    }

    .signup-text {
      margin-top: 20px;
      font-size: 14px;
      color: #333;
    }

    .signup-text a {
      color: #0e5523ff;
      font-weight: bold;
      text-decoration: none;
    }

    .signup-text a:hover {
      text-decoration: underline;
    }

    .error-message {
      color: #e74c3c;
      font-size: 14px;
      margin-top: 10px;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="login-header">Welcome to BookNest <br>Sign In</div>
    <div class="login-body">
      <form method="POST">
        <input type="email" name="email" class="input-field" placeholder="Email" required>
        <input type="password" name="password" class="input-field" placeholder="Password" required>
        <button type="submit" name="login" class="btn">SIGN IN</button>
      </form>

      <?php if (isset($error_message)): ?>
        <p class="error-message"><?= htmlspecialchars($error_message); ?></p>
      <?php endif; ?>

      <div class="signup-text">
        Don't have an account? <a href="register.php">SIGN UP NOW</a>
      </div>
    </div>
  </div>
</body>
</html>
