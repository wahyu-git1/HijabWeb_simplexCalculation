<?php

session_start();
if (empty($_SESSION['role']) || $_SESSION['role'] != 1) {
  echo "<script>alert('Anda tidak memiliki hak akses.'); window.location.href = '../../../index.php';</script>";
  exit;
}
include "../../../koneksi.php";
// Ambil parameter dari URL
$nama_item = isset($_GET['nama_item']) ? $_GET['nama_item'] : '';
$kendala_id = isset($_GET['kendala_id']) ? $_GET['kendala_id'] : '';

// Hapus data berdasarkan kedua parameter
$deleteQuery = mysqli_query($koneksi, "DELETE FROM detail_kendala 
                                      WHERE id_kendala='$kendala_id' 
                                      AND nama_item='$nama_item'");

if ($deleteQuery) {
    echo "<script>alert('Data detail kendala berhasil dihapus!'); window.location.href='detailKendala.php?kendala_id=$kendala_id';</script>";
    exit;
} else {
    echo "<script>alert('Gagal menghapus data detail kendala!'); window.location.href='detailKendala.php?kendala_id=$kendala_id';</script>";
    exit;
}
?>

