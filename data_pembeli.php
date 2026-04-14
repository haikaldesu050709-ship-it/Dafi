<?php
// --- DETEKSI KERUSAKAN SISTEM ---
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

// Ambil Data dari Database
$query = "SELECT * FROM pembeli ORDER BY id_pembeli DESC";
$result = mysqli_query($conn, $query);

// Jika Query Gagal, Munculkan Pesan
if (!$result) {
    die("DATABASE ERROR: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Passenger Manifest - Red Squadron</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body {
            background: #0a0a0a;
            background: linear-gradient(rgba(0,0,0,0.8), rgba(139, 0, 0, 0.4)), url('https://images.unsplash.com/photo-1558981403-c5f9899a28bc?auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-attachment: fixed;
            color: white;
            font-family: 'Roboto', sans-serif;
            padding: 50px 20px;
        }

        .manifest-container {
            background: rgba(15, 0, 0, 0.9);
            border: 2px solid #8b0000;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 0 30px rgba(255, 0, 0, 0.2);
            max-width: 1100px;
            margin: auto;
        }

        h2 {
            font-family: 'Orbitron', sans-serif;
            color: #ff0000;
            text-transform: uppercase;
            text-shadow: 0 0 10px #ff0000;
            border-bottom: 2px solid #8b0000;
            padding-bottom: 15px;
        }

        .table {
            color: white;
            border-color: #400;
        }

        .table thead {
            background: #8b0000;
            color: white;
            text-transform: uppercase;
            font-size: 0.8rem;
        }

        .btn-red {
            background: #ff0000;
            color: white;
            border: none;
            font-family: 'Orbitron', sans-serif;
            transition: 0.3s;
        }

        .btn-red:hover {
            background: #fff;
            color: #ff0000;
            box-shadow: 0 0 15px #fff;
        }

        .id-text {
            color: #ff4757;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="manifest-container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Passenger Manifest</h2>
            <a href="dashboard.php" class="btn btn-outline-danger btn-sm">COCKPIT</a>
        </div>

        <a href="tambah_pembeli.php" class="btn btn-red mb-4">REGISTER NEW PILOT [+]</a>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr class="text-center">
                        <th>ID</th>
                        <th>NAME</th>
                        <th>CONTACT</th>
                        <th>ADDRESS</th>
                        <th>COMMAND</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr class="text-center">
                            <td class="id-text">#<?= $row['id_pembeli']; ?></td>
                            <td class="text-start"><?= htmlspecialchars($row['nama_pembeli']); ?></td>
                            <td><?= htmlspecialchars($row['no_telp']); ?></td>
                            <td class="text-start small"><?= htmlspecialchars($row['alamat']); ?></td>
                            <td>
                                <a href="edit_pembeli.php?id=<?= $row['id_pembeli']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="hapus_pembeli.php?id=<?= $row['id_pembeli']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Erase from database?')">Erase</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center p-5 text-muted">No flight logs found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>