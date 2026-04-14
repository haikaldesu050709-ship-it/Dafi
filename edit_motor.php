<?php
// --- SENSOR DETEKSI ERROR (PENTING AGAR TIDAK KOSONG) ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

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
    die("Unit tidak terdaftar di hangar! Kembali ke <a href='jenis_motor.php'>Hangar</a>");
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
        header("Location: jenis_motor.php?pesan=update_berhasil");
        exit();
    } else {
        $error = "FAILED TO RE-CALIBRATE ENGINE: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repair Unit - Red Squadron</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Roboto:wght@300;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-red: #ff0000;
            --dark-red: #8b0000;
        }

        body {
            background: linear-gradient(rgba(0,0,0,0.85), rgba(0,0,0,0.95)), 
                        url('https://images.unsplash.com/photo-1558981403-c5f9899a28bc?auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-attachment: fixed;
            font-family: 'Roboto', sans-serif;
            color: white;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .repair-card {
            background: rgba(20, 0, 0, 0.9);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 0 40px rgba(255, 0, 0, 0.2);
            border-top: 5px solid var(--primary-red);
            border-bottom: 1px solid var(--dark-red);
        }

        h2 {
            font-family: 'Orbitron', sans-serif;
            color: var(--primary-red);
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 30px;
            text-shadow: 0 0 10px rgba(255, 0, 0, 0.5);
        }

        .form-label {
            font-family: 'Orbitron', sans-serif;
            font-size: 0.75rem;
            color: #ff4757;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid #400;
            color: white !important;
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 15px;
            transition: 0.3s;
        }

        .form-control:focus, .form-select:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--primary-red);
            box-shadow: 0 0 15px rgba(255, 0, 0, 0.3);
            outline: none;
        }

        /* Menghilangkan background putih pada select option */
        .form-select option {
            background: #1a0000;
            color: white;
        }

        .btn-update {
            background: linear-gradient(45deg, var(--dark-red), var(--primary-red));
            color: white;
            font-family: 'Orbitron', sans-serif;
            font-weight: bold;
            border: none;
            padding: 15px;
            width: 100%;
            border-radius: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-top: 10px;
            transition: 0.3s;
        }

        .btn-update:hover {
            box-shadow: 0 0 25px var(--primary-red);
            transform: translateY(-2px);
            color: white;
        }

        .btn-cancel {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #7f8c8d;
            text-decoration: none;
            font-family: 'Orbitron', sans-serif;
            font-size: 0.75rem;
            transition: 0.3s;
        }

        .btn-cancel:hover {
            color: var(--primary-red);
        }

        /* Icon Styling */
        .bi-tools {
            filter: drop-shadow(0 0 5px var(--primary-red));
        }
    </style>
</head>
<body>

<div class="repair-card">
    <h2><i class="bi bi-tools me-2"></i>REPAIR DATA</h2>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger bg-dark text-danger border-danger small text-center"><?= $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div>
            <label class="form-label">Unit Model Name</label>
            <input type="text" name="nama_motor" class="form-control" value="<?= htmlspecialchars($data['nama_motor']); ?>" required>
        </div>

        <div class="row">
            <div class="col-md-6">
                <label class="form-label">Deployment Year</label>
                <input type="number" name="tahun_keluar" class="form-control" value="<?= htmlspecialchars($data['tahun_keluar']); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Class Type</label>
                <select name="jenis_tipe" class="form-select" required>
                    <option value="Sport" <?= $data['jenis_tipe'] == 'Sport' ? 'selected' : ''; ?>>Sport</option>
                    <option value="Matic" <?= $data['jenis_tipe'] == 'Matic' ? 'selected' : ''; ?>>Matic</option>
                    <option value="Cub" <?= $data['jenis_tipe'] == 'Cub' ? 'selected' : ''; ?>>Cub</option>
                    <option value="Electric" <?= $data['jenis_tipe'] == 'Electric' ? 'selected' : ''; ?>>Electric</option>
                </select>
            </div>
        </div>

        <div>
            <label class="form-label">Credits Value (IDR)</label>
            <input type="number" name="harga_motor" class="form-control" value="<?= htmlspecialchars($data['harga_motor']); ?>" required>
        </div>

        <button type="submit" name="update" class="btn btn-update">CALIBRATE UNIT (UPDATE)</button>
        
        <a href="jenis_motor.php" class="btn-cancel">
            <i class="bi bi-x-circle me-1"></i> ABORT MISSION (CANCEL)
        </a>
    </form>
</div>

</body>
</html>