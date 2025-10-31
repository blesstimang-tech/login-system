<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
echo "<h2>Selamat datang, " . htmlspecialchars($user['username']) . "!</h2>";
echo "<p>Email: " . htmlspecialchars($user['email']) . "</p>";
echo "<a href='logout.php'>Logout</a>";
?>