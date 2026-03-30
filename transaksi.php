<?php
session_start();
include "koneksi.php";

// AMBIL ID PESANAN
if (!isset($_GET['id'])) {
    die("ID Pesanan tidak ditemukan.");
}

$id = $_GET['id'];

/* ==============================
   TIMER SISTEM (ANTI RESET)
================================= */

// SET TIMER 1 MENIT (60 DETIK)
if (!isset($_SESSION['timer_'.$id])) {
    $_SESSION['timer_'.$id] = time();
}

$mulai = $_SESSION['timer_'.$id];
$sekarang = time();
$sisa = 600 - ($sekarang - $mulai); //ATUR WAKTU TIMER SINI (600 = 10 menit)

if ($sisa < 0) $sisa = 0;

// JIKA TIMER HABIS → UPDATE STATUS
if (isset($_GET['expired'])) {

    mysqli_query($conn, "UPDATE pesanan SET status_pembayaran='expired' WHERE id_pesanan='$id'");
    unset($_SESSION['timer_'.$id]);

    header("Location: transaksi_user.php?expired=1");
    exit;
}

// AMBIL DATA
$q = mysqli_query($conn, "SELECT * FROM pesanan WHERE id_pesanan='$id' LIMIT 1");
$data = mysqli_fetch_assoc($q);

if (!$data) {
    die("Data pesanan tidak ditemukan.");
}

// HITUNG TOTAL
$angkaDurasi = (int) filter_var($data['durasi'], FILTER_SANITIZE_NUMBER_INT);
$total = $data['harga'] * $angkaDurasi;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Transaksi - <?= $id ?></title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
body {
    margin: 0; padding: 0;
    font-family: 'Poppins', sans-serif;
    background: #f5f5f5;
    color: #111;
}
.container {
    max-width: 650px;
    margin: 35px auto;
    padding: 22px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 0 15px rgba(0,0,0,0.06);
}
.logo-box { text-align: center; margin-bottom: 15px; }
.logo-box img { width: 100px; }

h2 { text-align: center; font-size: 22px; font-weight: 700; margin-bottom: 5px; }
.sub { text-align: center; font-size: 13px; opacity: 0.7; margin-bottom: 20px; }

.detail-box {
    background: #fafafa;
    padding: 15px;
    border-radius: 10px;
    border: 1px solid #ddd;
    margin-bottom: 18px;
}
.detail-row {
    display: flex;
    justify-content: space-between;
    padding: 6px 0;
    font-size: 14px;
    border-bottom: 1px solid #eee;
}
.detail-row:last-child { border-bottom: none; }

.total-box {
    margin-top: 15px;
    padding: 12px;
    border-radius: 10px;
    background: #111;
    color: white;
    font-weight: 700;
    text-align: center;
    font-size: 18px;
}

/* STATUS - KECIL DAN SIMPLE */
.status-box {
    margin-top: 10px;
    font-size: 13px;
    text-align: center;
    font-weight: 500;
    color: #777;
}

/* TOMBOL BAYAR - lebih kecil */
.btn-bayar {
    margin: 15px auto 0 auto;
    width: 180px;          /* Lebar tombol diperkecil */
    display: block;        /* Biar bisa center */
    padding: 10px;
    border: none;
    border-radius: 8px;
    background: black;
    color: white;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}
.btn-bayar:hover { opacity: 0.85; }

/* Tombol expired */
.btn-expired {
    margin: 15px auto 0 auto;
    width: 180px;
    padding: 10px;
    border-radius: 8px;
    background: #999;
    color: #fff;
    border: none;
    font-size: 14px;
    display: block;
}

/* Tombol batal lebih kecil */
.btn-batal {
    margin: 8px auto 0 auto;
    width: 180px;          /* sama seperti tombol bayar */
    padding: 10px;
    border-radius: 8px;
    border: 2px solid red;
    background: white;
    color: red;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    display: block;        /* center */
}
.btn-batal:hover { background: red; color: white; }

/* ====== RESPONSIVE MOBILE ====== */
@media (max-width: 480px) {

    .container {
        width: 92%;
        padding: 18px;
        margin: 20px auto;
        border-radius: 10px;
    }

    h2 {
        font-size: 18px;
        margin-bottom: 3px;
    }

    .sub {
        font-size: 12px;
        margin-bottom: 15px;
    }

    .detail-box {
        padding: 12px;
    }

    .detail-row {
        font-size: 12px;
        padding: 5px 0;
    }

    .total-box {
        font-size: 16px;
        padding: 10px;
    }

    #timer {
        font-size: 12px !important;
    }

    /* tombol lebih kecil & tengah */
    .btn-bayar,
    .btn-expired,
    .btn-batal {
        width: 150px;
        font-size: 13px;
        padding: 9px;
        border-radius: 8px;
    }

    /* logo mengecil */
    .logo-box img {
        width: 80px;
    }
}

