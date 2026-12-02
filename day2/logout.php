<?php
session_start();
session_destroy(); // Wipes all session variables
header("Location: login.php");
exit();
?>