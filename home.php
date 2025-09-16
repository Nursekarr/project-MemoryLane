<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Home - Memory Lane</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="bubble"></div><div class="bubble"></div><div class="bubble"></div><div class="bubble"></div><div class="bubble"></div>
  <div class="container">
      <div class="title">🌸 Memory Lane</div>
      <div class="tagline">Hai <?php echo $_SESSION["username"]; ?>, simpan kenangan indahmu 📸</div>
      <h2>Dashboard</h2>
      <a href="upload.php"><button>Upload Foto</button></a><br><br>
      <a href="gallery.php"><button>Lihat Galeri</button></a><br><br>
      <a href="logout.php"><button>Logout</button></a>
  </div>
</body>
</html>
