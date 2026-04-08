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
    <title>Hangar Inventory - Jenis Motor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Roboto:wght@300;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #dcdde1; /* Abu-abu metalik pesawat */
            font-family: 'Roboto', sans-serif;
            padding: 40px;
        }

        .hangar-card {
            background: #f5f6fa;
            border-radius: 20px;
            border-left: 10px solid #2c3e50;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            padding: 30px;
            max-width: 1000px;
            margin: auto;
        }

        h2 {
            font-family: 'Orbitron', sans-serif;
            color: #2c3e50;
            letter-spacing: 2px;
            margin-bottom: 30px;
            border-bottom: 2px solid #3498db;
            display: inline-block;
            padding-bottom: 10px;
        }

        .table {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .table thead {
            background: #2c3e50;
            color: white;
        }

        .badge-tipe {
            background: #3498db;
            color: white;
            border-radius: 10px;
            padding: 5px 12px;
            font-size: 0.8rem;
        }

        .btn-action {
            border-radius: 10px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-add {
            background: #2c3e50;
            color: white;
            margin-bottom: 20px;
        }

        .btn-add:hover {
            background: #34495e;
            color: #3498db;
        }

        .back-link {
            text-decoration: none;
            color: #7f8c8d;
            font-weight: bold;
            display: block;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="hangar-card">
    <div class="d-flex justify-content-between align-items-center">
        <h2><i class="bi bi-airplane-engines me-2"></i>MOTO HANGAR STOCK</h2>
        <a href="dashboard.php" class="btn btn-outline-secondary btn-action">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
    </div>

    <p class="text-muted small">Status: Fleet Inventory Update Ready</p>

    <a href="tambah_motor.php" class="btn btn-add btn-action">
        <i class="bi bi-plus-circle me-2"></i>Add New Aircraft (Motor)
    </a>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="text-center">
                    <th>ID</th>
                    <th>Motor Model</th>
                    <th>Type</th>
                    <th>Release Year</th>
                    <th>Price (IDR)</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr class="text-center">
                    <td class="fw-bold text-muted">#<?= $row['id_motor']; ?></td>
                    <td class="fw-bold"><?= $row['nama_motor']; ?></td>
                    <td><span class="badge-tipe"><?= $row['jenis_tipe']; ?></span></td>
                    <td><?= $row['tahun_keluar']; ?></td>
                    <td class="text-success fw-bold">Rp <?= number_format($row['harga_motor'], 0, ',', '.'); ?></td>
                    <td>
                        <a href="edit_motor.php?id=<?= $row['id_motor']; ?>" class="btn btn-sm btn-warning btn-action">Edit</a>
                        <a href="hapus_motor.php?id=<?= $row['id_motor']; ?>" class="btn btn-sm btn-danger btn-action" onclick="return confirm('Scrap this unit?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <a href="logout.php" class="back-link"><i class="bi bi-box-arrow-left"></i> Logout (Land the Plane)</a>
</div>

</body>
</html>