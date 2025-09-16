<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit();
}
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $targetDir = "uploads/";
    $targetFile = $targetDir . basename($_FILES["file"]["name"]);
    if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile)) {
        $message = "Foto berhasil diupload!";
    } else {
        $message = "Gagal upload foto.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Upload - Memory Lane</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="bubble"></div><div class="bubble"></div><div class="bubble"></div><div class="bubble"></div><div class="bubble"></div>
  <div class="container">
      <div class="title">🌸 Memory Lane Upload</div>
      <div class="tagline">Tambahkan momen spesialmu di sini 📤</div>
      <h2>Upload Foto</h2>
      <?php if (!empty($message)) echo "<p>$message</p>"; ?>
      <form method="POST" enctype="multipart/form-data">
          <input type="file" name="file" required><br>
          <button type="submit">Upload</button>
      </form>
      <a href="home.php">Kembali</a>
  </div>
</body>
</html>
