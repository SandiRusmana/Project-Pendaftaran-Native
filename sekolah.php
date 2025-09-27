<?php
include "koneksi.php";
session_start();
if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}

// tambah
if (isset($_POST['tambah'])) {
  $nama = $_POST['nama'];
  mysqli_query($koneksi, "INSERT INTO sekolah_tujuan (nama_sekolah) VALUES ('$nama')");
  header("location: sekolah.php");
}
// hapus
if (isset($_GET['hapus'])) {
  $id = $_GET['hapus'];
  mysqli_query($koneksi, "DELETE FROM sekolah_tujuan WHERE id_sekolah=$id");
  header("location: sekolah.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sekolah Tujuan</title>
</head>
<body>
  <h1>CRUD Sekolah Tujuan</h1>
  <a href="index.php">Kembali ke Pelajar</a> | 
  <a href="logout.php">Logout</a>
  <hr>
  <form method="post">
    <input type="text" name="nama" placeholder="Nama Sekolah" required>
    <button type="submit" name="tambah">Tambah</button>
  </form>
  <hr>
  <table border="1" cellpadding="5">
    <tr><th>ID</th><th>Nama Sekolah</th><th>Aksi</th></tr>
    <?php
    $result = $koneksi->query("SELECT * FROM sekolah_tujuan ORDER BY id_sekolah DESC");
    while ($row = $result->fetch_assoc()) {
      echo "<tr>
      <td>{$row['id_sekolah']}</td>
      <td>{$row['nama_sekolah']}</td>
      <td><a href='?hapus={$row['id_sekolah']}' onclick=\"return confirm('Yakin hapus?')\">Hapus</a></td>
      </tr>";
    }
    ?>
  </table>
</body>
</html>
