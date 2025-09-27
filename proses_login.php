<?php
include "koneksi.php";
session_start();

if (isset($_POST['login'])) {
  $user = $_POST['username'];
  $pass = $_POST['password'];

  $cek = mysqli_query($koneksi, "SELECT * FROM login WHERE username='$user' AND password='$pass'");
  if (mysqli_num_rows($cek) > 0) {
    $_SESSION['user'] = $user;
    header("Location: index.php");
  } else {
    echo "<script>alert('Login gagal');window.location='login.php';</script>";
  }
}
?>
