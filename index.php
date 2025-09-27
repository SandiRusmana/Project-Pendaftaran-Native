<?php
include "koneksi.php";
session_start();
if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}

// tambah data
if (isset($_POST['tambah'])) {
  $nama   = $_POST['nama'];
  $alamat = $_POST['alamat'];
  $kelas  = $_POST['kelas'];
  $sekolah= $_POST['sekolah_tujuan'];

  mysqli_query($koneksi, "INSERT INTO siswa (nama,alamat,kelas,sekolah_tujuan) 
                          VALUES ('$nama','$alamat','$kelas','$sekolah')");
  header("location: index.php");
}

// hapus data
if (isset($_GET['hapus'])) {
  $id = $_GET['hapus'];
  mysqli_query($koneksi, "DELETE FROM siswa WHERE id=$id");
  header("location: index.php");
}

// update data
if (isset($_POST['update'])) {
  $id     = $_POST['id'];
  $nama   = $_POST['nama'];
  $alamat = $_POST['alamat'];
  $kelas  = $_POST['kelas'];
  $sekolah= $_POST['sekolah_tujuan'];

  mysqli_query($koneksi, "UPDATE siswa 
                          SET nama='$nama', alamat='$alamat', kelas='$kelas', sekolah_tujuan='$sekolah' 
                          WHERE id=$id");
  header("location: index.php");
}

// ambil data edit
$editData = null;
if (isset($_GET['edit'])) {
  $id = $_GET['edit'];
  $result = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id=$id");
  $editData = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>CRUD Siswa</title>
</head>
<link rel="stylesheet" href="assets/style.css">
<body>
  <h1>Data Siswa</h1>
  <a href="logout.php">Logout</a>
  <hr>

  <form action="proses-pendaftaran.php" method="post">
    <?php if ($editData) { ?>
      <input type="hidden" name="id" value="<?= $editData['id'] ?>">
      <input type="text" name="nama" value="<?= $editData['nama'] ?>" required><br>
      <input type="text" name="alamat" value="<?= $editData['alamat'] ?>" required><br>
      <input type="text" name="kelas" value="<?= $editData['kelas'] ?>" required><br>
      <input type="text" name="sekolah_tujuan" value="<?= $editData['sekolah_tujuan'] ?>" required><br>
      <button type="submit" name="update">Update</button>
      <a href="index.php">Batal</a>
    <?php } else { ?>
      <input type="text" name="nama" placeholder="Nama" required><br>
      <input type="text" name="alamat" placeholder="Alamat" required><br>
      <input type="text" name="kelas" placeholder="Kelas" required><br>
      <input type="text" name="sekolah_tujuan" placeholder="Sekolah Tujuan" required><br>
      <button type="submit" name="tambah">Tambah</button>
    <?php } ?>
  </form>

  <hr>
  <table border="1" cellpadding="5" cellspacing="0">
    <tr>
      <th>ID</th>
      <th>Nama</th>
      <th>Alamat</th>
      <th>Kelas</th>
      <th>Sekolah Tujuan</th>
      <th>Aksi</th>
    </tr>
    <?php
    $result = $koneksi->query("SELECT * FROM siswa ORDER BY id DESC");
    while ($row = $result->fetch_assoc()) {
      echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['nama']}</td>
        <td>{$row['alamat']}</td>
        <td>{$row['kelas']}</td>
        <td>{$row['sekolah_tujuan']}</td>
        <td>
          <a href='?edit={$row['id']}'>Edit</a> | 
          <a href='?hapus={$row['id']}' onclick=\"return confirm('Yakin hapus?')\">Hapus</a>
        </td>
      </tr>";
    }
    ?>
  </table>
</body>
</html>
