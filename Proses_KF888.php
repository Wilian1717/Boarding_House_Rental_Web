<?php
include 'koneksi.php';
session_start();

// === WEBSITE KOST FAJAR 888===
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Cek aksi: daftar atau login
    $aksi = isset($_POST['aksi']) ? $_POST['aksi'] : '';

    // <=== PROSES DAFTAR ===>
if ($aksi == 'daftar') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $nama     = $_POST['namaLengkap'];
    $email    = $_POST['email'];
    $telepon  = $_POST['telepon'];

    // 🔍 Cek apakah username sudah ada
    $cekUser = "SELECT * FROM users WHERE username = '$username'";
    $hasilCek = mysqli_query($conn, $cekUser);

    if (mysqli_num_rows($hasilCek) > 0) {
        // Username sudah dipakai
        echo "<script>
            alert('Username sudah digunakan! Silakan pilih username lain.');
            window.history.back();
        </script>";
    } else {
        // Jika belum ada, lanjut daftar
        $sql = "INSERT INTO users (username, password, nama_lengkap, email, telepon)
                VALUES ('$username', '$password', '$nama', '$email', '$telepon')";
        
        if (mysqli_query($conn, $sql)) {
            echo "<script>
                alert('Pendaftaran berhasil! Silakan login.');
                window.location.href='KF888.PHP';
            </script>";
        } else {
            echo "<script>
                alert('Terjadi kesalahan saat daftar: " . mysqli_error($conn) . "');
                window.history.back();
            </script>";
        }
    }
}

    // <=== PROSES LOGIN ===>
    if ($aksi == 'login') {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $sql = "SELECT * FROM users WHERE username='$username'";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);

            // Cek password
            if (password_verify($password, $user['password'])) {
                $_SESSION['username'] = $user['username'];
                $_SESSION['nama']     = $user['nama_lengkap'];

                echo "<script>
                    alert('Login berhasil, selamat datang {$user['nama_lengkap']}!');
                    window.location.href='KF888.php'; // ✅ ubah ke halaman utama
                </script>";
            } else {
                echo "<script>alert('Password salah!'); window.history.back();</script>";
            }
        } else {
            echo "<script>alert('Username tidak ditemukan!'); window.history.back();</script>";
        }
    }
}
        // <=== PROSES LOG OUT ===>
        if (isset($_GET['logout'])) {
            session_destroy();
            header("Location: KF888.php");
            exit;
        }

        // ================================================
        // CEK STATUS SEWA (berdasarkan id_pesanan)
        // ================================================
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $json = json_decode(file_get_contents("php://input"), true);

    if ($json['aksi'] === 'cek_status_sewa') {

        $id = $json['id_pesanan'];

        $q = mysqli_query($conn, "SELECT id_pesanan, nama, kamar, durasi, tanggal_checkin, tanggal_keluar 
                                  FROM datapenyewa 
                                  WHERE id_pesanan = '$id'");

        if (mysqli_num_rows($q) === 0) {
            echo json_encode(["status" => "not_found"]);
            exit;
        }

        $data = mysqli_fetch_assoc($q);

        echo json_encode([
            "status" => "found",
            "id_pesanan" => $data['id_pesanan'],
            "nama" => $data['nama'],
            "kamar" => $data['kamar'],              // <-- tipe kamar
            "durasi" => $data['durasi'],
            "tanggal_checkin" => $data['tanggal_checkin'],
            "tanggal_keluar" => $data['tanggal_keluar']
        ]);
        exit;
    }
}


        // === WEBSITE ADMIN KOST FAJAR 888 ===
 

        // <================== MENU INFORMASI KOST ================================>
        //===GET DATA KAMAR
        if (isset($_GET['action']) && $_GET['action'] === 'get_kamar') {
            $query = mysqli_query($conn, "SELECT * FROM kamar");
            if (mysqli_num_rows($query) > 0) {
                echo '
                <style>
                @keyframes fadeIn {
                    from { opacity: 0; transform: translateY(10px); }
                    to { opacity: 1; transform: translateY(0); }
                }

                table.kamar-table {
                    width: 100%;
                    border-collapse: collapse;
                    border-radius: 8px;
                    overflow: hidden;
                    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
                    font-family: "Poppins", sans-serif;
                    font-size: 15px;
                    animation: fadeIn 0.6s ease-in-out;
                }

                .kamar-table thead {
                    background: #000;
                    color: #fff;
                    text-transform: uppercase;
                }

                .kamar-table th, .kamar-table td {
                    padding: 12px 14px;
                    text-align: center;
                    border-bottom: 1px solid #d1d5db;
                }

                .kamar-table tbody tr:nth-child(even) {
                    background: #f9f9f9;
                }

                .kamar-table tbody tr:hover {
                    background: #e5e5e5;
                    transition: background 0.2s ease;
                }

                [contenteditable="true"] {
                    background: #fff;
                    border-radius: 4px;
                    padding: 4px;
                    outline: none;
                    transition: all 0.2s ease;
                }

                [contenteditable="true"]:focus {
                    background: #f3f3f3;
                    box-shadow: 0 0 0 2px #00000020;
                }

                .save-all-btn {
                    display: inline-block;
                    margin-top: 15px;
                    background: #000;
                    color: #fff;
                    padding: 10px 24px;
                    font-size: 14px;
                    font-weight: 600;
                    border: none;
                    border-radius: 5px;
                    cursor: pointer;
                    letter-spacing: 1px;
                    animation: fadeIn 0.8s ease-in-out;
                }

                .save-all-btn:hover {
                    background: #222;
                }
                </style>

                <table class="kamar-table">
                    <thead>
                        <tr>
                            <th>ID KAMAR</th>
                            <th>NAMA KAMAR</th>
                            <th>HARGA</th>
                            <th>SISA KAMAR</th>
                        </tr>
                    </thead>
                    <tbody>';
                
                while ($row = mysqli_fetch_assoc($query)) {
                    // Format harga ke "Rp 1.000.000"
                    $harga_format = 'Rp ' . number_format($row['harga'], 0, ',', '.');

                    echo "<tr data-id='{$row['id_kamar']}'>
                            <td>{$row['id_kamar']}</td>
                            <td style='text-transform: uppercase;'>{$row['nama_kamar']}</td>
                            <td contenteditable='true' data-field='harga'>{$harga_format}</td>
                            <td contenteditable='true' data-field='sisa_kamar'>{$row['sisa_kamar']}</td>
                        </tr>";
                }

                echo '</tbody></table>
                    <div style="text-align:right;">
                        <button id="saveAll" class="save-all-btn">SAVE</button>
                    </div>';
            } else {
                echo "<p>Tidak ada data kamar ditemukan.</p>";
            }
            exit;
        }

        //===UPDATE SEMUA KAMAR ===
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = json_decode(file_get_contents('php://input'), true);

            if (isset($input['aksi']) && $input['aksi'] === 'update_semua_kamar') {
                foreach ($input['data'] as $item) {
                    $id = mysqli_real_escape_string($conn, $item['id']);
                    $harga = mysqli_real_escape_string($conn, $item['harga']);
                    $sisa = mysqli_real_escape_string($conn, $item['sisa']);

                    // 🔧 Bersihkan format harga (hapus "Rp", spasi, dan titik)
                    $harga = str_replace(['Rp', 'rp', ' ', '.'], '', $harga);

                    // Pastikan harga adalah angka sebelum update
                    if (!is_numeric($harga)) {
                        continue; // lewati baris kalau harga tidak valid
                    }

                    // Lakukan update
                    mysqli_query($conn, "UPDATE kamar SET harga='$harga', sisa_kamar='$sisa' WHERE id_kamar='$id'");
                }

                echo "success";
                exit;
            }
        }

        // <=========== MENU AKUN PENYEWA =============>

