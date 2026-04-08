<?php
include 'config.php';
session_start();

// Proteksi: Jika belum login, tendang ke login.php
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Ambil data statistik untuk Dashboard
// 1. Jumlah Transaksi Hari Ini
$tanggal_hari_ini = date('Y-m-d');
$query_today = mysqli_query($conn, "SELECT COUNT(*) as total FROM transaksi WHERE DATE(tgl_transaksi) = '$tanggal_hari_ini'");
$data_today = mysqli_fetch_assoc($query_today);

// 2. Total Jenis Motor
$query_motor = mysqli_query($conn, "SELECT COUNT(*) as total FROM motor");
$data_motor = mysqli_fetch_assoc($query_motor);

// 3. Total Pembeli
$query_pembeli = mysqli_query($conn, "SELECT COUNT(*) as total FROM pembeli");
$data_pembeli = mysqli_fetch_assoc($query_pembeli);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Deck - Dashboard Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Roboto:wght@300;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --plane-white: #f5f6fa;
            --cockpit-grey: #2c3e50;
            --sky-blue: #3498db;
            --metal-grey: #7f8c8d;
        }

        body {
            background-color: #dcdde1;
            font-family: 'Roboto', sans-serif;
            margin: 0;
            display: flex;
        }

        /* Sidebar Style - Navigasi Pesawat */
        .sidebar {
            width: 260px;
            height: 100vh;
            background: var(--cockpit-grey);
            color: white;
            position: fixed;
            padding-top: 20px;
            border-right: 5px solid var(--metal-grey);
        }

        .sidebar-header {
            text-align: center;
            padding: 20px;
            font-family: 'Orbitron', sans-serif;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .nav-link {
            color: var(--plane-white);
            padding: 15px 25px;
            display: flex;
            align-items: center;
            transition: 0.3s;
            text-decoration: none;
            font-weight: 500;
            border-left: 4px solid transparent;
        }

        .nav-link i { margin-right: 15px; font-size: 1.2rem; }

        .nav-link:hover, .nav-link.active {
            background: rgba(52, 152, 219, 0.2);
            border-left: 4px solid var(--sky-blue);
            color: var(--sky-blue);
        }

        .logout-btn {
            position: absolute;
            bottom: 0;
            width: 100%;
            background: #c0392b;
            padding: 15px;
            text-align: center;
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            width: 100%;
            padding: 40px;
        }

        .top-bar {
            background: var(--plane-white);
            padding: 15px 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .welcome-text h4 { font-family: 'Orbitron', sans-serif; margin: 0; color: var(--cockpit-grey); }

        /* Dashboard Cards ala Instrumen Pesawat */
        .stat-card {
            background: var(--plane-white);
            border-radius: 20px;
            padding: 25px;
            border-bottom: 5px solid var(--sky-blue);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            transition: 0.3s;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover { transform: translateY(-5px); }

        .stat-card i {
            position: absolute;
            right: -10px;
            bottom: -10px;
            font-size: 5rem;
            color: rgba(52, 152, 219, 0.1);
        }

        .stat-label { color: var(--metal-grey); font-weight: bold; text-transform: uppercase; font-size: 0.8rem; }
        .stat-value { font-family: 'Orbitron', sans-serif; font-size: 2rem; color: var(--cockpit-grey); }

        .badge-today {
            background: #27ae60;
            color: white;
            padding: 5px 12px;
            border-radius: 10px;
            font-size: 0.7rem;
            vertical-align: middle;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header">
            <h4>✈ AERO MOTO</h4>
            <small style="font-size: 0.6rem; opacity: 0.6;">FLIGHT CONTROL SYSTEM</small>
        </div>
        <nav class="mt-4">
            <a href="dashboard.php" class="nav-link active">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="jenis_motor.php" class="nav-link">
                <i class="bi bi-motorcycle"></i> Jenis Motor
            </a>
            <a href="data_pembeli.php" class="nav-link">
                <i class="bi bi-people"></i> Data Pembeli
            </a>
            <a href="transaksi.php" class="nav-link">
                <i class="bi bi-cash-stack"></i> Transaksi
            </a>
        </nav>
        <a href="logout.php" class="logout-btn" onclick="return confirm('Apakah anda ingin mendarat (Logout)?')">
            <i class="bi bi-box-arrow-right"></i> LOGOUT
        </a>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <div class="welcome-text">
                <h4>COMMANDER DASHBOARD</h4>
                <p class="text-muted small mb-0">Status: <span class="text-success">● Ready to Fly</span> | Unit: Motor Sales Division</p>
            </div>
            <div class="user-profile">
                <span class="fw-bold">Pilot: <?= $_SESSION['username']; ?></span>
                <i class="bi bi-person-circle ms-2 fs-4"></i>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-label">Daily Flights (Transaksi Hari Ini)</div>
                    <div class="stat-value">
                        <?= $data_today['total']; ?> 
                        <span class="badge-today">Live</span>
                    </div>
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card" style="border-bottom-color: var(--metal-grey);">
                    <div class="stat-label">Hangar Stock (Jenis Motor)</div>
                    <div class="stat-value"><?= $data_motor['total']; ?></div>
                    <i class="bi bi-archive"></i>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card" style="border-bottom-color: #f39c12;">
                    <div class="stat-label">Registered Passenger (Pembeli)</div>
                    <div class="stat-value"><?= $data_pembeli['total']; ?></div>
                    <i class="bi bi-person-check"></i>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-12">
                <div class="stat-card" style="border-bottom: none; border-left: 5px solid var(--sky-blue);">
                    <h5 class="fw-bold mb-3"><i class="bi bi-info-circle me-2"></i>Flight Status Information</h5>
                    <p>Selamat datang di sistem kendali penjualan <strong>Aero Moto</strong>. Gunakan navigasi di sebelah kiri untuk mengelola armada motor, data pembeli, dan rekaman transaksi penjualan.</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>