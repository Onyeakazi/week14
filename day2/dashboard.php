<?php
session_start();

// Security Guard: If not logged in, send them back to login.php!
if (!isset($_SESSION["logged_student"])) {
    header("Location: login.php");
    exit();
}

require_once "header.php";
?>
  <div style="background: #1e293b; border: 1px solid #334155; border-radius: 8px; padding: 25px;">
    <h2 style="color: #10b981; margin-top: 0;">Welcome to your Dashboard!</h2>
    <p>Logged in as: <strong><?= htmlspecialchars($_SESSION['logged_student']) ?></strong></p>
    <p>Session started at: <strong><?= $_SESSION['login_time'] ?></strong></p>
    <hr style="border:0; border-top:1px solid #334155; margin:20px 0;">
    <p style="color: #94a3b8;">This page is completely protected. Anyone who tries to visit <code>dashboard.php</code> directly without logging in will be kicked back to the login page automatically!</p>
    <a href="logout.php" style="display:inline-block; padding:10px 16px; background:#ef4444; color:#fff; text-decoration:none; border-radius:4px; font-weight:bold;">Log Out Safely</a>
  </div>
</body>
</html>
