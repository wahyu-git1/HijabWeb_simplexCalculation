<?php
// filepath: c:\laragon\www\simplexPutri\pegawai\data_wisata\manajementHijab\delete.php
session_start();
if (empty($_SESSION['role']) || $_SESSION['role'] != 2) {
  echo "<script>alert('Anda tidak memiliki hak akses.'); window.location.href = '../../../index.php';</script>";
  exit;
}
include "../../../koneksi.php";

if (isset($_GET['kendala_id'])) {
  $kendala_id = $_GET['kendala_id'];
  $delete = mysqli_query($koneksi, "DELETE FROM kendala WHERE kendala_id='$kendala_id'");
  if ($delete) {
    echo "<script>alert('Data hijab berhasil dihapus!'); window.location.href='manajementKendala.php';</script>";
    exit;
  } else {
    echo "<script>alert('Gagal menghapus data hijab!'); window.location.href='manajementKendala.php';</script>";
    exit;
  }
} else {
  echo "<script>alert('ID hijab tidak ditemukan!'); window.location.href='manajementKendala.php';</script>";
  exit;
}
?>