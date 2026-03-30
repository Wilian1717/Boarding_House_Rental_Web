<?php
session_start();
$isLoggedIn = isset($_SESSION['username']) ? 'true' : 'false';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kost Fajar888</title>

  <!-- GOOGLE FONT -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

  <!-- CSS 1 -->
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
      box-sizing: border-box;
    }

    body {
      background-color: #fff;
      color: #222;
      overflow-x: hidden;
      scroll-behavior: smooth;
    }

    /* HEADER */
    header {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      background-color: rgba(255, 255, 255, 0.95);
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      z-index: 1000;
      transition: all 0.3s ease;
    }

    /* Bungkus isi header agar posisi logo, menu, dan toggle rapi sejajar */
    .header-inner {
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: relative;
      padding: 20px 40px;
      transition: padding 0.3s ease;
      position:relative
    }

    nav {
  position: absolute;
  left: 50%;
  transform: translateX(-50%);
  display: flex;
  gap: 40px; /* atur jarak antar item menu */
  z-index: 5;
    }

    header.shrink .header-inner {
      padding: 8px 40px;
    }

    /* Logo kiri */
  .logo-home {
  display: inline-flex;
  align-items: center;
  justify-content: flex-start;
  gap: 10px; /* jarak antara logo dan tulisan */
  text-decoration: none; /* hilangkan underline di seluruh link logo */
  z-index: 10;
}
.logo-home span {
  font-size: 20px;
  font-weight: 600;
  color: #111;
  letter-spacing: 1px;
  transition: color 0.3s ease;
}

.logo-home img {
  width: 45px;
  height: 45px;
  border-radius: 50%;
  object-fit: cover;
  transition: transform 0.3s ease;
}

.logo-home:hover span {
  color: #e04203; /* efek hover */
}

header.shrink .logo-home img {
  transform: scale(0.85);
}

    /* Navigasi tetap di tengah */
    nav ul {
      list-style: none;
      display: flex;
      gap: 50px;
      justify-content: center;
      align-items: center;
      margin: 0;
}


    nav ul li a {
      text-decoration: none;
      color: #222;
      font-weight: 500;
      font-size: 16px;
      position: relative;
      transition: color 0.3s;
    }

    nav ul li a::after {
      content: "";
      position: absolute;
      width: 0%;
      height: 2px;
      bottom: -5px;
      left: 0;
      background-color: #222;
      transition: width 0.3s;
    }

    nav ul li a:hover::after {
      width: 100%;
    }

    /* HERO */
    .hero {
      width: 100%;
      height: 100vh;
      background-image: url("image/KF888/KF888.PNG"); /* GAMBAR KOST FAJAR */
      background-size: cover;
      background-position: center;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
      text-align: center;
      color: white;
      position: relative;
      margin-top: 60px; /* biar gak ketimpa header di HP */
    }

    .hero::after {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.45);
      z-index: 1;
    }

    .hero h1, .hero p {
      z-index: 2;
    }

    .hero h1 {
      font-size: 48px;
      font-weight: 600;
      margin-bottom: 10px;
      letter-spacing: 2px;
    }

    .hero p {
      font-size: 18px;
      max-width: 600px;
      line-height: 1.6;
    }

    section {
      padding: 120px 5% 100px ;
    }

    .section-title {
      text-align: center;
      margin-bottom: 50px;
      font-size: 32px;
      font-weight: 600;
      color: #111;
    }

      /* ALAMAT */
      #alamat {
    background-color: #f9f9f9;
    padding: 100px 20px;
    text-align: center;
  }

  #alamat h2 {
    font-size: 32px;
    margin-bottom: 40px;
    letter-spacing: 1px;
  }

  .alamat-container {
    display: flex;
    justify-content: center;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 40px;
  }

  .map-wrapper {
    width: 100%;
    display: flex;
    justify-content: center;
  }

  .map-wrapper iframe {
    width: 95%;
    max-width: 1200px;
    height: 550px;
    border: 0;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.25);
  }

  .alamat-info {
    max-width: 400px;
    margin-top: 30px;
    color: #333;
  }

  .alamat-info h3 {
    font-size: 22px;
    margin-bottom: 10px;
  }

  .alamat-info p {
    font-size: 16px;
    line-height: 1.6;
    margin-bottom: 15px;
  }

  @media (max-width: 768px) {
    .alamat-container {
      flex-direction: column;
      align-items: center;
      text-align: center;
    }

    .map-wrapper iframe {
      width: 100%;
      height: 400px;
    }

    .alamat-info {
      text-align: center;
    }
  }

    /* PILIHAN KAMAR */
    .kamar-container {
  display: flex;                 /* pakai flex agar lebih fleksibel */
  flex-wrap: wrap;
  justify-content: center;
  gap: 30px;                     /* sedikit lebih longgar dari versi baru */
  padding: 20px 0;
}

.kamar-card {
  background: #fff;
  border-radius: 12px;
  overflow: hidden;
  width: 300px;
  cursor: pointer;
  box-shadow: 0 6px 15px rgba(0,0,0,0.1);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.kamar-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 12px 20px rgba(0,0,0,0.15);
}

.kamar-card img {
  width: 100%;
  height: 200px;                 /* diambil tengah-tengah antara 180 & 220 */
  object-fit: cover;
}

.kamar-info {
  padding: 18px;
  text-align: center;            /* diambil dari versi lama */
}

.kamar-info h3 {
  margin-bottom: 10px;
  font-size: 18px;               /* kompromi antara 20px & 16px */
  color: #2c3e50;
  font-weight: 600;
}

.kamar-info p {
  font-size: 14px;
  line-height: 1.6;
  color: #666;
  margin-bottom: 15px;
}


.btn-pesan {
  display: inline-block;
  background: #000000ff;
  color: #fff;
  text-decoration: none;
  padding: 9px 20px;
  border-radius: 20px;
  font-size: 14px;
  font-weight: 500;
  transition: background 0.3s, transform 0.2s;
}

.btn-pesan:hover {
  background: #e04203;           /* diambil dari versi baru */
  transform: scale(1.05);
}

/* form group */

    .form-group {
  text-align: left;
  margin-bottom: 12px;
}

.form-group label {
  display: block;
  font-weight: 500;
  margin-bottom: 5px;
}

