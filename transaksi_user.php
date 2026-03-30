<?php
session_start();
include "koneksi.php";

// pastikan user login
if (!isset($_SESSION['username'])) {
    header("Location: KF888.php?error=not_logged_in");
    exit;
}

$username = $_SESSION['username'];

// ambil data pesanan user
$q = mysqli_query($conn, "SELECT * FROM pesanan WHERE username='$username' ORDER BY id_pesanan DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta charset="UTF-8">
<title>Transaksi Saya</title>

<!-- FONT POPPINS -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
    body {
        margin: 0;
        padding: 0;
        background: #f5f5f5;
        font-family: 'Poppins', sans-serif;
        color: #111;
    }

    .top-area {
        width: 90%;
        max-width: 900px;
        margin: 25px auto 0 auto;
    }

    .btn-back {
        display: inline-block;
        padding: 10px 18px;
        background: #111;
        color: #fff;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: 0.25s;
    }

    .btn-back:hover {
        background: #333;
        transform: translateX(-3px);
    }

    .container {
        width: 90%;
        max-width: 900px;
        margin: 20px auto 40px auto;
    }

    h1 {
        font-size: 32px;
        font-weight: 600;
        text-align: center;
        margin-bottom: 30px;
        color: #111;
    }

    @keyframes fadeSlideUp {
        0% { opacity: 0; transform: translateY(20px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    .card {
        background: #fff;
        padding: 20px;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        margin-bottom: 25px;
        border-left: 6px solid #111;
        transition: 0.2s;

        opacity: 0;
        animation: fadeSlideUp 0.6s ease forwards;
    }

    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 18px rgba(0,0,0,0.14);
    }

    .row {
        display: flex;
        justify-content: space-between;
        margin: 8px 0;
        font-size: 15px;
    }

    .label {
        font-weight: 500;
    }

    .status {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        display: inline-block;
    }

    .pending { background: #fff0d1; color: #b45f00; }
    .success { background: #d7ffe0; color: #0f7a2f; }
    .expired { background: #e6e6e6; color: #555; } /* abu-abu */

    .btn-area {
        margin-top: 15px;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn {
        padding: 10px 16px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 500;
        transition: 0.2s;
        text-decoration: none;
        display: inline-block;
    }

    .btn-bayar { background: #111; color: #fff; }
    .btn-bayar:hover { background: #333; }

    .btn-batal { background: #ddd; color: #111; }
    .btn-batal:hover { background: #c5c5c5; }

    .no-data {
        text-align: center;
        font-size: 18px;
        margin-top: 40px;
        color: #666;
    }

    @media (max-width: 600px) {

        h1 { font-size: 24px; }
        .card { padding: 15px; }

        .row {
            flex-direction: column;
            align-items: flex-start;
            margin: 10px 0;
        }

        .row div:last-child {
            margin-top: 4px;
            font-weight: 500;
        }

        .btn {
            flex: 1;
            padding: 14px;
            font-size: 15px;
            text-align: center;
        }

        .btn-area {
            gap: 10px;
            justify-content: flex-start;
            flex-wrap: wrap;
        }

        .btn-back {
            padding: 12px 18px;
            font-size: 15px;
        }
    }
</style>
</head>

<body>

<div class="top-area">
    <a href="KF888.php" class="btn-back">← Kembali ke Halaman Utama</a>
</div>

<div class="container">
    <h1>TRANSAKSI SAYA</h1>

    <?php if (mysqli_num_rows($q) === 0): ?>
        <p class="no-data">Belum ada transaksi.</p>

    <?php else: ?>
        <?php while ($row = mysqli_fetch_assoc($q)): ?>

            <?php 
                preg_match('/\d+/', $row['durasi'], $match);
                $durasiAngka = isset($match[0]) ? (int)$match[0] : 1;
                $totalBayar = $row['harga'] * $durasiAngka;

                // Tentukan warna status
                $status = $row['status_pembayaran'];
                if ($status == 'pending') {
                    $cls = 'pending';
                } elseif ($status == 'expired') {
                    $cls = 'expired';
                } else {
                    $cls = 'success';
                }
            ?>

            <div class="card">

                <div class="row">
                    <div class="label">ID Pesanan:</div>
                    <div><?= $row['id_pesanan']; ?></div>
                </div>

                <div class="row">
                    <div class="label">Kamar:</div>
                    <div><?= $row['kamar']; ?></div>
                </div>

                <div class="row">
                    <div class="label">Durasi:</div>
                    <div><?= $row['durasi']; ?></div>
                </div>

                <div class="row">
                    <div class="label">Harga / Bulan:</div>
                    <div>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></div>
                </div>

                <div class="row">
                    <div class="label">Total Pembayaran:</div>
                    <div><b>Rp <?= number_format($totalBayar, 0, ',', '.'); ?></b></div>
                </div>

                <div class="row">
                    <div class="label">Status Pembayaran:</div>
                    <div>
                        <span class="status <?= $cls ?>">
                            <?= strtoupper($row['status_pembayaran']); ?>
                        </span>
                    </div>
                </div>

                <div class="btn-area">

                    <?php if ($row['status_pembayaran'] === "pending"): ?>
                        <a href="transaksi.php?id=<?= $row['id_pesanan']; ?>" class="btn btn-bayar">
                            Bayar Sekarang
                        </a>

                        <form action="Proses_KF888.php" method="POST" onsubmit="return confirm('Yakin batal?');">
                            <input type="hidden" name="aksi" value="batal_pesanan">
                            <input type="hidden" name="id_pesanan" value="<?= $row['id_pesanan']; ?>">
                            <button class="btn btn-batal">Batalkan</button>
                        </form>
                    <?php endif; ?>

                </div>
            </div>

        <?php endwhile; ?>
    <?php endif; ?>

</div>

</body>
</html>
