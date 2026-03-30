<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];

// SAVE PROFILE
if (isset($_POST['save'])) {

    $newNama  = $_POST['nama_lengkap'];
    $newEmail = $_POST['email'];
    $newTelp  = $_POST['telepon'];
    $newPass  = $_POST['password'];

    if ($newPass != "") {
        // jika user isi password baru → hash baru
        $hashed = password_hash($newPass, PASSWORD_DEFAULT);
        $sql = $conn->prepare("UPDATE users SET password=?, nama_lengkap=?, email=?, telepon=? WHERE username=?");
        $sql->bind_param("sssss", $hashed, $newNama, $newEmail, $newTelp, $username);
    } else {
        // jika kosong jangan update password
        $sql = $conn->prepare("UPDATE users SET nama_lengkap=?, email=?, telepon=? WHERE username=?");
        $sql->bind_param("ssss", $newNama, $newEmail, $newTelp, $username);
    }

    $sql->execute();

    echo "<script>
            alert('Profil berhasil diperbarui!');
            window.location.href='profil.php';
          </script>";
    exit;
}

// AMBIL DATA USER
$q = $conn->prepare("SELECT * FROM users WHERE username=?");
$q->bind_param("s", $username);
$q->execute();
$data = $q->get_result()->fetch_assoc();

$isEdit = isset($_POST['edit']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profil Saya</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            padding: 20px;
            background: #f5f5f5;
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            flex-direction: column;
            align-items: center;
            color: #333;
        }

        /* Wrapper agar tombol kiri sejajar card */
        .back-wrapper {
            width: 100%;
            max-width: 420px;
            margin: 0 auto 18px auto;
            text-align: left;
        }

        /* Tombol kembali */
        .back-top-global {
            display: inline-block;
            background: #000;
            color: #fff;
            padding: 10px 10px;
            border-radius: 10px;
            margin-bottom:-10px;

            /* ATUR MANUAL DI SINI */
            margin-left: -15px;  /* contoh geser manual ke kiri */
            
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }

        .back-top-global:hover {
            opacity: 0.85;
        }

        .container {
            width: 100%;
            max-width: 420px;
            padding: 25px 28px 35px;
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e3e3e3;
            box-shadow: 0 8px 25px rgba(0,0,0,0.05);
        }

        .logo-box {
            width: 100%;
            text-align: center;
            margin-bottom: 10px;
        }

        .logo-box img {
            width: 80px;
            height: auto;
        }

        h2 {
            text-align: center;
            margin-bottom: 22px;
            font-weight: 600;
        }

        label {
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
            margin-top: 6px;
            display: block;
            color: #555;
        }

        input {
            width: 100%;
            padding: 14px 16px;
            margin-bottom: 18px;
            background: #fafafa;
            border: 1px solid #dcdcdc;
            border-radius: 12px;
            font-size: 15px;
            transition: 0.25s;
            box-sizing: border-box;
        }

        input:focus {
            border-color: #6c63ff;
            background: #fff;
            outline: none;
        }

        input[readonly] {
            background: #eeeeee;
            color: #777;
        }

        .info-username {
            text-align: center;
            font-size: 13px;
            margin-bottom: 20px;
            color: #777;
        }

        .btn {
            width: 100%;
            padding: 14px 16px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
            transition: 0.25s;
        }

        .edit {
            background: #000000;
            color: #fff;
        }

        .save {
            background: #00c16a;
            color: #fff;
        }

        .edit:hover { background: #333333; }
        .save:hover { background: #009e55; }

    </style>
</head>

<body>

<!-- TOMBOL KEMBALI SUDAH DIKIRI -->
<div class="back-wrapper">
    <a href="KF888.php" class="back-top-global">← Kembali ke Halaman Utama</a>
</div>

<div class="container">

    <div class="logo-box">
        <img src="image/KF888/KF888ICON.PNG" alt="Logo KF888">
    </div>

    <h2>PROFIL SAYA</h2>

    <div class="info-username">
        Username Akun: <b><?= $data['username']; ?></b>
    </div>

    <form method="POST">

        <label>Password Baru (kosongkan jika tidak ganti)</label>
        <input type="password" name="password" placeholder="*********" <?= $isEdit ? '' : 'readonly'; ?>>

        <label>Nama Lengkap</label>
        <input type="text" name="nama_lengkap" value="<?= $data['nama_lengkap']; ?>" <?= $isEdit ? '' : 'readonly'; ?>>

        <label>Email</label>
        <input type="email" name="email" value="<?= $data['email']; ?>" <?= $isEdit ? '' : 'readonly'; ?>>

        <label>Telepon</label>
        <input type="text" name="telepon" value="<?= $data['telepon']; ?>" <?= $isEdit ? '' : 'readonly'; ?>>

        <?php if (!$isEdit): ?>
            <button class="btn edit" name="edit">EDIT PROFIL</button>
        <?php else: ?>
            <button class="btn save" name="save">SIMPAN PERUBAHAN</button>
        <?php endif; ?>

    </form>

</div>

</body>
</html>