.form-group input,
.form-group select {
  width: 100%;
  padding: 8px 10px;
  border: 1px solid #ccc;
  border-radius: 8px;
  font-size: 14px;
}


    /* FASILITAS */
    .fasilitas-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 30px;
      text-align: center;
    }

    .fasilitas-item {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      background: #fff;
      border-radius: 15px;
      padding: 30px 20px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.08);
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .fasilitas-item:hover {
      transform: translateY(-6px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    .fasilitas-item img {
      width: 50px;
      height: 50px;
      filter: grayscale(100%) brightness(0);
      margin-bottom: 15px;
    }

    .fasilitas-item p {
      font-size: 15px;
      font-weight: 500;
      color: #222;
      margin-top: 5px;
    }

    /* ANIMATION (fade + slide) */
    .hidden {
      opacity: 0;
      transform: translateY(40px);
      transition: all 1s ease-out;
    }

    .show {
      opacity: 1;
      transform: translateY(0);
    }

    @media (max-width: 768px) {
      nav ul {
        gap: 20px;
      }
      .hero h1 {
        font-size: 32px;
      }
      .hero p {
        font-size: 16px;
        padding: 0 20px;
      }
      .section-title {
        font-size: 26px;
      }
    }


    /* ==== RESPONSIVE HAMBURGER MENU ==== */
.menu-toggle {
  display: none;
  position: absolute;
  right: 20px;
  top: 50%;
  transform: translateY(-50%);
  font-size: 30px;
  font-weight: bold;
  color: #222;
  cursor: pointer;
  user-select: none;
}


/* Untuk layar HP */
@media (max-width: 1200px) {
  nav {
    position: static;
    transform: none;
    width: 100%;
    text-align: center;
  }

  nav ul {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    width: 100%;
    flex-direction: column;
    align-items: center;
    gap: 25px;
    background-color: rgba(255, 255, 255, 0.97);
    padding: 25px 0;
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
    z-index: 999;
    opacity: 0;
    transform: translateY(-10px);
    transition: all 0.3s ease;
  }


  .menu-toggle {
    display: block;
    cursor: pointer;
    font-size: 30px;
    user-select: none;
    transition: color 0.3s ease;
  }

  .menu-toggle:hover {
    color: #000000; /* efek ganti warna lembut */
  }

  nav ul li a {
    font-size: 18px;
  }
}

  nav ul.show-menu {
    display: flex !important;
    opacity: 1 !important;
    transform: translateY(0) !important;
  }

  /* LOGIN ICON DI KANAN */
.login-icon {
  position: static; /* 🔥 Hapus posisi absolute */
  display: flex;
  align-items: center;
  justify-content: center;
  text-decoration: none;
  transition: transform 0.3s ease;
}

.login-icon img {
  width: 26px;
  height: 26px;
  object-fit: contain;
  transition: transform 0.3s ease, filter 0.3s ease;
}

.login-icon:hover img {
  transform: scale(1.15);
  filter: brightness(0.5);
}

/* Untuk posisi lebih pas di mobile */
@media (max-width: 768px) {
  .login-icon {
    right: 60px;
  }
}

/* ==== MINI LOGIN MENU ==== */
.login-wrapper {
  position: absolute;
  top: 50%;
  right: 50px; /* 🔥 geser sedikit ke kiri dari tepi kanan */
  transform: translateY(-50%);
  display: flex;
  align-items: center;
  justify-content: flex-end;
  gap: 6px;
}

/* Icon tetap di tengah header */
.login-icon {
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
}

.login-icon img {
  width: 26px;
  height: 26px;
  transition: transform 0.3s ease, filter 0.3s ease;
}

.login-icon:hover img {
  transform: scale(1.1);
  filter: brightness(0.5);
}

/* Dropdown menu posisinya mengikuti icon */
.login-menu {
  position: absolute;
  top: 40px; /* jarak di bawah icon */
  right: 0;
  background-color: white;
  border-radius: 10px;
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
  display: none;
  flex-direction: column;
  min-width: 150px;
  text-align: left;
  overflow: hidden;
  z-index: 999;
}

.login-menu a {
  padding: 12px 15px;
  text-decoration: none;
  color: #222;
  font-weight: 500;
  font-size: 15px;
  transition: background 0.3s ease, color 0.3s ease;
  text-align: center;         /* ✅ teks rata tengah */
  display: block;             /* pastikan area klik penuh */
}

.login-menu a:hover {
  background-color: #f4f4f4;
  color: #000;
}

  .login-menu {
    top: 35px;
    min-width: 130px;
  }

  /* ==== POPUP DAFTAR ==== */
.popup-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.6);
  display: none;
  justify-content: center;
  align-items: center;
  z-index: 999;
}

.popup-container {
  background: white;
  border-radius: 12px;
  padding: 25px;
  width: 90%;
  max-width: 400px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.3);
  text-align: center;
  position: relative;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-20px); }
  to { opacity: 1; transform: translateY(0); }
}

.popup-container h2 {
  text-align: center;
  margin-bottom: 25px;
  color: #111;
}

.popup-container form {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.popup-container input {
  padding: 12px 15px;
  border: 1px solid #ccc;
  border-radius: 10px;
  font-size: 15px;
}

.popup-container button {
  background-color: #000;
  color: #fff;
  border: none;
  padding: 12px;
  border-radius: 30px;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.3s ease;
}

.popup-container button:hover {
  background-color: #e04203;
}

.popup-close {
  position: absolute;
  top: 10px;
  right: 15px;
  cursor: pointer;
  font-size: 24px;
  color: #333;
}

.popup-close:hover {
  color: #000;
}

.btn-kirim {
  margin-top: 15px;
  padding: 10px 20px;
  background: #007bff;
  border: none;
  color: white;
  border-radius: 8px;
  cursor: pointer;
}

.btn-kirim:hover {
  background: #0056b3;
}


/* ==== POPUP LOGIN ==== */
.popup-login {
  position: fixed;
  inset: 0; /* shorthand untuk top:0; left:0; bottom:0; right:0 */
  display: none;
  align-items: center;
  justify-content: center;
  background-color: rgba(0,0,0,0.45);
  backdrop-filter: blur(3px);
  z-index: 2000;
}

.popup-login .popup-container {
  background: #fff;
  border-radius: 15px;
  width: 90%;
  max-width: 380px;
  padding: 30px 25px;
  box-shadow: 0 8px 30px rgba(0,0,0,0.3);
  animation: fadeInCenter 0.25s ease;
  text-align: center;
  position: relative;
}

@keyframes fadeInCenter {
  from { opacity: 0; transform: scale(0.9); }
  to { opacity: 1; transform: scale(1); }
}

.popup-login .popup-container h2 {
  margin-bottom: 25px;
  color: #111;
}

.popup-login .popup-container input {
  width: 100%;
  padding: 12px 15px;
  border: 1px solid #ccc;
  border-radius: 10px;
  font-size: 15px;
  margin-bottom: 15px;
}

.popup-login .popup-container button {
  background-color: #000;
  color: #fff;
  border: none;
  padding: 12px;
  border-radius: 30px;
  font-weight: 600;
  cursor: pointer;
  width: 100%;
  transition: background 0.3s ease;
}

.popup-login .popup-container button:hover {
  background-color: #e04203;
}

.popup-login .popup-close {
  position: absolute;
  top: 12px;
  right: 15px;
  font-size: 20px;
  color: #444;
  cursor: pointer;
  transition: color 0.3s ease;
}

.popup-login .popup-close:hover {
  color: #000;
}

/* ==== USERNAME ==== */
.user-info {
  display: flex;
  align-items: center;
  flex-direction: row;   /* pastikan horizontal */
  gap: 6px;              /* jarak antara nama dan ikon */
}

.user-name {
  font-weight: 500;
  font-size: 15px;
  color: #222;
  white-space: nowrap;
}

    .password-container {
      position: relative;
      width: 100%;
    }

    .password-container input {
      width: 100%;
      padding-right: 40px; /* kasih ruang buat icon mata */
      box-sizing: border-box;
    }

    .toggle-password {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-75%); /* lebih naik dari sebelumnya */
      width: 22px;
      height: 22px;
      color: #555;
      cursor: pointer;
      transition: color 0.3s ease;
    }

    .toggle-password:hover {
      color: #000;
    }

    .btn-daftar {
      width: 100%;
      margin-top: 15px;
      padding: 10px 0;
      background-color: #000;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      font-weight: 500;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .btn-daftar:hover {
      background-color: #333;
    }

    /* Untuk popup login (biarkan -75% karena sudah pas) */
    #popupLogin .toggle-password {
      transform: translateY(-75%);
    }

    /* Untuk popup daftar — sedikit lebih turun biar pas */
    #popupDaftar .toggle-password {
      transform: translateY(-54%); /* sesuaikan sampai sejajar */
    }

    /* ==== POPUP PESAN KHUSUS PILIHAN KAMAR (VERSI KECIL & KOTAK) ==== */
#popupPesan .popup-container {
  width: 90%;
  max-width: 300px;      /* ❗ Lebih kecil dari sebelumnya */
  max-height: 75vh;      /* Biar gak kepanjangan */
  overflow-y: auto;
  padding: 15px 20px;
  border-radius: 6px;    /* ❗ Lebih kotak */
  background: #fff;
  box-shadow: 0 4px 12px rgba(0,0,0,0.25);
  position: relative;
  animation: fadeIn 0.25s ease-in-out;
}

#popupPesan .popup-container h2 {
  font-size: 18px;
  margin-bottom: 10px;
  text-align: center;
  font-weight: 600;
}

#popupPesan .popup-close {
  position: absolute;
  top: 8px;
  right: 10px;
  cursor: pointer;
  font-size: 20px;
  color: #444;
}

#popupPesan .form-group {
  text-align: left;
  margin-bottom: 8px;
}

#popupPesan .form-group label {
  display: block;
  font-weight: 500;
  margin-bottom: 4px;
  font-size: 13px;
}

#popupPesan .form-group input,
#popupPesan .form-group select {
  width: 100%;
  padding: 6px 8px;
  border: 1px solid #bbb;
  border-radius: 4px;    /* ❗ Biar kotak juga */
  font-size: 13px;
}

