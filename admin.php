<?php
require 'db.php';
session_start();
if (empty($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('HTTP/1.1 403 Forbidden');
    echo 'Access denied.';
    exit;
}

// Fetch users (prepared statement)
$stmt = $conn->prepare('SELECT id, name, email, role, created_at FROM users ORDER BY id DESC');
$stmt->execute();
$res = $stmt->get_result();
$users = $res->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Panel - ApexPlanet</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="container">
  <h2>Admin Panel</h2>
  <p><a href="dashboard.php">Back to Dashboard</a></p>
  <table class="users">
    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Created</th></tr></thead>
    <tbody>
      <?php foreach($users as $u): ?>
        <tr>
          <td><?php echo htmlspecialchars($u['id']); ?></td>
          <td><?php echo htmlspecialchars($u['name']); ?></td>
          <td><?php echo htmlspecialchars($u['email']); ?></td>
          <td><?php echo htmlspecialchars($u['role']); ?></td>
          <td><?php echo htmlspecialchars($u['created_at']); ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
