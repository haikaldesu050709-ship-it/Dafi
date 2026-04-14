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

// --- PROSES INPUT TRANSAKSI (CREATE) ---
if (isset($_POST['tambah_misi'])) {
    $id_motor   = mysqli_real_escape_string($conn, $_POST['id_motor']);
    $id_pembeli = mysqli_real_escape_string($conn, $_POST['id_pembeli']);
    $tgl        = mysqli_real_escape_string($conn, $_POST['tgl_transaksi']);

    // Ambil harga motor dari tabel motor
    $query_harga = mysqli_query($conn, "SELECT harga_motor FROM motor WHERE id_motor = '$id_motor'");
    $data_harga  = mysqli_fetch_assoc($query_harga);
    $total_bayar = $data_harga['harga_motor'];

    $insert = mysqli_query($conn, "INSERT INTO transaksi (id_motor, id_pembeli, tgl_transaksi, total_bayar) 
                                   VALUES ('$id_motor', '$id_pembeli', '$tgl', '$total_bayar')");
    
    if ($insert) {
        $status_msg = "SUCCESS: Mission logged!";
    } else {
        $status_msg = "FAILED: " . mysqli_error($conn);
    }
}

// --- PROSES HAPUS (DELETE) ---
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM transaksi WHERE id_transaksi = '$id_hapus'");
    header("Location: data_transaksi.php");
}

// Ambil data untuk Form & Tabel
$motor_list   = mysqli_query($conn, "SELECT * FROM motor");
$pembeli_list = mysqli_query($conn, "SELECT * FROM pembeli");
$misi_logs    = mysqli_query($conn, "SELECT transaksi.*, motor.nama_motor, pembeli.nama_pembeli 
                                     FROM transaksi 
                                     JOIN motor ON transaksi.id_motor = motor.id_motor 
                                     JOIN pembeli ON transaksi.id_pembeli = pembeli.id_pembeli 
                                     ORDER BY id_transaksi DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Mission Logs - Red Squadron</title>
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
            padding: 40px 20px;
        }

        .glass-panel {
            background: rgba(15, 0, 0, 0.9);
            border: 2px solid #8b0000;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 0 30px rgba(255, 0, 0, 0.2);
        }

        h2, h4 { font-family: 'Orbitron', sans-serif; color: #ff0000; text-transform: uppercase; }

        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid #400;
            color: white;
        }

        .form-control:focus, .form-select:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: #ff0000;
            color: white;
            box-shadow: 0 0 10px #f00;
        }

        .btn-red {
            background: #ff0000; color: white; border: none; font-family: 'Orbitron';
        }

        .btn-red:hover { background: white; color: #ff0000; box-shadow: 0 0 20px #fff; }

        .table { color: white; border-color: #400; }
        .table thead { background: #8b0000; font-family: 'Orbitron'; font-size: 0.75rem; }

        .radar-box {
            width: 40px; height: 40px; border: 2px solid #ff0000; border-radius: 50%;
            position: relative; opacity: 0.5;
        }
        .radar-box::after {
            content: ""; width: 100%; height: 2px; background: #ff0000;
            position: absolute; top: 50%; animation: spin 3s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="glass-panel">
                <div class="d-flex justify-content-between">
                    <h4>New Mission</h4>
                    <div class="radar-box"></div>
                </div>
                <hr class="border-danger">
                
                <?php if ($status_msg != ""): ?>
                    <div class="alert alert-danger bg-dark text-danger border-danger small"><?= $status_msg; ?></div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="text-danger small fw-bold">SELECT UNIT (MOTOR)</label>
                        <select name="id_motor" class="form-select" required>
                            <option value="">-- Select Unit --</option>
                            <?php while($m = mysqli_fetch_assoc($motor_list)): ?>
                                <option value="<?= $m['id_motor']; ?>"><?= $m['nama_motor']; ?> - Rp<?= number_format($m['harga_motor']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="text-danger small fw-bold">SELECT PILOT (BUYER)</label>
                        <select name="id_pembeli" class="form-select" required>
                            <option value="">-- Select Pilot --</option>
                            <?php while($p = mysqli_fetch_assoc($pembeli_list)): ?>
                                <option value="<?= $p['id_pembeli']; ?>"><?= $p['nama_pembeli']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="text-danger small fw-bold">MISSION DATE</label>
                        <input type="date" name="tgl_transaksi" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                    </div>
                    <button type="submit" name="tambah_misi" class="btn btn-red w-100 p-2 mt-2">ENGAGE TRANSACTION [+]</button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="glass-panel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2>Mission Logs</h2>
                    <a href="dashboard.php" class="btn btn-outline-danger btn-sm">COCKPIT</a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr class="text-center">
                                <th>DATE</th>
                                <th>UNIT</th>
                                <th>PILOT</th>
                                <th>CREDIT</th>
                                <th>CMD</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($misi_logs)): ?>
                            <tr class="text-center">
                                <td class="small"><?= $row['tgl_transaksi']; ?></td>
                                <td class="fw-bold text-danger text-start"><?= $row['nama_motor']; ?></td>
                                <td class="text-start"><?= $row['nama_pembeli']; ?></td>
                                <td class="text-warning fw-bold">Rp<?= number_format($row['total_bayar']); ?></td>
                                <td>
                                    <a href="?hapus=<?= $row['id_transaksi']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Erase this log?')">Erase</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>