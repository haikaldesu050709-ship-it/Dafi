<?php
// --- SENSOR DETEKSI ERROR ---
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

// 1. Ambil ID Pembeli dari URL
if (!isset($_GET['id'])) {
    header("Location: data_pembeli.php");
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// 2. Ambil data pembeli lama
$query = mysqli_query($conn, "SELECT * FROM pembeli WHERE id_pembeli = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data penumpang tidak ditemukan! <a href='data_pembeli.php'>Kembali</a>");
}

// 3. Proses Update Data
if (isset($_POST['update'])) {
    $nama   = mysqli_real_escape_string($conn, $_POST['nama_pembeli']);
    $telp   = mysqli_real_escape_string($conn, $_POST['no_telp']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    $sql_update = "UPDATE pembeli SET 
                   nama_pembeli = '$nama', 
                   no_telp = '$telp', 
                   alamat = '$alamat' 
                   WHERE id_pembeli = '$id'";

    if (mysqli_query($conn, $sql_update)) {
        header("Location: data_pembeli.php?status=success");
        exit();
    } else {
        $error = "FAILED TO UPDATE PILOT MANIFEST: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Manifest - Red Squadron</title>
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

        .edit-card {
            background: rgba(20, 0, 0, 0.9);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 0 40px rgba(255, 0, 0, 0.2);
            border-left: 5px solid var(--primary-red);
            border-right: 1px solid var(--dark-red);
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

        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid #400;
            color: white !important;
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 15px;
            transition: 0.3s;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--primary-red);
            box-shadow: 0 0 15px rgba(255, 0, 0, 0.3);
            outline: none;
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

        .btn-back {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #7f8c8d;
            text-decoration: none;
            font-family: 'Orbitron', sans-serif;
            font-size: 0.75rem;
            transition: 0.3s;
        }

        .btn-back:hover {
            color: var(--primary-red);
        }
    </style>
</head>
<body>

<div class="edit-card">
    <h2><i class="bi bi-person-gear me-2"></i>EDIT MANIFEST</h2>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger bg-dark text-danger border-danger small text-center"><?= $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div>
            <label class="form-label">Pilot Full Name</label>
            <input type="text" name="nama_pembeli" class="form-control" value="<?= htmlspecialchars($data['nama_pembeli']); ?>" required>
        </div>

        <div>
            <label class="form-label">Comms Number (Telp)</label>
            <input type="text" name="no_telp" class="form-control" value="<?= htmlspecialchars($data['no_telp']); ?>" required>
        </div>

        <div>
            <label class="form-label">Base Location (Address)</label>
            <textarea name="alamat" class="form-control" rows="3" required><?= htmlspecialchars($data['alamat']); ?></textarea>
        </div>

        <button type="submit" name="update" class="btn btn-update">UPDATE MANIFEST</button>
        
        <a href="data_pembeli.php" class="btn-back">
            <i class="bi bi-arrow-left me-1"></i> BACK TO MANIFEST LIST
        </a>
    </form>
</div>

</body>
</html>