#popupPesan .btn-kirim {
  margin-top: 8px;
  padding: 8px;
  width: 100%;
  background: #000000ff;
  border: none;
  color: white;
  font-weight: 500;
  border-radius: 5px;
  cursor: pointer;
  font-size: 14px;
}

#popupPesan .btn-kirim:hover {
  background: #e04203;
}

#popupPesan .popup-subtitle {
  font-size: 13px;
  color: #666;
  text-align: center;
  margin-bottom: 15px;
}

@keyframes fadeIn {
  from { opacity: 0; transform: scale(0.95); }
  to { opacity: 1; transform: scale(1); }
}



/* ======== POPUP DETAIL PILIHAN KAMAR ======== */
.kamar-modal {
  display: none;
  position: fixed;
  z-index: 20;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.5);
  justify-content: center;
  align-items: center;
}

.kamar-modal-content {
  background: #fff;
  padding: 20px;
  border-radius: 12px;
  max-width: 500px;
  width: 90%;
  text-align: center;
  position: relative;
  animation: fadeIn 0.3s ease;
}

.kamar-modal-content img {
  width: 100%;
  border-radius: 10px;
  margin-bottom: 15px;
}

.kamar-modal-content h3 {
  margin-bottom: 10px;
  color: #2c3e50;
}

.kamar-modal-content p {
  font-size: 14px;
  color: #555;
  margin-bottom: 15px;
}

.close-modal {
  position: absolute;
  right: 15px;
  top: 10px;
  font-size: 24px;
  color: #555;
  cursor: pointer;
}

.close-modal:hover {
  color: #e74c3c;
}

.modal-btn {
  background: #000000ff;
}

@keyframes fadeIn {
  from {opacity: 0; transform: scale(0.9);}
  to {opacity: 1; transform: scale(1);}
}

/* tambahan CSS khusus slider */
.modal-image-wrapper {
  position: relative;
  width: 100%;
  overflow: hidden;
}

.modal-image-wrapper img {
  width: 100%;
  border-radius: 10px;
  display: block;
}

.nav-btn {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  background-color: rgba(0,0,0,0.4);
  color: white;
  border: none;
  padding: 8px 12px;
  font-size: 22px;
  cursor: pointer;
  border-radius: 50%;
}

.nav-btn:hover {
  background-color: rgba(0,0,0,0.6);
}

.prev { left: 10px; }
.next { right: 10px; }

/* ==== KHUSUS POPUP DAFTAR (Efek Blur + Animasi) ==== */
#popupDaftar {
  position: fixed;
  inset: 0;
  display: none; /* tetap hidden by default */
  justify-content: center;
  align-items: center;
  background-color: rgba(0, 0, 0, 0.45);
  backdrop-filter: blur(4px);        /* 🔥 efek blur background */
  -webkit-backdrop-filter: blur(4px);
  z-index: 2500;                     /* sedikit di atas elemen lain */
  animation: daftarFadeIn 0.25s ease;
}

#popupDaftar.active {
  display: flex;                     /* aktif saat JS memanggilnya */
}

/* animasi lembut untuk konten dalam popup daftar */
#popupDaftar .popup-container {
  background: #fff;
  border-radius: 15px;
  width: 90%;
  max-width: 400px;
  padding: 30px 25px;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
  animation: slideInUp 0.3s ease;
  transform: translateY(0);
  text-align: center;
  position: relative;
}

/* tombol close */
#popupDaftar .popup-close {
  position: absolute;
  top: 12px;
  right: 15px;
  font-size: 22px;
  color: #444;
  cursor: pointer;
  transition: color 0.3s ease;
}
#popupDaftar .popup-close:hover {
  color: #000;
}

/* Animasi muncul */
@keyframes daftarFadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

