<?php
require 'db.php';
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$name = htmlspecialchars($_SESSION['user_name']);
$role = $_SESSION['user_role'];
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard - ApexPlanet</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="container">
  <h2>Welcome, <?php echo $name; ?> (<?php echo $role; ?>)</h2>
  <p>This is the user dashboard. Content varies by role.</p>

  <?php if ($role === 'admin'): ?>
    <p><a href="admin.php">Go to Admin Panel</a></p>
  <?php endif; ?>

  <p><a href="logout.php">Logout</a></p>
</body>
</html>
