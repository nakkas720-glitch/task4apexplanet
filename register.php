<?php
require 'db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    // Server-side validation
    if (!$name) $errors[] = "Name is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email required.";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";
    if ($password !== $confirm) $errors[] = "Passwords do not match.";

    if (empty($errors)) {
        // Prepared statement to prevent SQL injection
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = "Email already registered.";
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $role = 'user';
            $ins = $conn->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
            $ins->bind_param('ssss', $name, $email, $hash, $role);
            if ($ins->execute()) {
                header('Location: login.php?registered=1');
                exit;
            } else {
                $errors[] = "Database error: " . $ins->error;
            }
        }
        $stmt->close();
    }
}

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register - ApexPlanet Task4</title>
  <link rel="stylesheet" href="style.css">
  <script src="script.js" defer></script>
</head>
<body class="container">
  <h2>Register</h2>
  <?php if ($errors): ?>
    <div class="errors">
      <ul><?php foreach($errors as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?></ul>
    </div>
  <?php endif; ?>
  <form method="post" id="registerForm" onsubmit="return validateRegister();">
    <label>Name</label><br>
    <input type="text" name="name" id="name"><br>
    <label>Email</label><br>
    <input type="email" name="email" id="email"><br>
    <label>Password</label><br>
    <input type="password" name="password" id="password"><br>
    <label>Confirm Password</label><br>
    <input type="password" name="confirm_password" id="confirm_password"><br><br>
    <button type="submit">Register</button>
  </form>
  <p>Already registered? <a href="login.php">Login here</a></p>
</body>
</html>
