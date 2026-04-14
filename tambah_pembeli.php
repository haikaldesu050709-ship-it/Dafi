<?php
// --- SENSOR DETEKSI ERROR ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'config.php';
session_start();

// Proteksi Sesi
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$status_msg = "";

// --- PROSES INPUT DATA ---
if (isset($_POST['submit'])) {
    $nama   = mysqli_real_escape_string($conn, $_POST['nama_pembeli']);
    $telp   = mysqli_real_escape_string($conn, $_POST['no_telp']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    if (!empty($nama)) {
        $query = "INSERT INTO pembeli (nama_pembeli, no_telp, alamat) VALUES ('$nama', '$telp', '$alamat')";
        if (mysqli_query($conn, $query)) {
            header("Location: data_pembeli.php?status=success");
            exit();
        } else {
            $status_msg = "FAILED: " . mysqli_error($conn);
        }
    } else {
        $status_msg = "WARNING: Pilot Name cannot be empty!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Pilot - Red Squadron</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body {
            background: #0a0a0a;
            background: linear-gradient(rgba(0,0,0,0.8), rgba(139, 0, 0, 0.4)), 
                        url('https://images.unsplash.com/photo-1558981403-c5f9899a28bc?auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-attachment: fixed;
            color: white;
            font-family: 'Roboto', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
        }

        .form-container {
            background: rgba(15, 0, 0, 0.95);
            border: 2px solid #8b0000;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 0 30px rgba(255, 0, 0, 0.3);
            max-width: 500px;
            width: 100%;
            margin: auto;
            position: relative;
        }

        h2 {
            font-family: 'Orbitron', sans-serif;
            color: #ff0000;
            text-align: center;
            text-transform: uppercase;
            text-shadow: 0 0 10px #ff0000;
            margin-bottom: 30px;
        }

        .form-label {
            color: #ff4757;
            font-weight: bold;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid #400;
            color: white;
            border-radius: 8px;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: #ff0000;
            color: white;
            box-shadow: 0 0 10px rgba(255, 0, 0, 0.5);
        }

        .btn-red {
            background: #ff0000;
            color: white;
            border: none;
            font-family: 'Orbitron', sans-serif;
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            transition: 0.3s;
        }

        .btn-red:hover {
            background: #fff;
            color: #ff0000;
            box-shadow: 0 0 20px #fff;
        }

        .btn-back {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #aaa;
            text-decoration: none;
            font-size: 0.8rem;
        }

        .btn-back:hover { color: #ff0000; }

        .radar-mini {
            width: 40px; height: 40px;
            border: 2px solid #ff0000;
            border-radius: 50%;
            position: absolute;
            top: 20px; right: 20px;
            opacity: 0.5;
        }
        .radar-mini::after {
            content: "";
            width: 100%; height: 2px;
            background: #ff0000;
            position: absolute; top: 50%;
            animation: spin 3s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>
</head>
<body>

<div class="container">
    <div class="form-container">
        <div class="radar-mini"></div>
        <h2>Register Pilot</h2>

        <?php if ($status_msg != ""): ?>
            <div class="alert alert-danger bg-dark text-danger border-danger small">
                <?= $status_msg; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label">Full Name / Callsign</label>
                <input type="text" name="nama_pembeli" class="form-control" placeholder="Input pilot name..." required>
            </div>
            <div class="mb-3">
                <label class="form-label">Contact Number</label>
                <input type="text" name="no_telp" class="form-control" placeholder="Ex: 0812xxx">
            </div>
            <div class="mb-3">
                <label class="form-label">Base Address</label>
                <textarea name="alamat" class="form-control" rows="3" placeholder="Input hangar address..."></textarea>
            </div>
            
            <button type="submit" name="submit" class="btn btn-red">ENGAGE DATA [+]</button>
            <a href="data_pembeli.php" class="btn-back">Abort and Return to Manifest</a>
        </form>
    </div>
</div>

</body>
</html>