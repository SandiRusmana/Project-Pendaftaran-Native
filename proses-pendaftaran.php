<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nama   = $_POST['nama'];
  $alamat = $_POST['alamat'];
  $kelas  = $_POST['kelas'];
  $sekolah_tujuan = $_POST['sekolah_tujuan'];

  $sql = "INSERT INTO siswa (nama, alamat, kelas, sekolah_tujuan) 
            VALUES ('$nama','$alamat','$kelas','$sekolah_tujuan')";

  if ($koneksi->query($sql)) {
    echo "<div style='
                background:#27ae60;
                color:white;
                padding:15px;
                margin:20px auto;
                width:60%;
                border-radius:8px;
                text-align:center;
                font-size:18px;
                font-weight:bold;'>
                🎉 Selamat anda diterima di sekolah impian anda: <br>
                <span style='font-size:20px;'>$sekolah_tujuan</span>
              </div>";
    echo "<br><a href='index.php'>Kembali ke Beranda</a>";
  } else {
    echo "Gagal: " . $koneksi->error;
  }
}