// GET DATA AKUN
if (isset($_GET['action']) && $_GET['action'] === 'get_akun') {
    $query = mysqli_query($conn, "SELECT * FROM users ORDER BY username ASC");

    if (mysqli_num_rows($query) > 0) {

        echo '
        <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        table.akun-table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            font-family: "Poppins", sans-serif;
            font-size: 15px;
            animation: fadeIn 0.6s ease-in-out;
        }

        .akun-table thead {
            background: #000;
            color: #fff;
            text-transform: uppercase;
        }

        .akun-table th, .akun-table td {
            padding: 12px 14px;
            text-align: center;
            border-bottom: 1px solid #d1d5db;
        }

        .akun-table tbody tr:nth-child(even) {
            background: #f9f9f9;
        }

        .akun-table tbody tr:hover {
            background: #e5e5e5;
            transition: background 0.2s ease;
        }

        .btn-action {
            display: inline-block;
            margin: 2px;
            padding: 6px 12px;
            font-size: 13px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-edit { background:#444; color:#fff; }
        .btn-save { background:#000; color:#fff; display:none; }
        .btn-delete { background:#b91c1c; color:#fff; }
        .btn-resetpw { background:#1e40af; color:#fff; }
        </style>

        <table class="akun-table">
        <thead>
            <tr>
            <th>NO</th>
            <th>USERNAME</th>
            <th>NAMA LENGKAP</th>
            <th>EMAIL</th>
            <th>TELEPON</th>
            <th>AKSI</th>
            </tr>
        </thead>
        <tbody>';

        $no = 1;
        while ($row = mysqli_fetch_assoc($query)) {
            echo "<tr data-id='{$row['username']}'>
                <td>{$no}</td>
                <td contenteditable='false' data-field='username'>{$row['username']}</td>
                <td contenteditable='false' data-field='nama_lengkap'>{$row['nama_lengkap']}</td>
                <td contenteditable='false' data-field='email'>{$row['email']}</td>
                <td contenteditable='false' data-field='telepon'>{$row['telepon']}</td>
                <td>
                    <button class='btn-action btn-edit'>Edit</button>
                    <button class='btn-action btn-save'>Save</button>
                    <button class='btn-action btn-resetpw'>Reset PW</button>
                    <button class='btn-action btn-delete'>Hapus</button>
                </td>
            </tr>";
            $no++;
        }

        echo '</tbody></table>';
    } else {
        echo "<p>Tidak ada data akun ditemukan.</p>";
    }
    exit;
}

// HANDLE POST REQUESTS
$input = json_decode(file_get_contents("php://input"), true);

// TAMBAH AKUN
if (isset($input['aksi']) && $input['aksi'] === 'tambah_akun') {
    $username = mysqli_real_escape_string($conn, $input['username']);
    $nama = mysqli_real_escape_string($conn, $input['nama']);
    $email = mysqli_real_escape_string($conn, $input['email']);
    $telepon = mysqli_real_escape_string($conn, $input['telepon']);
    $password = password_hash($input['password'], PASSWORD_DEFAULT);

    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        echo "exist";
        exit;
    }

    $insert = mysqli_query($conn, "
        INSERT INTO users (username, password, nama_lengkap, email, telepon)
        VALUES ('$username', '$password', '$nama', '$email', '$telepon')
    ");

    echo $insert ? "success" : "failed";
    exit;
}

// UPDATE AKUN
if (isset($input['aksi']) && $input['aksi'] === 'update_akun') {

    $username = mysqli_real_escape_string($conn, $input['username']);
    $data = $input['data'];

    $newUser = mysqli_real_escape_string($conn, $data['username']);
    $nama = mysqli_real_escape_string($conn, $data['nama_lengkap']);
    $email = mysqli_real_escape_string($conn, $data['email']);
    $telepon = mysqli_real_escape_string($conn, $data['telepon']);

    mysqli_query($conn, "
        UPDATE users SET 
            username='$newUser',
            nama_lengkap='$nama',
            email='$email',
            telepon='$telepon'
        WHERE username='$username'
    ");

    echo "success";
    exit;
}

// HAPUS AKUN
if (isset($input['aksi']) && $input['aksi'] === 'hapus_akun') {
    $username = mysqli_real_escape_string($conn, $input['username']);
    mysqli_query($conn, "DELETE FROM users WHERE username='$username'");
    echo "success";
    exit;
}

// RESET PASSWORD (FIX FINAL)
if (isset($input['aksi']) && $input['aksi'] === 'reset_password') {
    $username = mysqli_real_escape_string($conn, $input['username']);
    $pwBaru = mysqli_real_escape_string($conn, $input['password']);

    // Hash password baru dari input frontend
    $hashed = password_hash($pwBaru, PASSWORD_DEFAULT);

    mysqli_query($conn, "
        UPDATE users SET password='$hashed'
        WHERE username='$username'
    ");

    echo "success";
    exit;
}

        // === ==========MENU DATA PENYEWA ===========================
        
        $input = json_decode(file_get_contents("php://input"), true);

        // ======================================================
        // 1) GET DATA PENYEWA (TAMPILKAN TABEL)
        // ======================================================
        if (isset($_GET['action']) && $_GET['action'] === 'get_penyewa') {

            $q = mysqli_query($conn, "SELECT * FROM datapenyewa ORDER BY id_pesanan DESC");

            if ($q && mysqli_num_rows($q) > 0) {

        echo '
        <style>
        @keyframes fadeIn { 
            from { opacity:0; transform:translateY(10px);} 
            to   { opacity:1; transform:translateY(0);} 
        }

        table.penyewa-table {
            width:100%; 
            border-collapse:collapse; 
            border-radius:8px; 
            overflow:hidden;
            box-shadow:0 2px 8px rgba(0,0,0,0.15);
            font-family:Poppins;
            font-size:13px; /* DIPERKECIL */
            animation:fadeIn .5s ease-in-out;
        }

        .penyewa-table thead {
            background:#000;
            color:#fff;
        }

        .penyewa-table th, 
        .penyewa-table td {
            padding:7px 10px;  /* DIPERKECIL */
            border-bottom:1px solid #ddd;
            text-align:center;
        }

        /* Row styling */
        .penyewa-table tbody tr:nth-child(even) { background:#f7f7f7; }
        .penyewa-table tbody tr:hover { background:#e5e5e5; transition:0.2s; }

        /* Batasi kolom panjang biar tidak melebar */
        .penyewa-table td:nth-child(2),  /* Nama */
        .penyewa-table td:nth-child(3) { /* Email */
            max-width:160px;
            white-space:nowrap;
            overflow:hidden;
            text-overflow:ellipsis;
        }

        /* Tombol lebih kecil */
        .btn-edit-p,
        .btn-save-p,
        .btn-delete-p {
            padding:4px 8px;
            font-size:11px;
            border-radius:6px;
            cursor:pointer;
            border:none;
        }

        .btn-edit-p { background:#444; color:#fff; }
        .btn-save-p { background:#000; color:#fff; display:none; }
        .btn-delete-p { background:#b91c1c; color:#fff; }

        /* Editable cell */
        [contenteditable="true"] {
            background:#fff;
            border-radius:4px;
            padding:3px;
        }
        </style>

        <table class="penyewa-table">
        <thead>
        <tr>
            <th>ID PESANAN</th>
            <th>NAMA</th>
            <th>EMAIL</th>
            <th>TELEPON</th>
            <th>GENDER</th>
            <th>TGL LAHIR</th>
            <th>KAMAR</th>
            <th>DURASI</th>
            <th>CHECK-IN</th>
            <th>CHECK-OUT</th>
            <th>AKSI</th>
        </tr>
        </thead>
        <tbody>
        ';

        while ($r = mysqli_fetch_assoc($q)) {

            echo "
            <tr data-id='{$r['id_pesanan']}'>
            <td>{$r['id_pesanan']}</td>
            <td data-field='nama'>{$r['nama']}</td>
            <td data-field='email'>{$r['email']}</td>
            <td data-field='telepon'>{$r['telepon']}</td>
            <td data-field='jenis_kelamin'>{$r['jenis_kelamin']}</td>
            <td data-field='tanggal_lahir'>{$r['tanggal_lahir']}</td>
            <td data-field='kamar'>{$r['kamar']}</td>
            <td data-field='durasi'>{$r['durasi']}</td>
            <td data-field='tanggal_checkin'>{$r['tanggal_checkin']}</td>
            <td data-field='tanggal_keluar'>{$r['tanggal_keluar']}</td>
            <td>
                <button class='btn-edit-p'>Edit</button>
                <button class='btn-save-p'>Save</button>
                <button class='btn-delete-p'>Hapus</button>
            </td>
            </tr>";
        }

        echo "</tbody></table>";

            } else {
                echo "<p>Tidak ada data penyewa.</p>";
            }

            exit;
        }

        // ======================================================
        // 2) TAMBAH PENYEWA
        // ======================================================
        if (isset($input['aksi']) && $input['aksi'] === 'tambah_penyewa') {
            $d = $input['data'];

            $sql = "INSERT INTO datapenyewa 
                    (id_pesanan,nama,email,telepon,jenis_kelamin,tanggal_lahir,kamar,durasi,tanggal_checkin,tanggal_keluar)
                    VALUES (
                        '{$d['id_pesanan']}',
                        '{$d['nama']}',
                        '{$d['email']}',
                        '{$d['telepon']}',
                        '{$d['jenis_kelamin']}',
                        '{$d['tanggal_lahir']}',
                        '{$d['kamar']}',
                        '{$d['durasi']}',
                        '{$d['tanggal_checkin']}',
                        '{$d['tanggal_keluar']}'
                    )";

            echo mysqli_query($conn, $sql) ? "success" : "failed";
            exit;
        }

        // ======================================================
        // 3) UPDATE PENYEWA
        // ======================================================
        if (isset($input['aksi']) && $input['aksi'] === "update_penyewa") {
            $id = $input['id'];
            $d = $input['data'];

            $sql = "
            UPDATE datapenyewa SET
                nama='{$d['nama']}',
                email='{$d['email']}',
                telepon='{$d['telepon']}',
                jenis_kelamin='{$d['jenis_kelamin']}',
                tanggal_lahir='{$d['tanggal_lahir']}',
                kamar='{$d['kamar']}',
                durasi='{$d['durasi']}',
                tanggal_checkin='{$d['tanggal_checkin']}',
                tanggal_keluar='{$d['tanggal_keluar']}'
            WHERE id_pesanan='$id'
            ";

            echo mysqli_query($conn, $sql) ? "success" : "failed";
            exit;
        }


        // ======================================================
        // 4) HAPUS PENYEWA
        // ======================================================
        if (isset($input['aksi']) && $input['aksi'] === "hapus_penyewa") {
            $id = $input['id'];

            mysqli_query($conn, "DELETE FROM datapenyewa WHERE id_pesanan='$id'");
            echo "success";
            exit;
        }

    // <==========MENU TRANSAKSI PENYEWA ===========================>

//GET TABEL TRANSAKSI
if (isset($_GET['action']) && $_GET['action'] === 'get_transaksi') {

    $q = mysqli_query($conn, "SELECT * FROM pesanan ORDER BY id_pesanan DESC");

    if (mysqli_num_rows($q) > 0) {

        echo '
        <style>
        table.transaksi-table {
            width:100%; border-collapse:collapse; 
            font-family:Poppins; font-size:13px;
            border-radius:8px; overflow:hidden;
            box-shadow:0 2px 8px rgba(0,0,0,0.2);
        }
        table.transaksi-table th {
            background:#000; color:#fff; padding:10px;
        }
        table.transaksi-table td {
            padding:8px; border-bottom:1px solid #ddd; text-align:center;
        }
        .btn-delete-t{
            background:#b91c1c; color:#fff; padding:5px 10px;
            border:none; border-radius:6px; font-size:11px;
        }
        </style>

        <table class="transaksi-table">
        <thead>
        <tr>
            <th>ID PESANAN</th>
            <th>NAMA</th>
            <th>EMAIL</th>
            <th>TELEPON</th>
            <th>GENDER</th>
            <th>TGL LAHIR</th>
            <th>KAMAR</th>
            <th>HARGA</th>
            <th>DURASI</th>
            <th>TOTAL PEMBAYARAN</th>
            <th>STATUS</th>
            <th>AKSI</th>
        </tr></thead><tbody>
        ';

        while ($r = mysqli_fetch_assoc($q)) {

            // FORMAT RUPIAH TANPA MENGUBAH DATABASE
            $harga_format = "Rp " . number_format($r['harga'], 0, ',', '.');
            $total_format = "Rp " . number_format($r['total_pembayaran'], 0, ',', '.');

            echo "
            <tr>
              <td>{$r['id_pesanan']}</td>
              <td>{$r['nama']}</td>
              <td>{$r['email']}</td>
              <td>{$r['telepon']}</td>
              <td>{$r['jenis_kelamin']}</td>
              <td>{$r['tanggal_lahir']}</td>
              <td>{$r['kamar']}</td>
              <td>{$harga_format}</td>
              <td>{$r['durasi']}</td>
              <td>{$total_format}</td>
              <td>{$r['status_pembayaran']}</td>
              <td>
                <button class='btn-delete-t' data-id='{$r['id_pesanan']}'>Hapus</button>
              </td>
            </tr>
            ";
        }

        echo "</tbody></table>";
    } else {
        echo "<p>Tidak ada transaksi.</p>";
    }

    exit;
}

// TAMBAH TRANSAKSI
if (isset($input["aksi"]) && $input["aksi"] === "tambah_transaksi") {

    $d = $input["data"];

    $sql = "
    INSERT INTO pesanan 
    (id_pesanan, nama, email, telepon, jenis_kelamin, tanggal_lahir, kamar, harga, durasi, total_pembayaran, status_pembayaran)
    VALUES (
        '{$d['id_pesanan']}',
        '{$d['nama']}',
        '{$d['email']}',
        '{$d['telepon']}',
        '{$d['jenis_kelamin']}',
        '{$d['tanggal_lahir']}',
        '{$d['kamar']}',
        '{$d['harga']}',
        '{$d['durasi']}',
        '{$d['total_pembayaran']}',
        '{$d['status_pembayaran']}'
    )";

    echo mysqli_query($conn, $sql) ? "success" : "failed";
    exit;
}

//HAPUS TRANSAKSI
if (isset($input["aksi"]) && $input["aksi"] === "hapus_transaksi") {

    $id = $input["id"];

    mysqli_query($conn, "DELETE FROM pesanan WHERE id_pesanan='$id'");
    echo "success";
    exit;
}

// EXPORT
if (isset($_GET['action']) && $_GET['action'] === "export_transaksi") {

    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename=Transaksi_Fajar888.csv");

    $output = fopen("php://output", "w");

    // Kolom
    fputcsv($output, [
        "ID Pesanan", "Nama", "Email", "Telepon", "Gender",
        "Tanggal Lahir", "Kamar", "Harga", "Durasi", 
        "Total Pembayaran", "Status Pembayaran"
    ]);

    $q = mysqli_query($conn, "SELECT * FROM pesanan");

    while ($r = mysqli_fetch_assoc($q)) {
        fputcsv($output, $r);
    }

    fclose($output);
    exit;
}

// ================================
// API GET KAMAR DROPDOWN (UNTUK ADMIN)
// ================================
if (isset($_GET['action']) && $_GET['action'] === 'get_kamar_dropdown') {

    $q = mysqli_query($conn, "SELECT id_kamar, nama_kamar, harga FROM kamar");

    $result = [];

    while ($r = mysqli_fetch_assoc($q)) {
        $result[] = $r;
    }

    echo json_encode($result);
    exit;
}



//<<------- Dashboard---------------->>
if (isset($_GET['action']) && $_GET['action'] === 'dashboard_data') {

    $data = [];

    // 1. Kamar Tersedia
    $q1 = mysqli_query($conn, "SELECT SUM(sisa_kamar) AS total FROM kamar");
    $data['kamar_tersedia'] = mysqli_fetch_assoc($q1)['total'] ?? 0;

    // 2. Jumlah Akun Penyewa (users)
    $q2 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
    $data['akun_penyewa'] = mysqli_fetch_assoc($q2)['total'] ?? 0;

    // 3. Jumlah Penyewa (datapenyewa)
    $q3 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM datapenyewa");
    $data['jumlah_penyewa'] = mysqli_fetch_assoc($q3)['total'] ?? 0;

    // 4. Grafik Pendapatan per Bulan (DARI tabel pesanan)
    $q4 = mysqli_query($conn, "
        SELECT DATE_FORMAT(tanggal_pesan, '%Y-%m') AS bulan,
               SUM(total_pembayaran) AS total
        FROM pesanan
        GROUP BY bulan
        ORDER BY bulan ASC
    ");

    $grafik = [];
    while ($r = mysqli_fetch_assoc($q4)) {
        $grafik[] = $r;
    }
    $data['pendapatan_bulanan'] = $grafik;

    // 5. Pie Chart Jenis Kelamin
    $q5 = mysqli_query($conn, "
        SELECT jenis_kelamin, COUNT(*) AS total
        FROM datapenyewa
        GROUP BY jenis_kelamin
    ");

    $pie = [];
    while ($r = mysqli_fetch_assoc($q5)) {
        $pie[] = $r;
    }
    $data['gender'] = $pie;

    echo json_encode($data);
    exit;
}

        
    // <<================ HALAMAN LOGIN ADMIN KF888 =============================>>
        if (isset($_POST['aksi']) && $_POST['aksi'] === 'login_admin') {
    include 'koneksi.php';
    session_start();

    $u = $_POST['username'];
    $p = $_POST['password'];

    $q = mysqli_query($conn, "SELECT * FROM useradmin WHERE username='$u' AND password='$p'");

    if (mysqli_num_rows($q) === 1) {
        $_SESSION['admin_login'] = $u;
        header("Location: KF888ADMIN.php");
        exit;
    } else {
        header("Location: KF888ADMIN.php?error=1");
        exit;
    }
}

// <====KIRIM DATA FORM DAN GENERATE ID PESAN (FORM SEWA KAMAR)======>

// === PASTIKAN USER LOGIN ===
if (!isset($_SESSION['username'])) {
    echo "ERROR: User belum login!";
    exit;
}

$username = $_SESSION['username']; // harus selalu ada username login


// === KIRIM PESANAN ===
if (isset($_POST['aksi']) && $_POST['aksi'] === "pesan_kamar") {

    // ====== 1. Ambil data dari form ======
    $kamar = mysqli_real_escape_string($conn, $_POST['kamar']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $tanggal_checkin = $_POST['tanggal_checkin'];
    $durasi = $_POST['durasi'];

    // ====== 2. Ambil harga kamar ======
    $qHarga = mysqli_query($conn, "SELECT harga FROM kamar WHERE nama_kamar='$kamar' LIMIT 1");
    $dataHarga = mysqli_fetch_assoc($qHarga);
    $harga = $dataHarga['harga'];

    if (!$harga) {
        echo "ERROR: Harga kamar tidak ditemukan!";
        exit;
    }

    // ====== 3. Generate ID Pesanan FIX ANTI DUPLIKAT ======
    $today = date("Ymd");
    $prefix = "KF888" . $today;

    // Ambil ID terbesar hari ini
    $qLast = mysqli_query($conn, "
        SELECT id_pesanan 
        FROM pesanan 
        WHERE id_pesanan LIKE '$prefix%' 
        ORDER BY id_pesanan DESC 
        LIMIT 1
    ");
    
    $dataLast = mysqli_fetch_assoc($qLast);

    if ($dataLast) {
        // Ambil 3 digit terakhir
        $lastNumber = intval(substr($dataLast['id_pesanan'], -3));
        $nextNumber = str_pad($lastNumber + 1, 3, "0", STR_PAD_LEFT);
    } else {
        // Hari ini belum ada ID
        $nextNumber = "001";
    }

    $id_pesanan = $prefix . $nextNumber;

    // ====== 4. INSERT PESANAN ======
    $query = "
        INSERT INTO pesanan (
            id_pesanan, username, kamar, harga, nama, email, telepon, jenis_kelamin,
            tanggal_lahir, tanggal_checkin, durasi, status_pembayaran
        ) 
        VALUES (
            '$id_pesanan', '$username', '$kamar', '$harga', '$nama', '$email', '$telepon', '$jenis_kelamin',
            '$tanggal_lahir', '$tanggal_checkin', '$durasi', 'pending'
        )
    ";

    $simpan = mysqli_query($conn, $query);

    if ($simpan) {
        header("Location: transaksi.php?id=$id_pesanan");
        exit;
    } else {
        echo "Gagal menyimpan pesanan: " . mysqli_error($conn);
    }
}
    

// === HAPUS PESANAN ===
if (isset($_POST['aksi']) && $_POST['aksi'] === "batal_pesanan") {

    $id = mysqli_real_escape_string($conn, $_POST['id_pesanan']);

    // HANYA boleh hapus jika pesanan milik user yang sedang login
    mysqli_query($conn, "DELETE FROM pesanan WHERE id_pesanan='$id' AND username='$username'");

    header("Location: transaksi_user.php?status=pesanan_dibatalkan");
    exit;
}


?>




