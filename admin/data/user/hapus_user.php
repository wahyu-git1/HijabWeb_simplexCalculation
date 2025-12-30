<?php
session_start();

// Pastikan hanya admin (role = 1) yang boleh menghapus
if (empty($_SESSION['role']) || $_SESSION['role'] != 1) {
    echo "<script>alert('Anda tidak memiliki hak akses.'); window.location.href='../../../index.php';</script>";
    exit;
}

include "../../../koneksi.php";

if (isset($_GET['id_user'])) {
    // Escape untuk keamanan
    $id_user = mysqli_real_escape_string($koneksi, $_GET['id_user']);

    // 1. Cek jumlah admin
    $cek_admin  = mysqli_query($koneksi, "SELECT COUNT(*) AS total_admin FROM users WHERE role = 1");
    $data_admin = mysqli_fetch_assoc($cek_admin);

    // 2. Ambil role user yang akan dihapus
    $cek_user = mysqli_query($koneksi, "SELECT role FROM users WHERE id = '$id_user'");
    $user     = mysqli_fetch_assoc($cek_user);

    if (!$user) {
        echo "<script>alert('User tidak ditemukan!'); window.location.href='data_user.php';</script>";
        exit;
    }

    // 3. Jika user adalah admin terakhir, larang penghapusan
    if ($user['role'] == 1 && $data_admin['total_admin'] <= 1) {
        echo "<script>alert('Tidak dapat menghapus admin terakhir!'); window.location.href='data_user.php';</script>";
        exit;
    }

    // 4. Hapus user
    $delete = mysqli_query($koneksi, "DELETE FROM users WHERE id = '$id_user'");
    if ($delete) {
        echo "<script>alert('Data User berhasil dihapus!'); window.location.href='data_user.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data User!'); window.location.href='data_user.php';</script>";
    }
} else {
    echo "<script>alert('ID user tidak valid!'); window.location.href='data_user.php';</script>";
}
?>
