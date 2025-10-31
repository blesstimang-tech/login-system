<?php
require 'database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    
    if ($stmt->execute([$username, $email, $password])) {
        echo "Registrasi berhasil! Silakan login.";
    } else {
        echo "Terjadi kesalahan saat registrasi.";
    }
}
?>

<form method="POST">
  <label>Username:</label><br>
  <input type="text" name="username" required><br>

  <label>Email:</label><br>
  <input type="email" name="email" required><br>

  <label>Password:</label><br>
  <input type="password" name="password" required><br>

  <button type="submit">Daftar</button>
</form>