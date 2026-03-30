<?php
session_start();
include 'koneksi.php';

// Jika logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: KF888ADMIN.php");
    exit;
}

// Jika belum login → tampilkan FORM LOGIN
if (!isset($_SESSION['admin_login'])) {
?>

<!-- HALAMAN LOGIN ADMIN-->
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ADMIN KF888</title>

<!-- FONT POPPINS -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background: #f3f3f3;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
    animation: fadeIn 0.4s ease-in-out;
}

/* ==== LOGIN BOX ==== */
.login-box {
    width: 100%;
    max-width: 380px;
    background: #fff;
    padding: 40px 32px;
    border-radius: 22px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.12);
    text-align: center;
    animation: fadeSlide 0.45s ease;
}

/* Logo */
.login-box img {
    width: 85px;
    height: 85px;
    object-fit: contain;
    margin-bottom: 12px;
}

/* Title */
.login-box h2 {
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 22px;
    color: #111;
    letter-spacing: 0.5px;
}

/* ==== INPUT ==== */
input {
    width: 100%;
    padding: 12px 14px;
    margin: 10px 0 14px;
    border-radius: 10px;
    border: 1.5px solid #d4d4d4;
    font-size: 14px;
    transition: all 0.25s ease;
    background: #fafafa;
}

input:hover {
    border-color: #b5b5b5;
}

input:focus {
    border-color: #000;
    background: #fff;
    outline: none;
}

/* ==== BUTTON ==== */
button {
    width: 100%;
    background: #000;
    color: #fff;
    padding: 13px;
    border-radius: 10px;
    border: none;
    cursor: pointer;
    font-size: 15px;
    font-weight: 600;
    margin-top: 10px;
    transition: 0.25s;
}

button:hover {
    background: #232323;
    transform: translateY(-1px);
}

/* ==== ERROR MESSAGE ==== */
.error {
    color: #d00;
    margin-bottom: 12px;
    font-size: 14px;
}

