<?php
session_start();

$error = "";

// Demo credentials
$correctUser = "student";
$correctPass = "123456";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user = trim($_POST["username"] ?? "");
    $pass = trim($_POST["password"] ?? "");

    if ($user === $correctUser && $pass === $correctPass) {
        // Success! Store in session
        $_SESSION["logged_student"] = $user;
        $_SESSION["login_time"] = date("g:i a");

        // Redirect to protected dashboard
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password. (Hint: student / 123456)";
    }
}

require_once "header.php";
?>
  <div style="background: #1e293b; border: 1px solid #334155; border-radius: 8px; padding: 25px;">
    <h2 style="margin-top: 0;">Sign In to Portal</h2>

    <?php if ($error): ?>
      <div style="color: #ef4444; background: rgba(239,68,68,0.1); padding: 10px; border-radius: 4px; margin-bottom: 15px;">
        <?= $error ?>
      </div>
    <?php endif; ?>

    <form action="login.php" method="POST">
      <div style="margin-bottom: 15px;">
        <label style="display:block; margin-bottom: 5px; color:#94a3b8;">Username</label>
        <input type="text" name="username" required style="width:100%; box-sizing:border-box; padding:10px; background:#0f172a; border:1px solid #334155; color:#fff; border-radius:4px;">
      </div>
      <div style="margin-bottom: 20px;">
        <label style="display:block; margin-bottom: 5px; color:#94a3b8;">Password</label>
        <input type="password" name="password" required style="width:100%; box-sizing:border-box; padding:10px; background:#0f172a; border:1px solid #334155; color:#fff; border-radius:4px;">
      </div>
      <button type="submit" style="width:100%; padding:12px; background:#8b9cff; color:#000; font-weight:bold; border:none; border-radius:4px; cursor:pointer;">Log In &rarr;</button>
    </form>
  </div>
</body>
</html>