<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit();
}
$files = glob("uploads/*.*");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Gallery - Memory Lane</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="bubble"></div><div class="bubble"></div><div class="bubble"></div><div class="bubble"></div><div class="bubble"></div>
  <div class="container">
      <div class="title">🌸 Memory Lane Gallery</div>
      <div class="tagline">Kenangan-kenangan yang sudah kamu simpan ✨</div>
      <h2>Galeri Foto</h2>
      <div class="gallery">
          <?php foreach($files as $file): ?>
              <img src="<?php echo $file; ?>" alt="Foto">
          <?php endforeach; ?>
      </div>
      <br>
      <a href="home.php">Kembali</a>
  </div>
</body>
</html>