@keyframes slideInUp {
  from {
    opacity: 0;
    transform: translateY(20px) scale(0.97);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}


  </style>

<!-- ====== HTML ====== -->
</head>
<!-- ====== NAVIGASI MENU====== -->
<body>
  <header id="header">
  <div class="header-inner">
    <!-- LOGO HOME DI KIRI -->
    <a href="#hero" class="logo-home">
      <img src="image/KF888/KF888ICON.PNG" alt="Home Logo">
      <span>KOST FAJAR888</span>
    </a>

    <!-- NAV MENU DI TENGAH -->
    <nav>
      <ul>
        <li><a href="#kamar">KAMAR</a></li>
        <li><a href="#fasilitas">FASILITAS</a></li>
        <li><a href="#status">STATUS SEWA</a></li>
        <li><a href="#alamat">LOKASI</a></li>
        <li><a href="#kontak">KONTAK</a></li>
      </ul>
    </nav>

    <!-- LOGIN ICON DI KANAN (MENU NYA) -->
<div class="login-wrapper">
  <div class="user-info">
    <?php if (isset($_SESSION['nama'])): 
        $firstName = explode(" ", trim($_SESSION['nama']))[0];
    ?>
      <span class="user-name"><?= htmlspecialchars($firstName); ?></span>
    <?php endif; ?>

    <div class="login-icon" id="loginToggle">
      <img src="https://cdn-icons-png.flaticon.com/512/1077/1077063.png" alt="Login Icon">
    </div>
  </div>

  <div class="login-menu" id="loginMenu">
    <?php if (isset($_SESSION['nama'])): ?>
      <a href="profil.php">PROFIL</a>
      <a href="transaksi_user.php">TRANSAKSI</a>
      <a href="Proses_KF888.php?logout=true">LOG OUT</a>
    <?php else: ?>
      <a href="#login" id="showLogin">LOGIN</a>
      <a href="#register" id="showDaftar">DAFTAR</a>
    <?php endif; ?>
  </div>
</div>

    <!-- ==== POPUP LOGIN ==== -->
<div class="popup-login" id="popupLogin">
  <div class="popup-container">
    <span class="popup-close" id="closeLogin">&times;</span>
    <h2>MASUK</h2>

    <form id="formLogin" action="Proses_KF888.php" method="POST">
      <input type="hidden" name="aksi" value="login">
      <input type="text" name="username" placeholder="Username" required>
      <!-- Password + icon mata -->
      <div class="input-group">
        <div class="password-container">
          <input type="password" id="regPassword" name="password" placeholder="Password" required>
          <svg id="togglePassword" class="toggle-password" xmlns="http://www.w3.org/2000/svg" fill="none"
            viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
          </svg>
        </div>
      </div>
      <button type="submit" class="btn-login">LOGIN</button>
    </form>
  </div>
</div>

    <!-- ==== POPUP DAFTAR ==== -->
<div class="popup-overlay" id="popupDaftar">
  <div class="popup-container">
    <span class="popup-close" id="closePopup">&times;</span>
    <h2>DAFTAR AKUN BARU</h2>

    <form id="formDaftar" action="Proses_KF888.php" method="POST">
      <input type="hidden" name="aksi" value="daftar">
      <input type="text" name="username" placeholder="Username" required>
      <div class="input-group">
        <div class="password-container">
          <input type="password" id="daftarPassword" name="password" placeholder="Password" required>
          <svg id="toggleDaftarPassword" class="toggle-password" xmlns="http://www.w3.org/2000/svg" fill="none"
            viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
          </svg>
        </div>
      </div>

      <input type="text" name="namaLengkap" placeholder="Nama Lengkap" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="tel" name="telepon" placeholder="Nomor Telepon" required>

      <button type="submit" class="btn-daftar">DAFTAR</button>
    </form>
  </div>
</div>
  
    <!-- HAMBURGER MENU DI KANAN -->
    <div class="menu-toggle" id="menuToggle">☰</div>
  </div>
</header>


  <section class="hero hidden">
    <h1>KOST FAJAR888</h1>
    <p>Memberikan lingkungan hunian yang nyaman dengan fasilitas yang mendukung kebutuhan sehari-hari..</p>
  </section>


<!-- ====== PILIHAN KAMAR ====== -->
<section id="kamar" class="section">
  <h2 class="section-title">PILIHAN KAMAR</h2>
  <div class="kamar-container">
    <?php include 'koneksi.php'; ?>

    <!-- Kamar Ekonomi -->
    <?php
    $q = mysqli_query($conn, "SELECT sisa_kamar, harga FROM kamar WHERE nama_kamar='Kamar Ekonomi'");
    $ekonomi = mysqli_fetch_assoc($q);
    $harga_ekonomi = "Rp " . number_format($ekonomi['harga'], 0, ',', '.') . "/Bulan";
    $isDisabled = $ekonomi['sisa_kamar'] == 0 ? 'disabled' : '';
    $btnStyle = $ekonomi['sisa_kamar'] == 0 ? 'background-color: #ccc; cursor: not-allowed; pointer-events: none;' : '';
    ?>
    <div class="kamar-card" 
         data-title="Kamar Ekonomi"
         data-img="image/kamar/KamarEkonomi/KE1.jpg"
         data-desc="Kamar 2x3 m untuk 1 orang, dilengkapi kasur super single, lemari, kipas angin, jendela, dan berbagi 2 toilet luar untuk 4 kamar.">
      <img src="image/kamar/KamarEkonomi/KE1.jpg" alt="Kamar Ekonomi">
      <div class="kamar-info">
        <h3>KAMAR EKONOMI</h3>
        <p><strong>Tersisa: <?= $ekonomi['sisa_kamar']; ?> kamar</strong></p>
        <p><strong><?= $harga_ekonomi; ?></strong></p>
        <a href="#" class="btn-pesan" data-sisa="<?= $ekonomi['sisa_kamar']; ?>">SEWA SEKARANG</a>
      </div>
    </div>

    <!-- Kamar Standar -->
    <?php
    $q = mysqli_query($conn, "SELECT sisa_kamar, harga FROM kamar WHERE nama_kamar='Kamar Standar'");
    $standar = mysqli_fetch_assoc($q);
    $harga_standar = "Rp " . number_format($standar['harga'], 0, ',', '.') . "/Bulan";
    $isDisabled = $standar['sisa_kamar'] == 0 ? 'disabled' : '';
    $btnStyle = $standar['sisa_kamar'] == 0 ? 'background-color: #ccc; cursor: not-allowed; pointer-events: none;' : '';
    ?>
    <div class="kamar-card"
         data-title="Kamar Standar"
         data-img="image/kamar/KamarStandar/KS1.PNG"
         data-desc="Kamar 2x3 m ini untuk 1 orang, dilengkapi kasur super single, lemari, kipas angin, jendela, dan berbagi 2 toilet luar untuk 4 kamar.">
      <img src="image/kamar/kamarStandar/KS1.PNG" alt="Kamar Standar">
      <div class="kamar-info">
        <h3>KAMAR STANDAR</h3>
        <p><strong>Tersisa: <?= $standar['sisa_kamar']; ?> kamar</strong></p>
        <p><strong><?= $harga_standar; ?></strong></p>
        <a href="#" class="btn-pesan" data-sisa="<?= $standar['sisa_kamar']; ?>">SEWA SEKARANG</a>
      </div>
    </div>

    <!-- Kamar Superior -->
    <?php
    $q = mysqli_query($conn, "SELECT sisa_kamar, harga FROM kamar WHERE nama_kamar='Kamar Superior'");
    $superior = mysqli_fetch_assoc($q);
    $harga_superior = "Rp " . number_format($superior['harga'], 0, ',', '.') . "/Bulan";
    $isDisabled = $superior['sisa_kamar'] == 0 ? 'disabled' : '';
    $btnStyle = $superior['sisa_kamar'] == 0 ? 'background-color: #ccc; cursor: not-allowed; pointer-events: none;' : '';
    ?>
    <div class="kamar-card"
         data-title="Kamar Superior"
         data-img="image/kamar/kamarSuperior/KSS1.PNG"
         data-desc="Kamar 4x7 m untuk maksimal 2 orang, dilengkapi AC, springbed king dengan bantal dan bed cover, meja & kursi, lemari baju dengan cermin, lemari nakas, kursi sofa bambu, jendela, serta toilet dalam lengkap dengan kloset duduk, shower, wastafel, dan exhaust fan.">
      <img src="image/kamar/kamarSuperior/KSS1.PNG" alt="Kamar Superior">
      <div class="kamar-info">
        <h3>KAMAR SUPERIOR</h3>
        <p><strong>Tersisa: <?= $superior['sisa_kamar']; ?> kamar</strong></p>
        <p><strong><?= $harga_superior; ?></strong></p>
        <a href="#" class="btn-pesan" data-sisa="<?= $superior['sisa_kamar']; ?>">SEWA SEKARANG</a>
      </div>
    </div>

    <!-- Kamar Deluxe -->
    <?php
    $q = mysqli_query($conn, "SELECT sisa_kamar, harga FROM kamar WHERE nama_kamar='Kamar Deluxe'");
    $deluxe = mysqli_fetch_assoc($q);
    $harga_deluxe = "Rp " . number_format($deluxe['harga'], 0, ',', '.') . "/Bulan";
    $isDisabled = $deluxe['sisa_kamar'] == 0 ? 'disabled' : '';
    $btnStyle = $deluxe['sisa_kamar'] == 0 ? 'background-color: #ccc; cursor: not-allowed; pointer-events: none;' : '';
    ?>
    <div class="kamar-card"
         data-title="Kamar Deluxe"
         data-img="image/kamar/KamarDeluxe/KD1.PNG"
         data-desc="Kamar 6×7 m untuk maksimal 2 orang, dilengkapi AC, double bed yang bisa digabung menjadi super king dengan bantal dan bed cover, meja rias dengan kursi dan cermin, meja kerja dengan kursi, lemari baju, lemari nakas, lemari kotak multifungsi, sofa bambu dengan meja tamu, jendela, serta toilet dalam lengkap dengan kloset duduk, shower, wastafel, dan exhaust fan.">
      <img src="image/kamar/KamarDeluxe/KD1.PNG" alt="Kamar Deluxe">
      <div class="kamar-info">
        <h3>KAMAR DELUXE</h3>
        <p><strong>Tersisa: <?= $deluxe['sisa_kamar']; ?> kamar</strong></p>
        <p><strong><?= $harga_deluxe; ?></strong></p>
        <a href="#" class="btn-pesan" data-sisa="<?= $deluxe['sisa_kamar']; ?>">SEWA SEKARANG</a>
      </div>
    </div>

    <!-- Kamar VIP -->
    <?php
    $q = mysqli_query($conn, "SELECT sisa_kamar, harga FROM kamar WHERE nama_kamar='Kamar VIP'");
    $vip = mysqli_fetch_assoc($q);
    $harga_vip = "Rp " . number_format($vip['harga'], 0, ',', '.') . "/Bulan";
    $isDisabled = $vip['sisa_kamar'] == 0 ? 'disabled' : '';
    $btnStyle = $vip['sisa_kamar'] == 0 ? 'background-color: #ccc; cursor: not-allowed; pointer-events: none;' : '';
    ?>
    <div class="kamar-card"
         data-title="Kamar VIP"
         data-img="image/kamar/KamarVIP/KV1.PNG"
         data-desc="Kamar 5x9 m untuk maksimal 2 orang, dilengkapi AC, springbed king dengan bantal dan bed cover, meja & kursi, lemari baju dengan cermin, lemari nakas, jendela dengan view jalan raya, serta toilet dalam lengkap dengan kloset duduk, shower, wastafel, dan exhaust fan.">
      <img src="image/kamar/KamarVIP/KV1.PNG" alt="Kamar VIP">
      <div class="kamar-info">
        <h3>KAMAR VIP</h3>
        <p><strong>Tersisa: <?= $vip['sisa_kamar']; ?> kamar</strong></p>
        <p><strong><?= $harga_vip; ?></strong></p>
        <a href="#" class="btn-pesan" data-sisa="<?= $vip['sisa_kamar']; ?>">SEWA SEKARANG</a>
      </div>
    </div>

  </div>
</section>

<!-- ====== POPUP DETAIL KAMAR ====== -->
<div id="kamarModal" class="kamar-modal">
  <div class="kamar-modal-content">
    <span class="close-modal" onclick="closeKamarModal()">&times;</span>

    <div class="modal-image-wrapper">
      <img id="modalImg" src="" alt="Kamar Detail">
      <button class="nav-btn prev" onclick="prevImage()">&#10094;</button>
      <button class="nav-btn next" onclick="nextImage()">&#10095;</button>
    </div>

    <h3 id="modalTitle"></h3>
    <p id="modalDesc"></p>
    <a href="#" class="btn-pesan modal-btn">SEWA SEKARANG</a>
  </div>
</div>

  </div>
</section>

<!-- ====== POPUP FORM SEWA KAMAR ====== -->
<div class="popup-overlay" id="popupPesan">
  <div class="popup-container">
    <span class="popup-close" id="closePesan">&times;</span>
    <h2 id="popupTitle">FORM SEWA KAMAR</h2>
    <p class="popup-subtitle">Silakan lengkapi data</p>

    <form id="formPesan" action="Proses_KF888.php" method="POST">
      <input type="hidden" name="aksi" value="pesan_kamar">

      <!-- ⬇️ Tambahan: Username otomatis dari session -->
      <input type="hidden" name="username" value="<?= $_SESSION['username'] ?>">

      <!-- Jenis Kamar -->
      <div class="form-group">
        <label>Jenis Kamar</label>
        <select name="kamar" id="kamarTerpilih" required>
          <option value="">-- Pilih Jenis Kamar --</option>

          <?php
          include 'koneksi.php';
          $q = mysqli_query($conn, "SELECT nama_kamar, sisa_kamar FROM kamar");

          while ($row = mysqli_fetch_assoc($q)) {
            $nama = $row['nama_kamar'];
            $sisa = $row['sisa_kamar'];

            $disabled = ($sisa == 0) ? 'disabled' : '';
            $label = ($sisa == 0) ? "$nama (Penuh)" : "$nama (Tersisa: $sisa)";

            echo "<option value='$nama' $disabled>$label</option>";
          }
          ?>
        </select>
      </div>

      <!-- Nama Lengkap -->
      <div class="form-group">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" required>
      </div>

      <!-- Email -->
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" required>
      </div>

      <!-- Telepon -->
      <div class="form-group">
        <label>No. Telepon</label>
        <input type="tel" name="telepon" required pattern="[0-9+ ]{8,15}">
      </div>

      <!-- Gender -->
      <div class="form-group">
        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin" required>
          <option value="">-- Pilih --</option>
          <option value="Laki-laki">Laki-laki</option>
          <option value="Perempuan">Perempuan</option>
        </select>
      </div>

      <!-- Tanggal Lahir -->
      <div class="form-group">
        <label>Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" required>
      </div>

      <!-- Check-in -->
      <div class="form-group">
        <label>Tanggal Check-in</label>
        <input type="date" name="tanggal_checkin" required>
      </div>

      <!-- Durasi Sewa -->
      <div class="form-group">
        <label>Durasi Sewa</label>
        <select name="durasi" required>
          <option value="">-- Pilih Durasi --</option>
          <option value="1 bulan">1 Bulan</option>
          <option value="3 bulan">3 Bulan</option>
          <option value="6 bulan">6 Bulan</option>
          <option value="12 bulan">12 Bulan</option>
        </select>
      </div>

      <button type="submit" class="btn-kirim">BAYAR</button>
    </form>
  </div>
</div>


<!-- ====== FASILITAS ====== -->
  <section id="fasilitas" class="hidden">
    <h2 class="section-title">FASILITAS</h2>
    <div class="fasilitas-container">
      <div class="fasilitas-item"><img src="https://cdn-icons-png.flaticon.com/512/93/93158.png"><p>Wi-Fi</p></div>
      <div class="fasilitas-item"><img src="image/FasilitasIcon/electric.png"><p>PLN & AIR</p></div>
      <div class="fasilitas-item"><img src="image/FasilitasIcon/parking.png"><p>Parkir</p></div>
      <div class="fasilitas-item"><img src="image/FasilitasIcon/cctv-camera.png"><p>CCTV 24 Jam</p></div>
      <div class="fasilitas-item"><img src="image/FasilitasIcon/help.png"><p>Penjagaan 24 Jam</p></div>
      <div class="fasilitas-item"><img src="image/FasilitasIcon/kitchen-tool.png"><p>Dapur Umum</p></div>
    </div>
  </section>

  <!---------- SECTION STATUS SEWA ----------->
  <section id="status" class="hidden">
  <h2 class="section-title">STATUS SEWA</h2>

  <div style="max-width:700px;margin:auto;background:#fff;padding:30px 25px;
              border-radius:15px;box-shadow:0 8px 25px rgba(0,0,0,0.08);text-align:center;">

    <p style="color:#555;font-size:15px;margin-bottom:25px;">
      Check status sewa kamu dengan memasukkan ID Pesanan.
    </p>

    <form id="statusForm" style="display:flex;flex-direction:column;gap:15px;text-align:left;">
      <input type="text" id="statusID" placeholder="Masukkan ID Pesanan" required
            style="padding:12px 15px;border:1px solid #ccc;border-radius:10px;font-size:15px;">

      <button type="submit"
              style="background-color:#000000;color:#fff;padding:12px;border:none;
              border-radius:30px;font-weight:600;cursor:pointer;transition:0.3s;">
        Check Status
      </button>
    </form>

    <div id="hasilStatus" style="margin-top:30px;text-align:left;display:none;">
      <h3 style="color:#222;margin-bottom:10px;">Detail Pesanan</h3>

      <p><strong>ID Pesanan:</strong> <span id="resID"></span></p>
      <p><strong>Nama:</strong> <span id="resNama"></span></p>
      <p><strong>Tipe Kamar:</strong> <span id="resKamar"></span></p> 
      <p><strong>Durasi Sewa:</strong> <span id="resDurasi"></span></p>
      <hr style="margin:12px 0;border:none;border-top:1px solid #eee;">
      <p><strong>Tanggal Check-in:</strong> <span id="resCheckin"></span></p>
      <p><strong>Tanggal Check-out:</strong> <span id="resCheckout"></span></p>

    </div>
  </div>
</section>

<script>
document.getElementById("statusForm").addEventListener("submit", function(e) {
  e.preventDefault();

  const id = document.getElementById("statusID").value.trim();

  if (id === "") {
    alert("Masukkan ID Pesanan terlebih dahulu!");
    return;
  }

  fetch("Proses_KF888.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ aksi: "cek_status_sewa", id_pesanan: id })
  })
  .then(res => res.json())
  .then(data => {

    if (data.status === "not_found") {
      alert("ID Pesanan tidak ditemukan!");
      return;
    }

    // Tampilkan hasil
    document.getElementById("hasilStatus").style.display = "block";
    document.getElementById("resID").textContent = data.id_pesanan;
    document.getElementById("resNama").textContent = data.nama;
    document.getElementById("resKamar").textContent = data.kamar;   
    document.getElementById("resDurasi").textContent = data.durasi;
    document.getElementById("resCheckin").textContent = data.tanggal_checkin;
    document.getElementById("resCheckout").textContent = data.tanggal_keluar;
  });
});
</script>

  <!-- ====== SECTION ALAMAT ====== -->
