<?php
include 'config.php';
session_start();

// Proteksi Login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Ambil jumlah transaksi per hari ini
$today = date('Y-m-d');
$query_today = "SELECT COUNT(*) as total FROM transaksi WHERE tgl_transaksi = '$today'";
$res_today = mysqli_query($conn, $query_today);
$data_today = mysqli_fetch_assoc($res_today);
$jumlah_transaksi = $data_today['total'];

// Ambil total seluruh transaksi untuk statistik tambahan
$query_all = "SELECT SUM(total_bayar) as total_duit FROM transaksi";
$res_all = mysqli_query($conn, $query_all);
$data_all = mysqli_fetch_assoc($res_all);
$total_pendapatan = $data_all['total_duit'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Command Center - Red Squadron</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Roboto:wght@300;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-red: #ff0000;
            --dark-red: #8b0000;
            --sidebar-bg: rgba(15, 0, 0, 0.95);
        }

        body {
            background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.9)), 
                        url('https://images.unsplash.com/photo-1558981403-c5f9899a28bc?auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-attachment: fixed;
            font-family: 'Roboto', sans-serif;
            color: white;
            margin: 0;
            overflow-x: hidden;
        }

        /* --- SIDEBAR STYLE --- */
        .sidebar {
            height: 100vh;
            width: 260px;
            position: fixed;
            left: 0;
            top: 0;
            background: var(--sidebar-bg);
            border-right: 2px solid var(--dark-red);
            padding-top: 20px;
            transition: 0.3s;
            z-index: 100;
        }

        .sidebar-header {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid var(--dark-red);
            margin-bottom: 20px;
        }

        .sidebar-header h3 {
            font-family: 'Orbitron', sans-serif;
            color: var(--primary-red);
            font-size: 1.2rem;
            text-shadow: 0 0 10px var(--primary-red);
        }

        .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 15px 25px;
            display: flex;
            align-items: center;
            font-family: 'Orbitron', sans-serif;
            font-size: 0.85rem;
            transition: 0.3s;
            border-left: 4px solid transparent;
        }

        .nav-link i { font-size: 1.2rem; margin-right: 15px; }

        .nav-link:hover, .nav-link.active {
            color: white;
            background: rgba(255, 0, 0, 0.1);
            border-left: 4px solid var(--primary-red);
        }

        /* --- MAIN CONTENT --- */
        .main-content {
            margin-left: 260px;
            padding: 40px;
        }

        .glass-card {
            background: rgba(20, 0, 0, 0.8);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid var(--dark-red);
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .stat-card {
            border-left: 5px solid var(--primary-red);
            transition: 0.3s;
        }

        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 0 20px var(--dark-red); }

        .stat-value {
            font-family: 'Orbitron', sans-serif;
            font-size: 3rem;
            color: var(--primary-red);
            text-shadow: 0 0 15px var(--primary-red);
        }

        /* Radar Effect Decoration */
        .radar-box {
            width: 100px; height: 100px;
            border: 2px solid var(--primary-red);
            border-radius: 50%;
            margin: 20px auto;
            position: relative;
            opacity: 0.5;
        }
        .radar-box::after {
            content: "";
            width: 100%; height: 2px;
            background: var(--primary-red);
            position: absolute; top: 50%;
            animation: rotateRadar 3s linear infinite;
        }
        @keyframes rotateRadar { to { transform: rotate(360deg); } }

        .logout-btn {
            position: absolute;
            bottom: 20px;
            width: 100%;
            padding: 0 20px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        <h3>RED SQUADRON</h3>
        <p class="small text-muted">Active Pilot: <?= $_SESSION['username']; ?></p>
    </div>
    
    <nav>
        <a href="dashboard.php" class="nav-link active">
            <i class="bi bi-speedometer2"></i> DASHBOARD
        </a>
        <a href="jenis_motor.php" class="nav-link">
            <i class="bi bi-bicycle"></i> JENIS MOTOR
        </a>
        <a href="data_pembeli.php" class="nav-link">
            <i class="bi bi-people"></i> DATA PEMBELI
        </a>
        <a href="data_transaksi.php" class="nav-link">
            <i class="bi bi-receipt-cutoff"></i> TRANSAKSI
        </a>
    </nav>

    <div class="logout-btn">
        <a href="logout.php" class="btn btn-outline-danger w-100 btn-sm">
            <i class="bi bi-power"></i> LOGOUT SYSTEM
        </a>
    </div>
</div>

<div class="main-content">
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <h2 style="font-family: 'Orbitron'; letter-spacing: 2px;">COMMAND CENTER</h2>
                <hr style="border-color: var(--dark-red); opacity: 0.5;">
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-xl-4">
                <div class="glass-card stat-card">
                    <h5 class="text-uppercase small fw-bold">Daily Missions (Today)</h5>
                    <div class="d-flex align-items-center justify-content-between mt-3">
                        <div class="stat-value"><?= $jumlah_transaksi; ?></div>
                        <i class="bi bi-graph-up-arrow text-danger fs-1"></i>
                    </div>
                    <p class="text-muted mb-0">Total unit terjual hari ini</p>
                </div>
            </div>

            <div class="col-md-6 col-xl-4">
                <div class="glass-card stat-card" style="border-left-color: #2ecc71;">
                    <h5 class="text-uppercase small fw-bold">Total Credit (Revenue)</h5>
                    <div class="d-flex align-items-center justify-content-between mt-3">
                        <div class="stat-value" style="color: #2ecc71; text-shadow: 0 0 15px #2ecc71; font-size: 1.8rem;">
                            Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?>
                        </div>
                    </div>
                    <p class="text-muted mb-0">Akumulasi seluruh penjualan</p>
                </div>
            </div>

            <div class="col-md-12 col-xl-4">
                <div class="glass-card text-center">
                    <h5 class="text-uppercase small fw-bold">Airspace Scanner</h5>
                    <div class="radar-box"></div>
                    <p class="small text-danger fw-bold mb-0">SYSTEM SECURE</p>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="glass-card" style="border-left: 8px solid var(--primary-red);">
                    <h4>Welcome back, Kapten <?= $_SESSION['username']; ?>!</h4>
                    <p class="mb-0 text-muted">Semua sistem Aero Sales Pro dalam kondisi optimal. Gunakan navigasi di sebelah kiri untuk mengelola unit motor, data pembeli, atau melihat riwayat log misi.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>