<?php
include 'config.php';
session_start();

// Proteksi Login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Ambil data motor dari hangar (database)
$query = "SELECT * FROM motor ORDER BY id_motor DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hangar Inventory - Red Squadron</title>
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
            padding: 40px 20px;
        }

        .hangar-card {
            background: rgba(20, 0, 0, 0.85);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            border-left: 10px solid var(--primary-red);
            border-right: 2px solid var(--dark-red);
            box-shadow: 0 0 40px rgba(0,0,0,0.8);
            padding: 40px;
            max-width: 1100px;
            margin: auto;
            position: relative;
            z-index: 2;
        }

        h2 {
            font-family: 'Orbitron', sans-serif;
            color: var(--primary-red);
            letter-spacing: 3px;
            text-shadow: 0 0 15px rgba(255, 0, 0, 0.6);
            border-bottom: 2px solid var(--dark-red);
            padding-bottom: 15px;
            text-transform: uppercase;
        }

        .table {
            color: white;
            border-color: rgba(139, 0, 0, 0.3);
            margin-top: 20px;
        }

        .table thead {
            background: rgba(139, 0, 0, 0.6);
            font-family: 'Orbitron', sans-serif;
            color: #ff4757;
            text-transform: uppercase;
            font-size: 0.85rem;
        }

        .table tbody tr {
            transition: 0.3s;
            border-bottom: 1px solid rgba(139, 0, 0, 0.2);
        }

        .table tbody tr:hover {
            background: rgba(255, 0, 0, 0.1);
        }

        .badge-tipe {
            background: var(--dark-red);
            color: white;
            border: 1px solid var(--primary-red);
            border-radius: 5px;
            padding: 5px 12px;
            font-family: 'Orbitron', sans-serif;
            font-size: 0.7rem;
        }

        .btn-action {
            border-radius: 8px;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 0.75rem;
            transition: 0.3s;
            font-family: 'Orbitron', sans-serif;
        }

        .btn-add {
            background: linear-gradient(45deg, var(--dark-red), var(--primary-red));
            color: white;
            border: none;
            padding: 12px 25px;
            box-shadow: 0 0 15px rgba(255, 0, 0, 0.4);
        }

        .btn-add:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 25px var(--primary-red);
            color: white;
        }

        .btn-dashboard {
            border: 1px solid var(--primary-red);
            color: var(--primary-red);
            text-decoration: none;
        }

        .btn-dashboard:hover {
            background: var(--primary-red);
            color: white;
        }

        .price-text {
            color: #2ecc71; /* Hijau neon untuk harga agar kontras */
            text-shadow: 0 0 5px rgba(46, 204, 113, 0.4);
        }

        .logout-link {
            color: #7f8c8d;
            font-family: 'Orbitron', sans-serif;
            font-size: 0.8rem;
            text-decoration: none;
            transition: 0.3s;
        }

        .logout-link:hover {
            color: var(--primary-red);
            text-shadow: 0 0 10px var(--primary-red);
        }
    </style>
</head>
<body>

<div class="hangar-card">
    <div class="d-flex justify-content-between align-items-center">
        <h2><i class="bi bi-bicycle me-3"></i>UNIT INVENTORY</h2>
        <a href="dashboard.php" class="btn btn-dashboard btn-action">
            <i class="bi bi-speedometer2 me-2"></i> Cockpit
        </a>
    </div>

    <p class="text-danger small fw-bold mt-2">SYSTEM STATUS: ALL UNITS ARMED & READY</p>

    <a href="tambah_motor.php" class="btn btn-add btn-action mt-3">
        <i class="bi bi-plus-lg me-2"></i>Deploy New Unit
    </a>

    <div class="table-responsive mt-4">
        <table class="table align-middle">
            <thead>
                <tr class="text-center">
                    <th>ID</th>
                    <th>Model Name</th>
                    <th>Type Class</th>
                    <th>Year</th>
                    <th>Price</th>
                    <th>Command</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr class="text-center">
                    <td class="text-danger fw-bold" style="font-family: 'Orbitron';">#<?= $row['id_motor']; ?></td>
                    <td class="fw-bold fs-5"><?= $row['nama_motor']; ?></td>
                    <td><span class="badge-tipe"><?= $row['jenis_tipe']; ?></span></td>
                    <td><?= $row['tahun_keluar']; ?></td>
                    <td class="price-text fw-bold">Rp <?= number_format($row['harga_motor'], 0, ',', '.'); ?></td>
                    <td>
                        <div class="btn-group">
                            <a href="edit_motor.php?id=<?= $row['id_motor']; ?>" class="btn btn-sm btn-outline-warning btn-action">Modify</a>
                            <a href="hapus_motor.php?id=<?= $row['id_motor']; ?>" class="btn btn-sm btn-outline-danger btn-action ms-2" onclick="return confirm('Erase this unit from memory?')">Scrap</a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-4 pt-3 border-top border-secondary">
        <a href="logout.php" class="logout-link">
            <i class="bi bi-power me-2"></i> Terminate Session (Logout)
        </a>
    </div>
</div>

</body>
</html>