<section id="alamat">
  <h2>LOKASI</h2>
  <div class="alamat-container">
    <div class="map-wrapper">
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.02759707512!2d104.01275397496545!3d1.1407237988483576!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d989ecd98ec317%3A0xf1afc0209a8c6c7!2s888%20FAJAR%20HOTEL%20%26%20KOST!5e0!3m2!1sen!2sid!4v1761594826433!5m2!1sen!2sid"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>
    <div class="alamat-info">
      <h3>ALAMAT KAMI</h3>
      <p>Jl. Imam Bonjol, Lubuk Baja Kota, Kec. Lubuk Baja, Kota Batam, Kepulauan Riau 29444 | Terletak di Lantai 3 di atas Kopi Ameng</p>
      <p><strong>Lokasi Strategis</strong><br>Dekat dari Universitas Putera Batam Nagoya, Universitas Ibnu Sina, Grand Batam, Mall Nagoya Hill, Batam City Square (BCS), A2 Food Court, Windsor Food Court </p>
      <p><strong>Jam Operasional</strong><br>Senin – Minggu (24 Jam)</p>
    </div>
  </div>
</section>

    <!-- SECTION KONTAK -->
<section id="kontak" class="hidden">
  <h2 class="section-title">KONTAK KAMI</h2>
  <div style="max-width:800px;margin:auto;text-align:center;">
    <p style="font-size:16px;color:#444;line-height:1.8;margin-bottom:40px;">
      Ingin tahu lebih lanjut tentang Kost Fajar888 atau ingin betanya?  
      Hubungi kami melalui salah satu kontak berikut.
    </p>

