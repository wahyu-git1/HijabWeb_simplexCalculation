<?php
include "koneksi.php";
$email = $_POST['email'];
$password = $_POST['pass'];

//$query = mysqli_query("SELECT COUNT(username) AS jumlah FROM tb_user WHERE username='$username' AND password='".md5( $password )."'");
$query = mysqli_query($koneksi,"select nama_lengkap, email, password, role from users where email ='$email' and password ='$password'");
$cek = mysqli_num_rows($query);
if ($cek == 1){
	$data = mysqli_fetch_assoc($query);
	if($data['role']==1){
		// buat session login dan username
		session_start();
		$_SESSION['email'] = $email;
		$_SESSION['role'] = "1";
		$email = $_SESSION['email'];	
		// alihkan ke halaman dashboard admin
		header('location:admin/data/manajementHijab/manajementHijab.php');	
	// cek jika user login sebagai pegawai
	}else if($data['role']==2){
		// buat session login dan username
		session_start();
		$_SESSION['email'] = $email;
		$_SESSION['role'] = 2;
		$email = $_SESSION['email'];
		// alihkan ke halaman dashboard pegawai
		header("location:pegawai/data/manajementHijab/manajementHijab.php");
	// cek jika user login sebagai pegawai
	}else {
		//header('location:index.html');
		echo "<script>alert('Username atau Password Salah!'); window.location = 'index.php'</script>";
	}
} else {
	//header('location:index.html');
	echo "<script>alert('Username atau Password Salah!'); window.location = 'index.php'</script>";
}
?>