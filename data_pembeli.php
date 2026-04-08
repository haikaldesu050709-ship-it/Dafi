<?php
include 'config.php';
session_start();

// Proteksi Login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Ambil data pembeli
$query = "SELECT * FROM pembeli ORDER BY id_pembeli DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Passenger List - Aero Moto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Roboto:wght@300;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #dcdde1;
            font-family: 'Roboto', sans-serif;
            padding: 40px;
        }

        .passenger-card {
            background: #f5f6fa;
            border-radius: 20px;
            border-left: 10px solid #2c3e50;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            padding: 30px;
            max-width: 1100px;
            margin: auto;
        }

        h2 {
            font-family: 'Orbitron', sans-serif;
            color: #2c3e50;
            letter-spacing: 2px;
            border-bottom: 2px solid #3498db;
            display: inline-block;
            padding-bottom: 10px;
        }

        .table {
            background: white;
            border-radius: 15px;
            overflow: hidden;
        }

        .table thead {
            background: #2c3e50;
            color: white;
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
    </style>
</head>
<body>

<div class="passenger-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-people-fill me-2"></i>PASSENGER MANIFEST</h2>
        <a href="dashboard.php" class="btn btn-outline-secondary btn-action">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
    </div>

    <a href="tambah_pembeli.php" class="btn btn-add btn-action">
        <i class="bi bi-person-plus-fill me-2"></i>Register New Passenger
    </a>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="text-center">
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Contact Number</th>
                    <th>Address</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr class="text-center">
                    <td class="fw-bold text-muted">#<?= $row['id_pembeli']; ?></td>
                    <td class="fw-bold text-start ps-4"><?= $row['nama_pembeli']; ?></td>
                    <td><i class="bi bi-telephone me-2"></i><?= $row['no_telp']; ?></td>
                    <td class="text-start"><?= $row['alamat']; ?></td>
                    <td>
                        <a href="edit_pembeli.php?id=<?= $row['id_pembeli']; ?>" class="btn btn-sm btn-warning btn-action">Edit</a>
                        <a href="hapus_pembeli.php?id=<?= $row['id_pembeli']; ?>" class="btn btn-sm btn-danger btn-action" onclick="return confirm('Remove this passenger from manifest?')">Remove</a>
                    </td>
                </tr>
                <?php endwhile; ?>
                
                <?php if(mysqli_num_rows($result) == 0): ?>
                <tr>
                    <td colspan="5" class="text-center p-4">No passengers registered in this flight.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>