.btn-kembali {
    display: inline-block;
    margin-bottom: 15px;
    font-size: 14px;
    text-decoration: none;
    color: #111;
    font-weight: 600;
}
.btn-kembali:hover {
    opacity: 0.7;
}

</style>

<script>
function batalPesanan() {
    if (confirm("Apakah Anda yakin ingin membatalkan pesanan ini?")) {
        document.getElementById("formBatal").submit();
    }
}
</script>

</head>
<body>

<div class="container">
<a href="transaksi_user.php" class="btn-kembali">← Kembali</a>

<div class="logo-box">
    <img src="image/KF888/KF888ICON.PNG">
</div>

<h2>DETAIL TRANSAKSI</h2>
<p class="sub">Periksa detail pesanan Anda.</p>

<div class="detail-box">
    <div class="detail-row">
        <span>ID Pesanan</span>
        <span><?= $data['id_pesanan'] ?></span>
    </div>
    <div class="detail-row">
        <span>Nama Penyewa</span>
        <span><?= $data['nama'] ?></span>
    </div>
    <div class="detail-row">
        <span>Jenis Kamar</span>
        <span><?= $data['kamar'] ?></span>
    </div>
    <div class="detail-row">
        <span>Tanggal Check-in</span>
        <span><?= $data['tanggal_checkin'] ?></span>
    </div>
    <div class="detail-row">
        <span>Durasi</span>
        <span><?= $data['durasi'] ?></span>
    </div>
    <div class="detail-row">
        <span>Harga / Bulan</span>
        <span>Rp <?= number_format($data['harga']) ?></span>
    </div>
</div>

<div class="total-box">
    TOTAL: RP <?= number_format($total) ?>
</div>

<!-- STATUS TANPA PENDING -->
<?php if ($data['status_pembayaran'] == "success"): ?>
    <div class="status-box">Pembayaran Berhasil</div>
<?php elseif ($data['status_pembayaran'] == "expired"): ?>
    <div class="status-box">Pesanan Expired</div>
<?php endif; ?>

<!-- TIMER TANPA KOTAK -->
<div id="timer" style="font-size:13px; text-align:center; margin-top:8px; color:#555;">
    Menghitung waktu...
</div>

<?php if ($data['status_pembayaran'] == 'expired'): ?>
    <button class="btn-expired" disabled>Expired</button>
<?php else: ?>
    <button id="pay-button" class="btn-bayar">BAYAR SEKARANG</button>
<?php endif; ?>

<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="Mid-client-EjMkiRTCtZz5yWVF"></script>

<script>
// =============== TIMER SERVER ===============
let timer = <?= $sisa ?>;

let interval = setInterval(function () {

    let m = Math.floor(timer / 60);
    let s = timer % 60;

    document.getElementById("timer").innerHTML =
        "Sisa waktu pembayaran: " + m + " menit " + s + " detik";

    if (timer <= 0) {
        clearInterval(interval);

        document.getElementById("timer").innerHTML = "⚠ Waktu pembayaran habis.";

        let btn = document.getElementById("pay-button");
        if (btn) {
            btn.classList.remove("btn-bayar");
            btn.classList.add("btn-expired");
            btn.innerHTML = "Expired";
            btn.disabled = true;
        }

        setTimeout(() => {
            window.location.href = "transaksi.php?id=<?= $id ?>&expired=1";
        }, 900);
    }

    timer--;

}, 1000);


// =============== SNAP ===============
document.getElementById('pay-button')?.addEventListener("click", function () {

    if (this.disabled) return;

    const id = "<?= $id ?>";
    const total = "<?= $total ?>";

    fetch("token.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "id=" + encodeURIComponent(id) + "&total=" + encodeURIComponent(total)
    })
    .then(res => res.json())
    .then(data => {

        if (!data.token) {
            alert("Gagal membuat token pembayaran!");
            return;
        }

        snap.pay(data.token, {
            onSuccess: function(result){
                window.location.href = "Proses_Midtrans.php?id=<?= $id ?>";
            }
        });

    })
    .catch(err => {
        alert("Koneksi ke server gagal!");
    });

});
</script>

<form id="formBatal" action="Proses_KF888.php" method="POST">
    <input type="hidden" name="aksi" value="batal_pesanan">
    <input type="hidden" name="id_pesanan" value="<?= $id ?>">
    <button type="button" class="btn-batal" onclick="batalPesanan()">BATALKAN PESANAN</button>
</form>

</div>

</body>
</html>
