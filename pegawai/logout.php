<?php
session_start();
session_destroy();

// Redirect dengan JavaScript
echo "<script>window.location = '/simplexPutri/index.php';</script>";

// Atau lebih aman langsung pakai header PHP
// header("Location: /simplexPutri/pegawai/data/fungsiTujuanDanKendala/fungsiTujuanDanKendala.php");
// exit;
?>