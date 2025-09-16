<?php
include "db.php";

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        $error = "Gagal registrasi, username sudah dipakai!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - Memory Lane</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="bubble"></div><div class="bubble"></div><div class="bubble"></div><div class="bubble"></div><div class="bubble"></div>
  <div class="container">
      <div class="title">🌸 Welcome to Memory Lane</div>
      <div class="tagline">Ayo buat akunmu sekarang</div>
      <h2>Register</h2>
      <?php if (!empty($error)) echo "<p style='color:red'>$error</p>"; ?>
      <form method="POST">
          <input type="text" name="username" placeholder="Username" required><br>
          <input type="password" name="password" placeholder="Password" required><br>
          <button type="submit">Daftar</button>
      </form>
      <a href="index.php">Sudah punya akun? Login</a>
  </div>
</body>
</html>
