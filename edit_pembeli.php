<?php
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
    echo "Data penumpang tidak ditemukan!";
    exit();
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
        $error = "Gagal memperbarui manifest penumpang!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Passenger - Aero Moto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Roboto:wght@300;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #dcdde1;
            font-family: 'Roboto', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .edit-card {
            background: #f5f6fa;
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            border-right: 8px solid #2ecc71; /* Aksen hijau untuk edit sukses */
        }

        h2 {
            font-family: 'Orbitron', sans-serif;
            color: #2c3e50;
            text-align: center;
            font-weight: 700;
            margin-bottom: 30px;
        }

        .form-label {
            font-weight: bold;
            color: #7f8c8d;
            font-size: 0.8rem;
            text-transform: uppercase;
        }

        .form-control {
            border-radius: 10px;
            border: 2px solid #dcdde1;
            padding: 12px;
            margin-bottom: 15px;
        }

        .btn-update {
            background: #2c3e50;
            color: white;
            border-radius: 10px;
            padding: 12px;
            width: 100%;
            font-weight: bold;
            border: none;
            transition: 0.3s;
        }

        .btn-update:hover {
            background: #2ecc71;
            transform: translateY(-2px);
        }

        .btn-back {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #7f8c8d;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="edit-card">
    <h2><i class="bi bi-person-gear me-2"></i>EDIT PASSENGER</h2>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger small"><?= $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div>
            <label class="form-label">Full Name</label>
            <input type="text" name="nama_pembeli" class="form-control" value="<?= $data['nama_pembeli']; ?>" required>
        </div>

        <div>
            <label class="form-label">Contact Number</label>
            <input type="text" name="no_telp" class="form-control" value="<?= $data['no_telp']; ?>" required>
        </div>

        <div>
            <label class="form-label">Residential Address</label>
            <textarea name="alamat" class="form-control" rows="3" required="<?= $data['alamat']; ?>"><?= $data['alamat']; ?></textarea>
        </div>

        <button type="submit" name="update" class="btn btn-update mt-2">UPDATE MANIFEST</button>
        
        <a href="data_pembeli.php" class="btn-back small">
            <i class="bi bi-arrow-left"></i> Back to Manifest
        </a>
    </form>
</div>

</body>
</html>