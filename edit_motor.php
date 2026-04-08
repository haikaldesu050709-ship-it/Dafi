<?php
include 'config.php';
session_start();

// Proteksi Login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// 1. Ambil ID dari URL
if (!isset($_GET['id'])) {
    header("Location: jenis_motor.php");
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// 2. Ambil data motor lama berdasarkan ID
$query_lama = mysqli_query($conn, "SELECT * FROM motor WHERE id_motor = '$id'");
$data = mysqli_fetch_assoc($query_lama);

// Jika data tidak ditemukan di database
if (!$data) {
    echo "Unit tidak terdaftar di hangar!";
    exit();
}

// 3. Proses Update Data
if (isset($_POST['update'])) {
    $nama  = mysqli_real_escape_string($conn, $_POST['nama_motor']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga_motor']);
    $tahun = mysqli_real_escape_string($conn, $_POST['tahun_keluar']);
    $tipe  = mysqli_real_escape_string($conn, $_POST['jenis_tipe']);

    $query_update = "UPDATE motor SET 
                    nama_motor = '$nama', 
                    harga_motor = '$harga', 
                    tahun_keluar = '$tahun', 
                    jenis_tipe = '$tipe' 
                    WHERE id_motor = '$id'";

    if (mysqli_query($conn, $query_update)) {
        // Jika berhasil, balik ke hangar
        header("Location: jenis_motor.php?pesan=update_berhasil");
        exit();
    } else {
        $error = "Gagal memperbarui data mesin!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repair Unit - Aero Moto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Roboto:wght@300;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #dcdde1;
            font-family: 'Roboto', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .repair-card {
            background: #f5f6fa;
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            border-top: 8px solid #3498db; /* Aksen biru langit saat edit */
        }

        h2 {
            font-family: 'Orbitron', sans-serif;
            color: #2c3e50;
            text-align: center;
            font-weight: 700;
            margin-bottom: 30px;
            font-size: 1.5rem;
        }

        .form-label {
            font-weight: bold;
            color: #7f8c8d;
            font-size: 0.8rem;
            text-transform: uppercase;
        }

        .form-control, .form-select {
            border-radius: 10px;
            background: #ffffff;
            border: 2px solid #dcdde1;
            padding: 10px;
            margin-bottom: 15px;
        }

        .form-control:focus {
            border-color: #3498db;
            box-shadow: none;
        }

        .btn-update {
            background: #2c3e50;
            color: white;
            border-radius: 10px;
            padding: 12px;
            width: 100%;
            font-weight: bold;
            text-transform: uppercase;
            border: none;
            transition: 0.3s;
        }

        .btn-update:hover {
            background: #3498db;
            transform: translateY(-2px);
        }

        .btn-cancel {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #e74c3c;
            text-decoration: none;
            font-weight: 500;
        }
    </style>
</head>
<body>

<div class="repair-card">
    <h2><i class="bi bi-tools me-2"></i>REPAIR UNIT DATA</h2>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger small"><?= $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div>
            <label class="form-label">Motor Model Name</label>
            <input type="text" name="nama_motor" class="form-control" value="<?= $data['nama_motor']; ?>" required>
        </div>

        <div class="row">
            <div class="col-md-6">
                <label class="form-label">Release Year</label>
                <input type="number" name="tahun_keluar" class="form-control" value="<?= $data['tahun_keluar']; ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Type</label>
                <select name="jenis_tipe" class="form-select" required>
                    <option value="Sport" <?= $data['jenis_tipe'] == 'Sport' ? 'selected' : ''; ?>>Sport</option>
                    <option value="Matic" <?= $data['jenis_tipe'] == 'Matic' ? 'selected' : ''; ?>>Matic</option>
                    <option value="Cub" <?= $data['jenis_tipe'] == 'Cub' ? 'selected' : ''; ?>>Cub</option>
                    <option value="Electric" <?= $data['jenis_tipe'] == 'Electric' ? 'selected' : ''; ?>>Electric</option>
                </select>
            </div>
        </div>

        <div>
            <label class="form-label">Price (IDR)</label>
            <input type="number" name="harga_motor" class="form-control" value="<?= $data['harga_motor']; ?>" required>
        </div>

        <button type="submit" name="update" class="btn btn-update mt-2">CONFIRM CHANGES (UPDATE)</button>
        
        <a href="jenis_motor.php" class="btn-cancel small">
            <i class="bi bi-x-circle me-1"></i> Abort Mission (Cancel)
        </a>
    </form>
</div>

</body>
</html>