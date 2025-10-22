<?php
require 'db.php';
session_start();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
    if (!$password) $errors[] = 'Password required.';

    if (empty($errors)) {
        $stmt = $conn->prepare('SELECT id, name, password, role FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $name, $hash, $role);
            $stmt->fetch();
            if (password_verify($password, $hash)) {
                // Successful login
                $_SESSION['user_id'] = $id;
                $_SESSION['user_name'] = $name;
                $_SESSION['user_role'] = $role;
                header('Location: dashboard.php');
                exit;
            } else {
                $errors[] = 'Invalid credentials.';
            }
        } else {
            $errors[] = 'Invalid credentials.';
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login - ApexPlanet Task4</title>
  <link rel="stylesheet" href="style.css">
  <script src="script.js" defer></script>
</head>
<body class="container">
  <h2>Login</h2>
  <?php if (!empty($_GET['registered'])): ?>
    <div class="success">Registration successful. Please login.</div>
  <?php endif; ?>
  <?php if ($errors): ?>
    <div class="errors"><ul><?php foreach($errors as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?></ul></div>
  <?php endif; ?>
  <form method="post" id="loginForm" onsubmit="return validateLogin();">
    <label>Email</label><br>
    <input type="email" name="email" id="email"><br>
    <label>Password</label><br>
    <input type="password" name="password" id="password"><br><br>
    <button type="submit">Login</button>
  </form>
  <p>Not registered? <a href="register.php">Register here</a></p>
</body>
</html>
