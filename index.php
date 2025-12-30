<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Login - Qisthy Hijab</title>
  
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    /* --- CSS Modern Setup --- */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      position: relative;
    }

    /* Background Decoration (Blobs) */
    .decoration-circle {
      position: absolute;
      border-radius: 50%;
      z-index: -1;
      filter: blur(60px);
      opacity: 0.6;
    }
    .circle-1 {
      width: 300px;
      height: 300px;
      background: #a18cd1;
      top: -50px;
      left: -50px;
    }
    .circle-2 {
      width: 400px;
      height: 400px;
      background: #fbc2eb;
      bottom: -100px;
      right: -100px;
    }

    /* Main Card Container */
    .login-container {
      background: rgba(255, 255, 255, 0.95);
      width: 900px;
      max-width: 95%;
      height: 550px;
      display: flex;
      border-radius: 20px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
      overflow: hidden;
    }

    /* Left Side: Branding / Image */
    .brand-section {
      flex: 1;
      background: linear-gradient(45deg, #a18cd1 0%, #fbc2eb 100%);
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      color: white;
      text-align: center;
      padding: 40px;
      position: relative;
    }

    .brand-section::after {
      content: '';
      position: absolute;
      width: 100%;
      height: 100%;
      background: url('https://www.transparenttextures.com/patterns/cubes.png'); /* Pattern halus */
      opacity: 0.1;
    }

    .brand-icon {
      font-size: 4rem;
      margin-bottom: 20px;
      background: rgba(255, 255, 255, 0.2);
      width: 100px;
      height: 100px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      backdrop-filter: blur(5px);
    }

    .brand-title {
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 10px;
    }

    .brand-tagline {
      font-size: 0.9rem;
      opacity: 0.9;
      font-weight: 300;
    }

    /* Right Side: Form */
    .form-section {
      flex: 1.2;
      padding: 50px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .form-header {
      margin-bottom: 30px;
    }

    .form-title {
      font-size: 1.8rem;
      color: #333;
      font-weight: 600;
    }

    .form-subtitle {
      color: #666;
      font-size: 0.9rem;
      margin-top: 5px;
    }

    /* Input Styling */
    .form-group {
      margin-bottom: 20px;
    }

    .input-wrapper {
      position: relative;
    }

    .input-icon {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #a18cd1;
      font-size: 1.1rem;
      transition: 0.3s;
    }

    .form-input {
      width: 100%;
      padding: 15px 15px 15px 45px;
      border: 2px solid #eee;
      border-radius: 12px;
      font-size: 0.95rem;
      transition: all 0.3s ease;
      background: #f9f9f9;
      outline: none;
    }

    .form-input:focus {
      border-color: #a18cd1;
      background: #fff;
      box-shadow: 0 5px 15px rgba(161, 140, 209, 0.1);
    }

    .form-input:focus + .input-icon {
      color: #825ee4;
    }

    /* Links */
    .forgot-password {
      text-align: right;
      margin-bottom: 30px;
    }

    .forgot-password a {
      color: #888;
      text-decoration: none;
      font-size: 0.85rem;
      font-weight: 500;
      transition: 0.3s;
    }

    .forgot-password a:hover {
      color: #a18cd1;
    }

    /* Button */
    .submit-btn {
      width: 100%;
      padding: 15px;
      background: linear-gradient(to right, #a18cd1, #fbc2eb);
      border: none;
      border-radius: 12px;
      color: white;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 5px 15px rgba(161, 140, 209, 0.3);
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 10px;
    }

    .submit-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(161, 140, 209, 0.4);
    }

    .submit-btn:active {
      transform: translateY(0);
    }

    /* Update CSS untuk class .brand-icon (Wadah Lingkaran) */
    .brand-icon {
      width: 300px;       /* Ukuran lingkaran sedikit diperbesar biar lega */
      height: 300px;
      background: rgba(255, 255, 255, 0.25); /* Latar transparan putih */
      border-radius: 50%; /* Membuat bentuk bulat */
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 20px;
      backdrop-filter: blur(5px);
      border: 2px solid rgba(255, 255, 255, 0.3); /* List pinggir halus */
    }

    /* CSS Baru untuk Image Logo */
    .logo-img {
      width: 100%;
      height: 100%;
      object-fit: contain; /* PENTING: Agar gambar tidak gepeng/terpotong */
      padding: 10px;       /* Memberi jarak napas agar logo tidak mepet pinggir */
      filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2)); /* Bayangan halus pada logo */
    }

    /* Mobile Responsiveness */
    @media (max-width: 768px) {
      .login-container {
        flex-direction: column;
        height: auto;
        width: 90%;
      }
      .brand-section {
        padding: 30px;
      }
      .brand-icon {
        width: 60px;
        height: 60px;
        font-size: 2rem;
      }
      .form-section {
        padding: 30px;
      }

      
      
    }
  </style>
</head>
<body>

  <div class="decoration-circle circle-1"></div>
  <div class="decoration-circle circle-2"></div>

  <div class="login-container">
    
    <div class="brand-section">
      <div class="brand-icon">
         <img src="assets/img/logo/logo.png" alt="Logo Qisthy Hijab" class="logo-img">
      </div>
      <h1 class="brand-title">Qisthy Hijab</h1>
      <p class="brand-tagline">Sistem Informasi Manajemen & Peramalan Produksi</p>
    </div>

    <div class="form-section">
      <div class="form-header">
        <h2 class="form-title">Selamat Datang!</h2>
        <p class="form-subtitle">Silakan masuk untuk mengelola data produksi.</p>
      </div>

      <form method="post" action="proses_login.php">
        
        <div class="form-group">
          <div class="input-wrapper">
            <input 
              type="email" 
              id="email" 
              name="email" 
              class="form-input" 
              placeholder="Masukkan Email Anda" 
              required
            >
            <i class="fas fa-envelope input-icon"></i>
          </div>
        </div>

        <div class="form-group">
          <div class="input-wrapper">
            <input 
              type="password" 
              id="pass" 
              name="pass" 
              class="form-input" 
              placeholder="Masukkan Kata Sandi" 
              required
            >
            <i class="fas fa-lock input-icon"></i>
          </div>
        </div>

        <div class="forgot-password">
          <a href="#" onclick="alert('Silakan hubungi Super Admin untuk reset password!'); return false;">
            Lupa kata sandi?
          </a>
        </div>

        <button type="submit" class="submit-btn">
          Masuk Sekarang <i class="fas fa-arrow-right"></i>
        </button>

      </form>
    </div>
  </div>

</body>
</html>