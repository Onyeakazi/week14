<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Portal</title>
  <style>
    body { font-family: sans-serif; background: #0f172a; color: #f8fafc; margin: 0; }
    .nav { display: flex; justify-content: space-between; padding: 15px 30px; background: #1e293b; border-bottom: 1px solid #334155; }
    .nav a { color: #f8fafc; text-decoration: none; margin-left: 15px; font-weight: 500; }
    .container { max-width: 600px; margin: 40px auto; padding: 0 20px; }
  </style>
</head>
<body>
  <div class="nav">
    <strong style="color: #8b9cff;">Student Portal</strong>
    <div>
      <?php if (isset($_SESSION["logged_student"])): ?>
        <a href="dashboard.php">My Dashboard</a>
        <a href="logout.php" style="color: #ef4444;">Log Out</a>
      <?php else: ?>
        <a href="login.php">Student Login</a>
      <?php endif; ?>
    </div>
  </div>
  <div class="container">