<!-- TOMBOL KONTAK -->
<div style="display:flex;flex-wrap:wrap;justify-content:center;gap:20px;">

  <!-- WhatsApp -->
  <a href="https://wa.me/6281267676262" target="_blank"
  style="display:flex;align-items:center;gap:10px;background-color:#2b2b2b;color:#fff;padding:12px 25px;border-radius:30px;text-decoration:none;font-weight:600;transition:0.3s;">
    <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png" alt="WhatsApp" width="24">
    WhatsApp
  </a>

  <!-- Instagram -->
  <a href="https://instagram.com/univputerabatam.official" target="_blank"
  style="display:flex;align-items:center;gap:10px;background-color:#2b2b2b;color:#fff;padding:12px 25px;border-radius:30px;text-decoration:none;font-weight:600;transition:0.3s;">
    <img src="https://cdn-icons-png.flaticon.com/512/2111/2111463.png" alt="Instagram" width="24">
    Instagram
  </a>

</div>

    <!-- ===================== QNA DROPDOWN ===================== -->
    <div style="margin-top:100px; text-align:left;">
      <h3 style="
      text-align:center;
      margin-bottom:20px;
      font-size:28px;
      font-weight:700;
      letter-spacing:1px;
    ">
      PERTANYAAN UMUM | QNA
    </h3>
      <div class="qna-item" style="background:#fff;border-radius:10px;padding:15px 20px;margin-bottom:10px;cursor:pointer;box-shadow:0 2px 6px rgba(0,0,0,0.1);" onclick="toggleQnA(this)">
        <p style="margin:0;font-weight:600;">Bagaimana cara menuju Kost Fajar 888?</p>
        <div class="qna-answer" style="display:none;padding-top:10px;color:#555;">
          Kost Fajar 888 berada di Lantai 3, tepat di atas Kopi Ameng.Untuk menuju ke kost, penghuni atau tamu dapat masuk melalui samping Kopi Ameng, kemudian naik menggunakan eskalator hingga ke lantai 3.
        </div>
      </div>

      <div class="qna-item" style="background:#fff;border-radius:10px;padding:15px 20px;margin-bottom:10px;cursor:pointer;box-shadow:0 2px 6px rgba(0,0,0,0.1);" onclick="toggleQnA(this)">
        <p style="margin:0;font-weight:600;">Apakah Kost Fajar 888 khusus untuk laki-laki atau perempuan?</p>
        <div class="qna-answer" style="display:none;padding-top:10px;color:#555;">
          Kost Fajar 888 adalah kost campuran, dapat dihuni oleh laki-laki maupun perempuan dengan pengaturan kamar yang tetap aman dan terpisah sesuai kebutuhan.
        </div>
      </div>

      <div class="qna-item" style="background:#fff;border-radius:10px;padding:15px 20px;margin-bottom:10px;cursor:pointer;box-shadow:0 2px 6px rgba(0,0,0,0.1);" onclick="toggleQnA(this)">
        <p style="margin:0;font-weight:600;">Apakah disediakan parkir?</p>
        <div class="qna-answer" style="display:none;padding-top:10px;color:#555;">
          Ya, tersedia area parkir untuk penghuni kost tanpa biaya tambahan.
        </div>
      </div>

      <div class="qna-item" style="background:#fff;border-radius:10px;padding:15px 20px;margin-bottom:10px;cursor:pointer;box-shadow:0 2px 6px rgba(0,0,0,0.1);" onclick="toggleQnA(this)">
        <p style="margin:0;font-weight:600;">Apakah biaya listrik dan air sudah termasuk harga sewa?</p>
        <div class="qna-answer" style="display:none;padding-top:10px;color:#555;">
          Ya, biaya listrik dan air sudah termasuk dalam harga sewa.Penghuni tidak perlu membayar biaya tambahan untuk listrik maupun air.
        </div>
      </div>

          <div class="qna-item" style="background:#fff;border-radius:10px;padding:15px 20px;margin-bottom:10px;cursor:pointer;box-shadow:0 2px 6px rgba(0,0,0,0.1);" onclick="toggleQnA(this)">
        <p style="margin:0;font-weight:600;">Apakah WiFi sudah termasuk dalam harga sewa?</p>
        <div class="qna-answer" style="display:none;padding-top:10px;color:#555;">
          Ya, WiFi sudah termasuk dalam harga sewa dan dapat digunakan tanpa biaya tambahan.
        </div>
      </div>

    </div>
    
  </div>
  </section>

  <!-- ====== FOOTER ====== -->
  <footer style="
    background:#000;
    padding:20px 15px;
    text-align:center;
    margin-top:-10px;   /* ↓ jarak dari WhatsApp ke footer */
    color:#fff;
  ">
    <p style="margin:0; font-size:14px;">
      © 2026 Kost Fajar888. All rights reserved.
    </p>
    <p style="margin-top:5px; font-size:13px;">
      Jl. Imam Bonjol, Lubuk Baja Kota, Batam • Kontak: 0812-6767-6262
    </p>
    <p style="margin-top:5px; font-size:13px;">
      Website ini dibuat oleh Mahasiswa Univertsitas Putera Batam • Wilian Ng Lim (220210006)
    </p>
  </footer>
  </footer>



  <!-- SCRIPT SECTION  -->
  <script>
   document.addEventListener('DOMContentLoaded', () => {
  // Fade-in saat scroll
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) entry.target.classList.add('show');
    });
  }, { threshold: 0.2 });

  document.querySelectorAll('.hidden').forEach(el => observer.observe(el));

  // Header shrink saat scroll
  const header = document.getElementById('header');
  window.addEventListener('scroll', () => {
    header.classList.toggle('shrink', window.scrollY > 80);
  });

  // ===== REFERENSI MENU =====
  const menuToggle = document.getElementById('menuToggle');
  const navMenu = document.querySelector('nav ul');
  const loginToggle = document.getElementById('loginToggle');
  const loginMenu = document.getElementById('loginMenu');

  // === HAMBURGER MENU ===
  if (menuToggle && navMenu) {
    menuToggle.addEventListener('click', (e) => {
      e.stopPropagation();
      // Tutup menu login dulu kalau sedang terbuka
      if (loginMenu.style.display === 'flex') {
        loginMenu.style.display = 'none';
      }
      // Toggle hamburger
      navMenu.classList.toggle('show-menu');
    });

    // Tutup menu jika klik di luar
    document.addEventListener('click', (e) => {
      const isClickInside = navMenu.contains(e.target) || menuToggle.contains(e.target);
      if (!isClickInside) navMenu.classList.remove('show-menu');
    });

    // Tutup menu saat klik salah satu link
    navMenu.addEventListener('click', (e) => {
      const link = e.target.closest('a[href^="#"]');
      if (!link) return;
      navMenu.classList.remove('show-menu');

      const targetId = link.getAttribute('href');
      if (targetId && targetId !== '#') {
        e.preventDefault();
        const targetElement = document.querySelector(targetId);
        if (!targetElement) return;

        const headerHeight = header.offsetHeight || 80;
        const elementPosition = targetElement.getBoundingClientRect().top + window.scrollY;
        const offsetPosition = elementPosition - headerHeight;

        window.scrollTo({
          top: offsetPosition,
          behavior: 'smooth'
        });
      }
    });
  }

  // === LOGIN MENU ===
  if (loginToggle && loginMenu) {
    loginToggle.addEventListener('click', (e) => {
      e.stopPropagation();
      // Tutup hamburger menu dulu kalau sedang terbuka
      if (navMenu.classList.contains('show-menu')) {
        navMenu.classList.remove('show-menu');
      }
      // Toggle login menu
      loginMenu.style.display = loginMenu.style.display === 'flex' ? 'none' : 'flex';
    });

    // Tutup menu login jika klik di luar
    document.addEventListener('click', (e) => {
      if (!loginMenu.contains(e.target) && !loginToggle.contains(e.target)) {
        loginMenu.style.display = 'none';
      }
    });
  }

  // ====== STATUS PESANAN (simulasi data) ======
  const statusForm = document.getElementById("statusForm");
  const hasilStatus = document.getElementById("hasilStatus");

  if (statusForm) {
    statusForm.addEventListener("submit", function(e) {
      e.preventDefault();
      const nama = document.getElementById("statusNama").value.trim();
      const telepon = document.getElementById("statusTelepon").value.trim();
      const email = document.getElementById("statusEmail").value.trim();

      const checkin = new Date("2025-10-15");
      const expired = new Date("2025-11-15");
      const hariSisa = Math.max(0, Math.ceil((expired - new Date()) / (1000 * 60 * 60 * 24)));

      document.getElementById("resNama").textContent = nama;
      document.getElementById("resTelepon").textContent = telepon;
      document.getElementById("resEmail").textContent = email;
      document.getElementById("resCheckin").textContent = checkin.toLocaleDateString("id-ID");
      document.getElementById("resExpired").textContent = expired.toLocaleDateString("id-ID");
      document.getElementById("resSisa").textContent = hariSisa;

      if (hasilStatus) hasilStatus.style.display = "block";
    });
  }
});

