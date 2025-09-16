<?php
session_start();
include "db.php";

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row["password"])) {
            $_SESSION["username"] = $username;
            header("Location: home.php");
            exit();
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Memory Lane</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="bubble"></div><div class="bubble"></div><div class="bubble"></div><div class="bubble"></div><div class="bubble"></div>
  <div class="container">
      <div class="title">🌸 Welcome to Memory Lane</div>
      <div class="tagline">Simpan kenanganmu di sini ✨</div>
      <h2>Login</h2>
      <?php if (!empty($error)) echo "<p style='color:red'>$error</p>"; ?>
      <form method="POST">
          <input type="text" name="username" placeholder="Username" required><br>
          <input type="password" name="password" placeholder="Password" required><br>
          <button type="submit">Login</button>
      </form>
      <a href="register.php">Belum punya akun? Daftar</a>
  </div>
</body>
</html>