/* ==== ANIMATION ==== */
@keyframes fadeSlide {
    from {
        opacity: 0;
        transform: translateY(15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}
</style>

</head>
<body>

<div class="login-box">

    <!-- LOGO -->
    <img src="image/KF888/KF888ICON.PNG"
         alt="Logo Kost Fajar888">

    <h2>ADMIN KF888</h2>

    <?php 
      if (isset($_GET['error'])) {
        echo "<div class='error'>Username atau password salah!</div>";
      }
    ?>

    <form method="POST" action="Proses_KF888.php">
        <input type="hidden" name="aksi" value="login_admin">

        <input type="text" name="username" placeholder="Username" required>

        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">LOGIN</button>
    </form>

</div>

</body>
</html>
<?php
exit; // Stop agar halaman admin tidak ikut tampil
}
?>


<!-- HALAMAN BERANDA ADMIN-->
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - Kost Fajar888</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  


  <style>
    :root {
      --sidebar-bg: #0d0d0f;
      --sidebar-hover: #1e1e22;
      --accent: #000000ff;
      --text-dark: #1a1a1d;
      --text-light: #f9f9f9;
      --border: #e5e7eb;
      --card: #ffffff;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      display: flex;
      min-height: 100vh;
      background: #f6f7fb;
      color: var(--text-dark);
    }

    /* Sidebar */
    .sidebar {
      width: 240px;
      background: var(--sidebar-bg);
      padding: 25px;
      display: flex;
      flex-direction: column;
      color: var(--text-light);
    }

    /* Bagian logo + teks */
    .brand {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      margin-bottom: 35px;
    }

    .brand img {
      width: 38px;
      height: 38px;
      object-fit: contain;
    }

    .brand span {
      color: #ffffff; /* warna teks jadi putih */
      font-size: 18px;
      font-weight: 600;
      letter-spacing: 0.5px;
      white-space: nowrap; /* biar gak turun ke baris bawah */
    }

    .sidebar ul {
      list-style: none;
      flex: 1;
    }

    .sidebar li {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px 15px;
      border-radius: 10px;
      cursor: pointer;
      transition: 0.3s;
    }

    .sidebar li svg {
      width: 20px;
      height: 20px;
    }

    .sidebar li:hover,
    .sidebar li.active {
      background: var(--sidebar-hover);
    }

    .sidebar a {
      color: inherit;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .logout {
      margin-top: auto;
    }

    /* Main area */
    .main {
      flex: 1;
      background: #fff;
      padding: 35px;
      overflow-y: auto;
      transition: 0.3s;
    }

    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 25px;
    }

    header h1 {
      font-weight: 600;
      color: var(--text-dark);
      font-size: 22px;
    }

    /* Dashboard Cards */
    .dashboard {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 25px;
    }

    .card {
      background: var(--card);
      border-radius: 14px;
      padding: 25px;
      text-align: center;
      box-shadow: 0 3px 8px rgba(0, 0, 0, 0.08);
      transition: 0.3s;
      border: 1px solid var(--border);
    }

    .card:hover {
      transform: translateY(-4px);
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .card h3 {
      font-size: 15px;
      color: #6b7280;
      margin-bottom: 6px;
    }

    .card p {
      font-size: 24px;
      font-weight: 600;
      color: var(--text-dark);
    }

    section h2 {
      font-size: 22px;
      color: var(--accent);
      margin-bottom: 10px;
    }

    section p {
      color: #555;
    }

    #contentArea {
      transition: opacity 0.2s ease;
    }
  </style>
</head>
<body>
  <!-- SIDEBAR -->
  <div class="sidebar">
    <h2 class="brand">
      <img src="image/KF888/KF888WHITEICON.PNG" alt="Logo Kost">
      <span>KOST FAJAR888</span>
    </h2>

    <ul>
      <li class="active" data-page="dashboard"><i data-lucide="layout-dashboard"></i> Dashboard</li>
      <li data-page="info"><i data-lucide="home"></i> Informasi Kost</li>
       <li data-page="akun"><i data-lucide="user-cog"></i> Akun Penyewa</li>
      <li data-page="penyewa"><i data-lucide="users"></i> Data Penyewa</li>
      <li data-page="transaksi"><i data-lucide="credit-card"></i> Transaksi</li>
    </ul>

<li class="logout">
    <a href="KF888ADMIN.php?logout=1">
        <i data-lucide="log-out"></i> Logout
    </a>
</li>
  </div>

<div class="main">
  <header>
    <h1 id="pageTitle">DASHBOARD</h1>
  </header>

  <section id="contentArea"></section>
</div>


  <script>
    lucide.createIcons();

    document.addEventListener("DOMContentLoaded", () => {
      const menuItems = document.querySelectorAll(".sidebar li[data-page]");
      const pageTitle = document.getElementById("pageTitle");
      const content = document.getElementById("contentArea");

      menuItems.forEach(item => {
        item.addEventListener("click", () => {
          menuItems.forEach(li => li.classList.remove("active"));
          item.classList.add("active");

          const page = item.getAttribute("data-page");
          pageTitle.textContent = item.textContent.trim();

          content.style.opacity = 0;
          setTimeout(() => {
            switch (page) {

  //-----------INFORMASI KAMAR
      case "info":
        pageTitle.textContent = "INFORMASI KAMAR";

        fetch("Proses_KF888.php?action=get_kamar")
          .then(res => res.text())
          .then(html => {
            content.innerHTML = `
              <p>Edit harga dan sisa kamar secara langsung, lalu klik tombol Save di bawah.</p>
              <div style="margin-top:15px; overflow-x:auto;">${html}</div>
            `;

            const saveAllBtn = document.getElementById("saveAll");
            if (saveAllBtn) {
              saveAllBtn.addEventListener("click", () => {
                if (!confirm("Yakin ingin menyimpan semua perubahan?")) return;

                const rows = document.querySelectorAll("tr[data-id]");
                const updates = [];

                rows.forEach(row => {
                  const id = row.dataset.id;
                  const harga = row.querySelector("[data-field='harga']").innerText.trim();
                  const sisa = row.querySelector("[data-field='sisa_kamar']").innerText.trim();
                  updates.push({ id, harga, sisa });
                });

                // Kirim semua data sebagai JSON ke PHP
                fetch("Proses_KF888.php", {
                  method: "POST",
                  headers: { "Content-Type": "application/json" },
                  body: JSON.stringify({ aksi: "update_semua_kamar", data: updates })
                })
                .then(r => r.text())
                .then(resp => {
                  if (resp.trim() === "success") {
                    alert("✅ Semua data kamar berhasil disimpan!");
                  } else {
                    alert("❌ Gagal menyimpan data!");
                  }
                })
                .catch(() => alert("⚠️ Tidak bisa terhubung ke server."));
              });
            }
          });
        break;

    //<-----------AKUN PENYEWA----------------->
case "akun":
  pageTitle.textContent = "AKUN PENYEWA";

  fetch("Proses_KF888.php?action=get_akun")
    .then(res => res.text())
    .then(html => {
      content.innerHTML = `
        <p>Kelola data akun penyewa berikut. Gunakan tombol <b>Edit</b>, <b>Save</b>, <b>Reset Password</b> atau <b>Hapus</b>.</p>
        <button id="btnTambahAkun" style="margin:10px 0; background:#000; color:#fff; border:none; padding:8px 14px; border-radius:6px; cursor:pointer; font-weight:600;">+ Tambah Akun</button>
        <div style="margin-top:15px; overflow-x:auto;">${html}</div>

        <!-- Popup Reset Password -->
        <div id="popupResetPW" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.5); align-items:center; justify-content:center; z-index:1000;">
          <div style="background:#fff; padding:25px; border-radius:12px; width:350px; text-align:center; position:relative; animation:fadeIn 0.3s ease;">
            <h3 style="margin-bottom:15px;">Reset Password</h3>
            <input type="password" id="pwBaru" placeholder="Password Baru" style="width:90%; padding:8px; margin-bottom:10px;"><br>
            <button id="btnResetPWConfirm" style="background:#000; color:#fff; padding:8px 12px; border:none; border-radius:6px; cursor:pointer;">RESET</button>
            <button id="btnResetPWCancel" style="margin-left:6px; background:#aaa; padding:8px 12px; border:none; border-radius:6px; cursor:pointer;">BATAL</button>
          </div>
        </div>

        <!-- Popup Tambah Akun -->
        <div id="popupTambahAkun" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.5); align-items:center; justify-content:center; z-index:1000;">
          <div style="background:#fff; padding:25px; border-radius:12px; width:350px; text-align:center; position:relative; animation:fadeIn 0.3s ease;">
            <h3 style="margin-bottom:15px;">Tambah Akun Baru</h3>
            <input type="text" id="newUsername" placeholder="Username" style="width:90%; margin-bottom:8px; padding:8px;"><br>
            <input type="password" id="newPassword" placeholder="Password" style="width:90%; margin-bottom:8px; padding:8px;"><br>
            <input type="text" id="newNama" placeholder="Nama Lengkap" style="width:90%; margin-bottom:8px; padding:8px;"><br>
            <input type="email" id="newEmail" placeholder="Email" style="width:90%; margin-bottom:8px; padding:8px;"><br>
            <input type="text" id="newTelepon" placeholder="Telepon" style="width:90%; margin-bottom:12px; padding:8px;"><br>
            <button id="simpanAkunBaru" style="background:#000; color:#fff; padding:8px 12px; border:none; border-radius:6px; cursor:pointer;">SIMPAN</button>
            <button id="batalTambah" style="margin-left:6px; background:#aaa; color:#000; padding:8px 12px; border:none; border-radius:6px; cursor:pointer;">BATAL</button>
          </div>
        </div>
      `;

      aktifkanEventAkun();
    });
  break;



function aktifkanEventAkun() {

  // === Edit Akun ===
  document.querySelectorAll(".btn-edit").forEach(btn => {
    btn.addEventListener("click", function() {
      const row = this.closest("tr");
      row.querySelectorAll("[data-field]").forEach(td => td.contentEditable = true);
      row.querySelector(".btn-save").style.display = "inline-block";
      this.style.display = "none";
    });
  });

  // === Save Akun ===
  document.querySelectorAll(".btn-save").forEach(btn => {
    btn.addEventListener("click", function() {
      const row = this.closest("tr");
      const id = row.dataset.id;
      const data = {};
      row.querySelectorAll("[data-field]").forEach(td => {
        data[td.dataset.field] = td.innerText.trim();
      });

      if (!confirm("Yakin ingin menyimpan perubahan akun ini?")) return;

      fetch("Proses_KF888.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ aksi: "update_akun", username: id, data })
      })
      .then(r => r.text())
      .then(resp => {
        alert(resp.trim() === "success" ? "✅ Data berhasil disimpan!" : "❌ Gagal menyimpan!");
      });

      row.querySelectorAll("[data-field]").forEach(td => td.contentEditable = false);
      row.querySelector(".btn-edit").style.display = "inline-block";
      this.style.display = "none";
    });
  });

  // === Hapus Akun ===
  document.querySelectorAll(".btn-delete").forEach(btn => {
    btn.addEventListener("click", function() {
      const row = this.closest("tr");
      const id = row.dataset.id;
      if (!confirm("Yakin ingin menghapus akun ini?")) return;

      fetch("Proses_KF888.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ aksi: "hapus_akun", username: id })
      })
      .then(r => r.text())
      .then(resp => {
        if (resp.trim() === "success") {
          row.remove();
          alert("✅ Akun berhasil dihapus!");
        } else {
          alert("❌ Gagal menghapus akun!");
        }
      });
    });
  });

  // === Popup Reset Password ===
  let userReset = "";

  document.querySelectorAll(".btn-resetpw").forEach(btn => {
    btn.addEventListener("click", function() {
      const row = this.closest("tr");
      userReset = row.dataset.id;
      document.getElementById("popupResetPW").style.display = "flex";
    });
  });

  document.getElementById("btnResetPWCancel").onclick = () => {
    document.getElementById("popupResetPW").style.display = "none";
  };

  document.getElementById("btnResetPWConfirm").onclick = () => {
    const pw = document.getElementById("pwBaru").value.trim();
    if (!pw) return alert("⚠️ Password baru tidak boleh kosong!");

    fetch("Proses_KF888.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ aksi: "reset_password", username: userReset, password: pw })
    })
    .then(r => r.text())
    .then(resp => {
      if (resp.trim() === "success") {
        alert("✅ Password berhasil direset!");
      } else {
        alert("❌ Gagal mereset password!");
      }
      document.getElementById("popupResetPW").style.display = "none";
    });
  };


  // === Tambah Akun ===
  document.getElementById("btnTambahAkun").onclick = () => {
    document.getElementById("popupTambahAkun").style.display = "flex";
  };

  document.getElementById("batalTambah").onclick = () => {
    document.getElementById("popupTambahAkun").style.display = "none";
  };

  document.getElementById("simpanAkunBaru").onclick = () => {
    const u = newUsername.value.trim();
    const p = newPassword.value.trim();
    const n = newNama.value.trim();
    const e = newEmail.value.trim();
    const t = newTelepon.value.trim();

    if (!u || !p || !n || !e || !t) return alert("⚠️ Lengkapi semua kolom!");

    fetch("Proses_KF888.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ aksi: "tambah_akun", username: u, password: p, nama: n, email: e, telepon: t })
    })
    .then(r => r.text())
    .then(resp => {
      if (resp.trim() === "success") {
        alert("✅ Akun ditambahkan!");
        location.reload();
      } else {
        alert("❌ Gagal menambah akun!");
      }
    });
  };
}

//<-----------MENU DATA PENYEWA----------------->
case "penyewa":
  pageTitle.textContent = "DATA PENYEWA";

  fetch("Proses_KF888.php?action=get_penyewa")
    .then(res => res.text())
    .then(html => {
      content.innerHTML = `
        <p>Kelola data penyewa: tambah, edit, dan hapus melalui tabel berikut.</p>

        <button id="btnTambahPenyewa" 
          style="
            margin:10px 0;
            background:#111;
            color:#fff;
            border:none;
            padding:10px 16px;
            border-radius:8px;
            cursor:pointer;
            font-weight:600;
          ">
          + Tambah Penyewa
        </button>

        <div style="margin-top:15px; overflow-x:auto;">${html}</div>

        <!-- POPUP FORM TAMBAH PENYEWA -->
        <div id="popupTambahPenyewa" 
          style="
            display:none; position:fixed; inset:0;
            background:rgba(0,0,0,0.55);
            align-items:center; justify-content:center;
            z-index:1000;
          ">
          
          <div style="
            background:#fff; padding:25px; border-radius:14px;
            width:520px; 
            animation:fadeIn .25s ease;
          ">

            <h2 style="margin-bottom:18px; text-align:center;">
              Tambah Data Penyewa
            </h2>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">

              <input type="text" id="p_idpesanan" placeholder="ID Pesanan" class="inpf">
              <input type="text" id="p_nama" placeholder="Nama Lengkap" class="inpf">
              <input type="email" id="p_email" placeholder="Email" class="inpf">
              <input type="text" id="p_telepon" placeholder="Telepon" class="inpf">

              <select id="p_jk" class="inpf">
                <option value="">Jenis Kelamin</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
              </select>

              <input type="date" id="p_tgllahir" class="inpf">

              <select id="p_kamar" class="inpf">
                <option value="">Pilih Jenis Kamar</option>
                <option value="Kamar Ekonomi">Kamar Ekonomi</option>
                <option value="Kamar Standar">Kamar Standar</option>
                <option value="Kamar Superior">Kamar Superior</option>
                <option value="Kamar Deluxe">Kamar Deluxe</option>
                <option value="Kamar VIP">Kamar VIP</option>
              </select>

              <select id="p_durasi" class="inpf">
                <option value="">Durasi Sewa</option>
                <option value="1" data-text="1 Bulan">1 Bulan</option>
                <option value="3" data-text="3 Bulan">3 Bulan</option>
                <option value="6" data-text="6 Bulan">6 Bulan</option>
                <option value="12" data-text="12 Bulan">12 Bulan</option>
              </select>

              <div style="grid-column:span 2;">
                <label style="font-size:13px; font-weight:600;">Tanggal Check-In</label>
                <input type="date" id="p_checkin" class="inpf" style="width:100%;">
              </div>

              <div style="grid-column:span 2;">
                <label style="font-size:13px; font-weight:600;">Tanggal Check-Out</label>
                <input type="text" id="p_checkout" class="inpf" style="width:100%;" readonly>
              </div>

            </div>

            <div style="margin-top:18px; text-align:right;">
              <button id="simpanPenyewaBaru" 
                style="
                  background:#111; color:#fff;
                  padding:9px 16px; border:none;
                  border-radius:8px; cursor:pointer; font-weight:600;
                ">
                SIMPAN
              </button>

              <button id="batalTambahPenyewa"
                style="
                  background:#ccc; color:#000;
                  padding:9px 16px; border:none;
                  border-radius:8px; cursor:pointer; margin-left:6px;
                ">
                BATAL
              </button>
            </div>

          </div>
        </div>

        <style>
          .inpf {
            width:100%;
            padding:8px 10px;
            border:1px solid #bbb;
            border-radius:8px;
            font-size:14px;
          }
          .inpf:focus {
            border-color:#111;
            outline:none;
          }
        </style>
      `;

      aktifkanEventPenyewa();
    });
  break;



function aktifkanEventPenyewa() {

  /* ===========================
       AUTO HITUNG CHECK-OUT
     =========================== */
  const durasi = document.getElementById("p_durasi");
  const checkin = document.getElementById("p_checkin");
  const checkout = document.getElementById("p_checkout");

  function hitungCheckout() {
    if (!checkin.value || !durasi.value) {
      checkout.value = "";
      return;
    }

    const tgl = new Date(checkin.value);
    tgl.setMonth(tgl.getMonth() + parseInt(durasi.value));

    const d = String(tgl.getDate()).padStart(2, "0");
    const m = String(tgl.getMonth() + 1).padStart(2, "0");
    const y = tgl.getFullYear();

    checkout.value = `${d}/${m}/${y}`;
    checkout.dataset.raw = tgl.toISOString().split("T")[0];
  }

  checkin.addEventListener("change", hitungCheckout);
  durasi.addEventListener("change", hitungCheckout);


  /* ========================
        FUNGSI LAIN
     ======================== */

  document.querySelectorAll(".btn-edit-p").forEach(btn => {
    btn.addEventListener("click", function() {
      const row = this.closest("tr");

      document.querySelectorAll("tr").forEach(r => {
        r.querySelectorAll("[data-field]").forEach(td => {
          td.contentEditable = false;
          if (td.querySelector("input")) td.innerText = td.querySelector("input").value;
        });

        const saveBtn = r.querySelector(".btn-save-p");
        if (saveBtn) saveBtn.style.display = "none";

        const editBtn = r.querySelector(".btn-edit-p");
        if (editBtn) editBtn.style.display = "inline-block";
      });

      row.querySelectorAll("[data-field]").forEach(td => {
        const field = td.dataset.field;
        const value = td.innerText.trim();

        if (field.includes("tanggal")) {
          td.innerHTML = `<input type="date" value="${value}" style="padding:4px; width:140px;">`;
        } else {
          td.contentEditable = true;
        }
      });

      row.querySelector(".btn-save-p").style.display = "inline-block";
      this.style.display = "none";
    });
  });


  document.querySelectorAll(".btn-save-p").forEach(btn => {
    btn.addEventListener("click", function() {
      const row = this.closest("tr");
      const id = row.dataset.id;

      const data = {};

      row.querySelectorAll("[data-field]").forEach(td => {
        const field = td.dataset.field;

        if (field.includes("tanggal") && td.querySelector("input")) {
          data[field] = td.querySelector("input").value.trim();
          td.innerText = data[field];
        } else {
          data[field] = td.innerText.trim();
        }

        td.contentEditable = false;
      });

      if (!confirm("Simpan perubahan data penyewa?")) return;

      fetch("Proses_KF888.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ aksi: "update_penyewa", id: id, data: data })
      })
      .then(r => r.text())
      .then(resp => {
        if (resp.trim() === "success") {
          alert("Data penyewa berhasil disimpan!");
        } else {
          alert("Gagal menyimpan data!");
        }
      });

      row.querySelector(".btn-edit-p").style.display = "inline-block";
      this.style.display = "none";
    });
  });


  document.querySelectorAll(".btn-delete-p").forEach(btn => {
    btn.addEventListener("click", function() {
      const row = this.closest("tr");
      const id = row.dataset.id;

      if (!confirm("Hapus penyewa ini?")) return;

      fetch("Proses_KF888.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ aksi: "hapus_penyewa", id: id })
      })
      .then(r => r.text())
      .then(resp => {
        if (resp.trim() === "success") {
          row.remove();
          alert("Berhasil dihapus!");
        } else {
          alert("Gagal menghapus!");
        }
      });
    });
  });


  document.getElementById("btnTambahPenyewa").onclick = () =>
    document.getElementById("popupTambahPenyewa").style.display = "flex";

  document.getElementById("batalTambahPenyewa").onclick = () =>
    document.getElementById("popupTambahPenyewa").style.display = "none";


  // ============================
  //       SIMPAN PENYEWA BARU
  // ============================
  document.getElementById("simpanPenyewaBaru").onclick = () => {

    const selectDur = document.getElementById("p_durasi");
    const durasiText = selectDur.options[selectDur.selectedIndex].dataset.text || "";

    const data = {
      id_pesanan: p_idpesanan.value.trim(),
      nama: p_nama.value.trim(),
      email: p_email.value.trim(),
      telepon: p_telepon.value.trim(),
      jenis_kelamin: p_jk.value,
      tanggal_lahir: p_tgllahir.value,
      kamar: p_kamar.value,
      durasi: durasiText,
      tanggal_checkin: p_checkin.value,
      tanggal_keluar: p_checkout.dataset.raw || ""
    };

    // ================================
    // VALIDASI WAJIB LENGKAP
    // ================================
    if (
      !data.id_pesanan ||
      !data.nama ||
      !data.email ||
      !data.telepon ||
      !data.jenis_kelamin ||
      !data.tanggal_lahir ||
      !data.kamar ||
      !data.durasi ||
      !data.tanggal_checkin ||
      !data.tanggal_keluar
    ) {
      alert("Mohon lengkapi semua data sebelum menyimpan!");
      return;
    }

    fetch("Proses_KF888.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ aksi: "tambah_penyewa", data: data })
    })
    .then(r => r.text())
    .then(resp => {
      if (resp.trim() === "success") {
        alert("Penyewa berhasil ditambahkan!");
        location.reload();
      } else {
        alert("Gagal menambahkan penyewa!");
      }
    });
  };
}


//<-----------MENU TRANSAKSI----------------->
case "transaksi":
  pageTitle.textContent = "DATA TRANSAKSI";

  fetch("Proses_KF888.php?action=get_transaksi")
    .then(res => res.text())
    .then(html => {
      content.innerHTML = `
        <p>Kelola transaksi pembayaran kost Fajar 888.</p>

        <button id="btnTambahTransaksi" 
          style="margin:10px 5px 10px 0; background:#111; color:#fff;
          border:none; padding:10px 16px; border-radius:8px;
          cursor:pointer; font-weight:600;">
          + Tambah Transaksi
        </button>

        <button id="btnExportTransaksi"
          style="margin:10px 0; background:#0066ff; color:#fff;
          border:none; padding:10px 16px; border-radius:8px;
          cursor:pointer; font-weight:600;">
          ⬇ Export Transaksi
        </button>

        <div style="margin-top:15px; overflow-x:auto;">${html}</div>

        <!-- POPUP TAMBAH TRANSAKSI -->
        <div id="popupTambahTransaksi" 
          style="display:none; position:fixed; inset:0;
          background:rgba(0,0,0,0.55); align-items:center; 
          justify-content:center; z-index:1000;">

          <div style="background:#fff; padding:25px; border-radius:14px;
            width:520px; animation:fadeIn .25s ease;">

            <h2 style="margin-bottom:18px; text-align:center;">
              Tambah Transaksi
            </h2>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">

              <input id="t_idpesanan" class="inpf" type="text" placeholder="ID Pesanan">
              <input id="t_nama" class="inpf" type="text" placeholder="Nama">
              <input id="t_email" class="inpf" type="email" placeholder="Email">
              <input id="t_telepon" class="inpf" type="text" placeholder="Telepon">

              <select id="t_jk" class="inpf">
                <option value="">Jenis Kelamin</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
              </select>

              <input id="t_tgllahir" class="inpf" type="date">

              <!-- DROPDOWN KAMAR (DINAMIS) -->
              <select id="t_kamar" class="inpf">
                <option value="">Memuat kamar...</option>
              </select>

              <!-- HARGA OTOMATIS -->
              <input id="t_harga" class="inpf" type="text" placeholder="Harga" readonly>

              <select id="t_durasi" class="inpf">
                <option value="">Durasi Sewa</option>
                <option value="1 bulan">1 Bulan</option>
                <option value="3 bulan">3 Bulan</option>
                <option value="6 bulan ">6 Bulan</option>
                <option value="12 bulan">12 Bulan</option>
              </select>

              <input id="t_total" class="inpf" type="text" placeholder="Total Pembayaran" readonly>

              <select id="t_status" class="inpf">
                <option value="">Status Pembayaran</option>
                <option value="Sudah Bayar">Sudah Bayar</option>
                <option value="Belum Bayar">Belum Bayar</option>
              </select>

            </div>

            <div style="margin-top:18px; text-align:right;">
              <button id="simpanTransaksi" 
                style="background:#111; color:#fff; padding:9px 16px;
                border:none; border-radius:8px; cursor:pointer; font-weight:600;">
                SIMPAN
              </button>

              <button id="batalTambahTransaksi"
                style="background:#ccc; padding:9px 16px; border:none;
                border-radius:8px; cursor:pointer; margin-left:8px;">
                BATAL
              </button>
            </div>

          </div>
        </div>

        <style>
          .inpf {
            width:100%; padding:8px 10px;
            border:1px solid #bbb; border-radius:8px;
          }
          .inpf:focus { border-color:#111; outline:none; }
        </style>
      `;

      aktifkanEventTransaksi();
    });
  break;


// ==========================================
// ============= EVENT TRANSAKSI ============
// ==========================================
function aktifkanEventTransaksi() {

  const toRupiah = (angka) =>
    "Rp " + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");

  const toNumber = (rupiah) =>
    parseInt(rupiah.replace(/[^0-9]/g, "")) || 0;

  // =============================
  // LOAD DATA KAMAR DINAMIS
  // =============================
  fetch("Proses_KF888.php?action=get_kamar_dropdown")
    .then(r => r.json())
    .then(kamarList => {
      t_kamar.innerHTML = `<option value="">Pilih Kamar</option>`;

      kamarList.forEach(k => {
        t_kamar.innerHTML += `
          <option value="${k.id_kamar}" data-nama="${k.nama_kamar}" data-harga="${k.harga}">
            ${k.nama_kamar}
          </option>
        `;
      });
    });

  // SET HARGA OTOMATIS
  t_kamar.onchange = () => {
    const opt = t_kamar.options[t_kamar.selectedIndex];
    const harga = opt.dataset.harga ? parseInt(opt.dataset.harga) : 0;

    t_harga.value = toRupiah(harga);

    hitungTotal();
  };

  // HITUNG TOTAL
  t_durasi.onchange = () => hitungTotal();

  function hitungTotal() {
    const harga = toNumber(t_harga.value);
    const durasi = parseInt(t_durasi.value) || 0;

    const total = harga * durasi;

    t_total.value = total ? toRupiah(total) : "";
  }

  // OPEN / CLOSE POPUP
  document.getElementById("btnTambahTransaksi").onclick = () =>
    document.getElementById("popupTambahTransaksi").style.display = "flex";

  document.getElementById("batalTambahTransaksi").onclick = () =>
    document.getElementById("popupTambahTransaksi").style.display = "none";

  // SIMPAN TRANSAKSI
  document.getElementById("simpanTransaksi").onclick = () => {

    // ===========================
    // VALIDASI LENGKAP
    // ===========================
    if (
      t_idpesanan.value.trim() === "" ||
      t_nama.value.trim() === "" ||
      t_email.value.trim() === "" ||
      t_telepon.value.trim() === "" ||
      t_jk.value === "" ||
      t_tgllahir.value === "" ||
      t_kamar.value === "" ||
      t_harga.value.trim() === "" ||
      t_durasi.value === "" ||
      t_total.value.trim() === "" ||
      t_status.value === ""
    ) {
      alert("Mohon lengkapi semua data!");
      return;
    }

    const data = {
      id_pesanan: t_idpesanan.value,
      nama: t_nama.value,
      email: t_email.value,
      telepon: t_telepon.value,
      jenis_kelamin: t_jk.value,
      tanggal_lahir: t_tgllahir.value,

      kamar: t_kamar.options[t_kamar.selectedIndex].dataset.nama || "",
      harga: toNumber(t_harga.value),
      durasi: t_durasi.value,
      total_pembayaran: toNumber(t_total.value),

      status_pembayaran: t_status.value
    };

    fetch("Proses_KF888.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ aksi: "tambah_transaksi", data })
    })
    .then(r => r.text())
    .then(res => {
      if (res === "success") {
        alert("Transaksi Berhasil Ditambahkan!");
        location.reload();
      } else {
        alert("Gagal Menambahkan!");
      }
    });
  };

  // HAPUS
  document.querySelectorAll(".btn-delete-t").forEach(btn => {
    btn.addEventListener("click", function() {
      const id = this.dataset.id;

      if (!confirm("Hapus transaksi ini?")) return;

      fetch("Proses_KF888.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ aksi: "hapus_transaksi", id })
      })
      .then(r => r.text())
      .then(res => {
        if (res === "success") {
          alert("Berhasil dihapus!");
          location.reload();
        } else alert("Gagal menghapus!");
      });
    });
  });

  // EXPORT
  document.getElementById("btnExportTransaksi").onclick = () => {
    window.location.href = "Proses_KF888.php?action=export_transaksi";
  };
}

      //<-----------MENU DAHBOARD----------------->
default:
  pageTitle.textContent = "Dashboard";

  fetch("Proses_KF888.php?action=dashboard_data")
    .then(r => r.json())
    .then(db => {

      content.innerHTML = `
        <style>
          .chart-row {
            display: flex;
            gap: 30px;
            margin-top: 30px;
            justify-content: center;
            flex-wrap: wrap;
          }

          .chart-box {
            background: #fff;
            padding: 20px;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.12);
            width: 520px;
            height: 420px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
          }

          /* Canvas line chart normal */
          #grafikPendapatan {
            width: 100% !important;
            height: 320px !important;
          }

          /* PIE CHART FIX – tidak akan keluar container */
          #pieGender {
            width: 260px !important;
            height: 260px !important;
            max-width: 260px !important;
            max-height: 260px !important;
            margin-top: 10px;
          }

          .chart-title {
            text-align: center;
            font-size: 18px;
            margin-bottom: 12px;
            font-weight: 600;
          }
        </style>

        <div class="dashboard">
          <div class="card"><h3>Kamar Tersedia</h3><p>${db.kamar_tersedia}</p></div>
          <div class="card"><h3>Jumlah Akun Penyewa</h3><p>${db.akun_penyewa}</p></div>
          <div class="card"><h3>Total Penyewa</h3><p>${db.jumlah_penyewa}</p></div>
        </div>

        <div class="chart-row">

          <div class="chart-box">
            <h3 class="chart-title">Pendapatan Per Bulan</h3>
            <canvas id="grafikPendapatan"></canvas>
          </div>

          <div class="chart-box">
            <h3 class="chart-title">Penyewa Berdasarkan Gender</h3>
            <canvas id="pieGender"></canvas>
          </div>

        </div>
      `;

      setTimeout(() => {

        // =============================
        // LINE CHART - PENDAPATAN
        // =============================
        const bulan = db.pendapatan_bulanan.map(v => v.bulan);
        const total = db.pendapatan_bulanan.map(v => parseInt(v.total));

     new Chart(document.getElementById("grafikPendapatan"), {
  type: "line",
  data: {
    labels: bulan,
    datasets: [{
      label: "Pendapatan",
      data: total,
      borderWidth: 2,

      // ✅ TAMBAHAN SUPAYA HOVER MUDAH
      pointRadius: 6,
      pointHoverRadius: 10,
      pointHitRadius: 15,
      tension: 0.3
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,

    // ✅ INTERACTION FIX
    interaction: {
      mode: "nearest",
      intersect: false
    },

    plugins: {
      tooltip: {
        enabled: true
      }
    }
  }
});

        // =============================
        // PIE CHART - GENDER (SUDAH FIX)
        // =============================
        const genderLabel = db.gender.map(v => v.jenis_kelamin);
        const genderTotal = db.gender.map(v => parseInt(v.total));

        new Chart(document.getElementById("pieGender"), {
          type: "pie",
          data: {
            labels: genderLabel,
            datasets: [{
              data: genderTotal
            }]
          },
          options: {
            responsive: false,   // INI FIX UTAMA
            maintainAspectRatio: false
          }
        });

      }, 200);

    });

  break;
        //<-----------DO NOT DISTURB----------------->

            }
            lucide.createIcons();
            content.style.opacity = 1;
          }, 200);
        });
      });

        // ✅ AUTO LOAD DASHBOARD (WAJIB DI SINI)
        document.querySelector('li[data-page="dashboard"]').click();
    });

    
    
  </script>

  
</body>
</html>