// === Scroll halus ke atas saat klik logo ===
const logoHome = document.querySelector(".logo-home");

if (logoHome) {
  logoHome.addEventListener("click", (e) => {
    e.preventDefault();
    const target = document.querySelector("#hero");
    if (target) {
      target.scrollIntoView({ behavior: "smooth" });
    } else {
      window.scrollTo({ top: 0, behavior: "smooth" });
    }
  });
}

// === POPUP LOGIN ===
const loginLink = document.querySelector('#loginMenu a[href="#login"]');
const popupLogin = document.getElementById('popupLogin');
const closeLogin = document.getElementById('closeLogin');

if (loginLink && popupLogin) {
  loginLink.addEventListener('click', (e) => {
    e.preventDefault();
    // Tutup dropdown login
    const loginMenu = document.getElementById('loginMenu');
    if (loginMenu) loginMenu.style.display = 'none';

    // Tampilkan popup login
    popupLogin.style.display = 'flex';
  });
}

if (closeLogin) {
  closeLogin.addEventListener('click', () => {
    popupLogin.style.display = 'none';
  });
}

// Tutup popup jika klik di luar kontainer
window.addEventListener('click', (e) => {
  if (e.target === popupLogin) {
    popupLogin.style.display = 'none';
  }
});

// === POPUP DAFTAR ===
const daftarLink = document.querySelector('#loginMenu a[href="#register"]');
const popupDaftar = document.getElementById('popupDaftar');
const closePopup = document.getElementById('closePopup');

if (daftarLink && popupDaftar) {
  daftarLink.addEventListener('click', (e) => {
    e.preventDefault();
    // Tutup dropdown login
    const loginMenu = document.getElementById('loginMenu');
    if (loginMenu) loginMenu.style.display = 'none';

    // Tampilkan popup
    popupDaftar.style.display = 'flex';
  });
}

if (closePopup) {
  closePopup.addEventListener('click', () => {
    popupDaftar.style.display = 'none';
  });
}

// Tutup popup jika klik di luar kotak
window.addEventListener('click', (e) => {
  if (e.target === popupDaftar) {
    popupDaftar.style.display = 'none';
  }
});

// HIDE PASSWORD LOGIN
  const togglePassword = document.getElementById("togglePassword");
  const regPassword = document.getElementById("regPassword");

  let show = false;
  togglePassword.addEventListener("click", () => {
    show = !show;
    regPassword.type = show ? "text" : "password";
    togglePassword.innerHTML = show
      ? `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
           d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a10.05 10.05 0 012.203-3.592m3.06-2.104A9.956 9.956 0 0112 5c4.477 0 8.268 2.943 9.542 7a9.956 9.956 0 01-4.037 4.274M15 12a3 3 0 11-6 0 3 3 0 016 0zM3 3l18 18"/>`
      : `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
           d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
           d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />`;
  });

// HIDE PASSWORD DAFTAR
    const toggleDaftarPassword = document.getElementById("toggleDaftarPassword");
  const daftarPassword = document.getElementById("daftarPassword");

  let showDaftar = false;
  toggleDaftarPassword.addEventListener("click", () => {
    showDaftar = !showDaftar;
    daftarPassword.type = showDaftar ? "text" : "password";
    toggleDaftarPassword.innerHTML = showDaftar
      ? `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
           d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a10.05 10.05 0 012.203-3.592m3.06-2.104A9.956 9.956 0 0112 5c4.477 0 8.268 2.943 9.542 7a9.956 9.956 0 01-4.037 4.274M15 12a3 3 0 11-6 0 3 3 0 016 0zM3 3l18 18"/>`
      : `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
           d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
           d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />`;
  });

// POP UP DETAIL KAMAR
 const modal = document.getElementById("kamarModal");
const modalImg = document.getElementById("modalImg");
const modalTitle = document.getElementById("modalTitle");
const modalDesc = document.getElementById("modalDesc");
const btnPesan = document.querySelector(".modal-btn");

const popupPesan = document.getElementById("popupPesan");
const closePesan = document.getElementById("closePesan");
const kamarSelect = document.getElementById("kamarTerpilih");

let currentImages = [];
let currentIndex = 0;


//GAMBAR UNTUK POP UP MASING MASING KAMAR"
const dataKamar = {
  "Kamar Ekonomi": [
    "image/kamar/Kamar Ekonomi/KE1.jpg"
  ],
  "Kamar Standar": [
    "image/kamar/kamarStandar/KS1.PNG",
    "image/kamar/kamarStandar/KS2.PNG",
    "image/kamar/kamarStandar/KS3.PNG" //TOILET
  ],
  "Kamar Superior": [
    "image/kamar/kamarSuperior/KSS1.PNG",
    "image/kamar/kamarSuperior/KSS2.PNG",
    "image/kamar/kamarSuperior/KSS3.PNG",
    "image/kamar/kamarSuperior/KSS4.PNG",
    "image/kamar/kamarStandar/KS3.PNG"
  ],
  "Kamar Deluxe": [
    "image/kamar/KamarDeluxe/KD1.PNG",
    "image/kamar/KamarDeluxe/KD2.PNG",
    "image/kamar/KamarDeluxe/KD3.PNG",
    "image/kamar/kamarStandar/KS3.PNG"
  ],
  "Kamar VIP": [
    "image/kamar/KamarVIP/KV1.PNG",
    "image/kamar/KamarVIP/KV2.PNG",
    "image/kamar/kamarStandar/KS3.PNG"
  ],
};

// Klik kartu kamar -> buka popup detail
document.querySelectorAll(".kamar-card").forEach(card => {
  card.addEventListener("click", (e) => {
    // Supaya tombol “sewa sekarang” di kartu utama gak ikut
    if (e.target.classList.contains("btn-pesan")) return;

    const title = card.getAttribute("data-title");
    const desc = card.getAttribute("data-desc");

    modalTitle.textContent = title;
    modalDesc.textContent = desc;

    currentImages = dataKamar[title] || [card.getAttribute("data-img")];
    currentIndex = 0;
    modalImg.src = currentImages[currentIndex];

    modal.style.display = "flex";
  });
});

// Tombol panah
function nextImage() {
  if (currentImages.length > 1) {
    currentIndex = (currentIndex + 1) % currentImages.length;
    modalImg.src = currentImages[currentIndex];
  }
}

function prevImage() {
  if (currentImages.length > 1) {
    currentIndex = (currentIndex - 1 + currentImages.length) % currentImages.length;
    modalImg.src = currentImages[currentIndex];
  }
}

function closeKamarModal() {
  modal.style.display = "none";
}

window.onclick = (e) => {
  if (e.target === modal) closeKamarModal();
  if (e.target === popupPesan) popupPesan.style.display = "none";
};

