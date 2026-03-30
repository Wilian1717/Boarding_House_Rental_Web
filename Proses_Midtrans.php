<?php
include "koneksi.php";
date_default_timezone_set("Asia/Jakarta");

$serverKey = "Mid-server-gPIFq1XqD89pDDHL291ayRmt";

// CEK APA ADA ID
if (!isset($_GET['id'])) {
    die("ID pesanan tidak ditemukan.");
}

$id = $_GET['id'];

// ===================================================
// 1. JIKA TIMER EXPIRED (TANPA CEK KE MIDTRANS)
// ===================================================
if (isset($_GET['expired'])) {
    mysqli_query($conn, "UPDATE pesanan SET status_pembayaran='Expired' WHERE id_pesanan='$id'");
    header("Location: transaksi_user.php?status=Expired&id=$id");
    exit;
}

// ===================================================
// 2. CEK STATUS KE MIDTRANS
// ===================================================

$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => "https://api.sandbox.midtrans.com/v2/$id/status",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => array(
        "Authorization: Basic " . base64_encode($serverKey . ":")
    ),
));

$response = curl_exec($curl);
curl_close($curl);

$data = json_decode($response, true);

// Jika gagal mengambil status
if (!isset($data['transaction_status'])) {
    echo "Gagal mengambil status pembayaran.";
    exit;
}

$status = $data['transaction_status'];
$fraud = $data['fraud_status'] ?? "";

// ===================================================
// 3. LOGIKA STATUS MIDTRANS
// ===================================================
$finalStatus = "pending";

if ($status == "settlement" || $status == "capture") {
    if ($fraud == "challenge") {
        $finalStatus = "pending";
    } else {
        $finalStatus = "Sudah Bayar";
    }
} elseif ($status == "deny" || $status == "cancel" || $status == "expire") {
    $finalStatus = "Gagal";
} else {
    $finalStatus = "pending";
}

// ===================================================
// 3B. AMBIL TOTAL PEMBAYARAN & SIMPAN
// ===================================================

if ($finalStatus === "Sudah Bayar") {

    // Ambil data pesanan
    $q = mysqli_query($conn, "SELECT * FROM pesanan WHERE id_pesanan='$id'");
    $d = mysqli_fetch_assoc($q);

    // Hitung total (harga × durasi)
    $angkaDurasi = (int) filter_var($d['durasi'], FILTER_SANITIZE_NUMBER_INT);
    $totalPembayaran = $d['harga'] * $angkaDurasi;

    // Simpan total pembayaran
    mysqli_query($conn, "
        UPDATE pesanan 
        SET total_pembayaran='$totalPembayaran'
        WHERE id_pesanan='$id'
    ");
}

// UPDATE STATUS PEMBAYARAN
mysqli_query($conn, "
    UPDATE pesanan 
    SET status_pembayaran='$finalStatus' 
    WHERE id_pesanan='$id'
");

// ===================================================
// 4. COPY KE TABEL PENYEWA JIKA SUKSES
// ===================================================
if ($finalStatus === "Sudah Bayar") {

    // AMBIL DATA PESANAN
    $q = mysqli_query($conn, "SELECT * FROM pesanan WHERE id_pesanan='$id'");
    $d = mysqli_fetch_assoc($q);

    $tanggal_checkin = $d['tanggal_checkin']; 
    $durasi = (int)$d['durasi']; // hitungan bulan

    // Hitung tanggal keluar
    $tanggal_keluar = date("Y-m-d", strtotime("+$durasi month", strtotime($tanggal_checkin)));

    // INSERT ke datapenyewa
    mysqli_query($conn, "
        INSERT INTO datapenyewa (
            id_pesanan,
            nama,
            email,
            telepon,
            kamar,
            jenis_kelamin,
            tanggal_lahir,
            tanggal_checkin,
            durasi,
            harga,
            username,
            tanggal_keluar
        ) VALUES (
            '{$d['id_pesanan']}',
            '{$d['nama']}',
            '{$d['email']}',
            '{$d['telepon']}',
            '{$d['kamar']}',
            '{$d['jenis_kelamin']}',
            '{$d['tanggal_lahir']}',
            '{$d['tanggal_checkin']}',
            '{$d['durasi']}',
            '{$d['harga']}',
            '{$d['username']}',
            '$tanggal_keluar'
        )
    ");

    // ===================================================
    // 5. KURANGI JUMLAH SISA KAMAR
    // ===================================================
    $namaKamar = $d['kamar'];

    mysqli_query($conn, "
        UPDATE kamar 
        SET sisa_kamar = sisa_kamar - 1
        WHERE nama_kamar = '$namaKamar' AND sisa_kamar > 0
    ");
}

// REDIRECT
header("Location: transaksi_user.php?status=$finalStatus&id=$id");
exit;
?>