// Klik “Sewa Sekarang” di popup detail -> buka form sewa
btnPesan.addEventListener("click", (e) => {
  e.preventDefault();

  // Ambil nama kamar dari modal detail
  const kamarDipilih = modalTitle.textContent.trim();

  // Tutup popup detail
  closeKamarModal();

  // Isi otomatis select kamar di form
  if (kamarSelect) kamarSelect.value = kamarDipilih;

  // Tampilkan form popup
  popupPesan.style.display = "flex";
});

// Tombol close di form sewa
closePesan.addEventListener("click", () => {
  popupPesan.style.display = "none";
});


// ==== TOMBOL "SEWA SEKARANG" DI HALAMAN UTAMA ====
document.querySelectorAll(".kamar-card .btn-pesan").forEach(btn => {
  btn.addEventListener("click", (e) => {
    e.preventDefault();

    // Ambil nama kamar dari data-title pada parent card
    const card = e.target.closest(".kamar-card");
    const kamarDipilih = card.getAttribute("data-title");

    // Tutup modal detail kalau kebuka
    const modal = document.getElementById("kamarModal");
    modal.style.display = "none";

    // Buka popup form sewa kamar
    const popupPesan = document.getElementById("popupPesan");
    const kamarSelect = document.getElementById("kamarTerpilih");

    if (kamarSelect) kamarSelect.value = kamarDipilih; // isi otomatis jenis kamar
    popupPesan.style.display = "flex";
  });
});

// ==== BELUM PUNYA AKUN? DAFTAR SEKARANG (MENU POP UP LOG IN)====
const daftarNowLink = document.createElement("p");
daftarNowLink.innerHTML = `
  <small style="display:block; text-align:center; margin-top:10px;">
    Belum punya akun?
    <a href="#" id="openDaftarNow" style="color:#e04203; text-decoration:none; font-weight:600;">
      Daftar sekarang
    </a>
  </small>
`;

// Sisipkan ke bawah form login
const formLoginContainer = document.querySelector("#popupLogin .popup-container form");
if (formLoginContainer) {
  formLoginContainer.insertAdjacentElement("afterend", daftarNowLink);
}

// Event klik "Daftar sekarang"
const openDaftarNow = document.getElementById("openDaftarNow");
if (openDaftarNow) {
  openDaftarNow.addEventListener("click", (e) => {
    e.preventDefault();

    // Tutup popup login
    const popupLogin = document.getElementById("popupLogin");
    if (popupLogin) popupLogin.style.display = "none";

    // Buka popup daftar
    const popupDaftar = document.getElementById("popupDaftar");
    if (popupDaftar) popupDaftar.style.display = "flex";
  });
}
// === CEGAH USER SEWA TANPA LOGIN ===
function forceLoginBeforeRent() {
    // Tutup popup detail/sewa dulu
    const popupDetail = document.getElementById("popupDetail");
    if (popupDetail) popupDetail.style.display = "none";

    // Tampilkan popup login
    const popupLogin = document.getElementById("popupLogin");
    if (popupLogin) popupLogin.style.display = "flex";
}


// === MODIFIKASI BUTTON "SEWA SEKARANG" ===
document.querySelectorAll(".btn-pesan").forEach(btn => {
    btn.addEventListener("click", function(e){
        e.preventDefault();

        // Cek via PHP session
        const isLoggedIn = "<?php echo isset($_SESSION['username']) ? '1':'0'; ?>";

        if (isLoggedIn !== "1") {
            alert("Silakan login terlebih dahulu untuk melakukan pemesanan kamar.");
            forceLoginBeforeRent(); // ✅ pakai fungsi ini
            return;
        }

        // Bila sudah login, baru buka popup sewa
        document.getElementById("popupPesan").style.display = "flex";
    });
});

    // === USER HARUS LOGIN TERLEBIH DAHULU SEBELUM SEWA KAMAR ===
    document.querySelectorAll(".btn-pesan").forEach(btn => {
      btn.addEventListener("click", function(e) {
        const isLoggedIn = "<?php echo isset($_SESSION['username']) ? '1' : '0'; ?>";

        if (isLoggedIn !== "1") {
          e.stopImmediatePropagation(); // Matikan event JS lain
          e.preventDefault();

          alert("Silakan login terlebih dahulu untuk melakukan sewa kamar.");

          // Tutup modal detail kamar jika terbuka
          const kamarModal = document.getElementById("kamarModal");
          if (kamarModal) kamarModal.style.display = "none";

          // Tampilkan popup login
          document.getElementById("popupLogin").style.display = "flex";
          return false;
        }
      }, true); // TRUE = event listener priority (jalan duluan)
    });


    // === DISABLE TOMBOL SEWA SEKARANG KALAU KAMAR TERSISA 0 ===
    document.querySelectorAll(".btn-pesan[disabled]").forEach(btn => {
      btn.addEventListener("click", function(e) {
        e.preventDefault();
      });
    });

// === DISABLE TOMBOL SEWA SEKARANG KALAU KAMAR TERSISA 0 (MENU POPUP DETAIL) ===
 // Fungsi untuk membuka modal kamar
  function openKamarModal(title, desc, img, sisaKamar) {
    document.getElementById("modalTitle").innerText = title;
    document.getElementById("modalDesc").innerText = desc;
    document.getElementById("modalImg").src = img;

    const modalBtn = document.querySelector(".modal-btn");

    if (sisaKamar == 0) {
      modalBtn.style.backgroundColor = "#ccc";
      modalBtn.style.cursor = "not-allowed";
      modalBtn.style.pointerEvents = "none";
      modalBtn.innerText = "KAMAR PENUH";
    } else {
      modalBtn.style.backgroundColor = ""; // reset ke normal
      modalBtn.style.cursor = "pointer";
      modalBtn.style.pointerEvents = "auto";
      modalBtn.innerText = "SEWA SEKARANG";
    }

    document.getElementById("kamarModal").style.display = "flex";
  }

  // Pastikan setiap kartu kamar kirim sisa kamar ke modal
  document.querySelectorAll(".kamar-card").forEach(card => {
    card.addEventListener("click", () => {
      const title = card.getAttribute("data-title");
      const desc = card.getAttribute("data-desc");
      const img = card.getAttribute("data-img");
      const sisaKamar = card.querySelector("p strong").innerText.match(/\d+/)[0]; // ambil angka tersisa

      openKamarModal(title, desc, img, sisaKamar);
    });
  });

  // Tutup modal
  function closeKamarModal() {
    document.getElementById("kamarModal").style.display = "none";
  }

  // === FIX: Mencegah tombol "Sewa Sekarang" ikut buka modal detail ===
document.querySelectorAll(".btn-pesan").forEach(btn => {
  btn.addEventListener("click", function(e) {
    // hentikan efek klik ke elemen parent (.kamar-card)
    e.preventDefault();
    e.stopPropagation(); 
    // jalankan fungsi sewa di sini (misalnya buka login / form pemesanan)
    const btnText = this.textContent.trim();
    if (btnText === "KAMAR PENUH") return; // biar tombol penuh gak aktif

    // Contoh: kalau user belum login, munculkan pop login
    if (!isUserLoggedIn) {
      alert("Silakan login terlebih dahulu untuk melakukan pemesanan kamar.");
      openLoginModal(); // ganti sesuai fungsi login kamu
    } else {
      openBookingModal(); // fungsi buka form sewa kamu
    }
  });
});

// === KAMAR TERSISA 0, TOMBOL SEWA SEKARANG> KAMAR PENUH (HALAMAN UTAMA) ===
  const btns = document.querySelectorAll('.btn-pesan');

  btns.forEach(btn => {
    const sisa = parseInt(btn.getAttribute('data-sisa'));
    if (sisa === 0) {
      btn.textContent = "KAMAR PENUH";
      btn.style.backgroundColor = "#ccc";
      btn.style.cursor = "not-allowed";
      btn.style.pointerEvents = "none"; // nonaktifkan klik
    }
  });
  
  // === QNA DROP DOWN===
    function toggleQnA(el) {
    const answer = el.querySelector('.qna-answer');
    answer.style.display = answer.style.display === "block" ? "none" : "block";
    }

  </script>

</body>
</html>
