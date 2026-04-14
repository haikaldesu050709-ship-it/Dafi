<?php
// --- SENSOR DETEKSI ERROR ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'config.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$status_msg = "";
$show_success = false;

// Cek jika ada parameter status dari URL (setelah redirect)
if (isset($_GET['status']) && $_GET['status'] == 'success') {
    $show_success = true;
}

// --- PROSES INPUT MISI BARU ---
if (isset($_POST['tambah_misi'])) {
    $id_motor   = mysqli_real_escape_string($conn, $_POST['id_motor']);
    $id_pembeli = mysqli_real_escape_string($conn, $_POST['id_pembeli']);
    $tgl        = mysqli_real_escape_string($conn, $_POST['tgl_transaksi']);

    $query_harga = mysqli_query($conn, "SELECT harga_motor FROM motor WHERE id_motor = '$id_motor'");
    $data_harga  = mysqli_fetch_assoc($query_harga);
    
    if ($data_harga) {
        $total_bayar = $data_harga['harga_motor'];
        $insert = mysqli_query($conn, "INSERT INTO transaksi (id_motor, id_pembeli, tgl_transaksi, total_bayar) 
                                       VALUES ('$id_motor', '$id_pembeli', '$tgl', '$total_bayar')");
        
        if ($insert) {
            // Redirect dengan parameter status untuk memicu SweetAlert
            header("Location: data_transaksi.php?status=success");
            exit();
        } else {
            $status_msg = "FAILED: " . mysqli_error($conn);
        }
    } else {
        $status_msg = "ERROR: Motor unit not found!";
    }
}

// --- PROSES PENGHAPUSAN LOG ---
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM transaksi WHERE id_transaksi = '$id_hapus'");
    header("Location: data_transaksi.php?status=deleted");
    exit();
}

// Ambil Data
$motor_list   = mysqli_query($conn, "SELECT * FROM motor ORDER BY nama_motor ASC");
$pembeli_list = mysqli_query($conn, "SELECT * FROM pembeli ORDER BY nama_pembeli ASC");
$misi_logs    = mysqli_query($conn, "SELECT transaksi.*, motor.nama_motor, pembeli.nama_pembeli 
                                     FROM transaksi 
                                     JOIN motor ON transaksi.id_motor = motor.id_motor 
                                     JOIN pembeli ON transaksi.id_pembeli = pembeli.id_pembeli 
                                     ORDER BY transaksi.id_transaksi DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mission Logs - Red Squadron</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-dark@4/dark.css" rel="stylesheet">
    
    <style>
        body {
            background: #0a0a0a;
            background: linear-gradient(rgba(0,0,0,0.85), rgba(139, 0, 0, 0.4)), 
                        url('https://images.unsplash.com/photo-1558981403-c5f9899a28bc?auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-attachment: fixed;
            color: white;
            font-family: 'Roboto', sans-serif;
            padding: 30px 15px;
        }

        .glass-panel {
            background: rgba(15, 0, 0, 0.9);
            border: 2px solid #8b0000;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 0 30px rgba(255, 0, 0, 0.2);
            height: 100%;
        }

        h2, h4 { 
            font-family: 'Orbitron', sans-serif; 
            color: #ff0000; 
            text-transform: uppercase; 
            letter-spacing: 2px;
            text-shadow: 0 0 10px #ff0000;
        }

        .form-label { color: #ff4757; font-weight: bold; font-size: 0.75rem; letter-spacing: 1px; }

        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid #400;
            color: white;
            transition: 0.3s;
        }

        .form-control:focus, .form-select:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: #ff0000;
            color: white;
            box-shadow: 0 0 15px rgba(255, 0, 0, 0.4);
        }

        .btn-red {
            background: #ff0000;
            color: white;
            border: none;
            font-family: 'Orbitron', sans-serif;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-red:hover {
            background: white;
            color: #ff0000;
            box-shadow: 0 0 20px #fff;
            transform: translateY(-2px);
        }

        .table { color: white; border-color: #400; font-size: 0.9rem; }
        .table thead { background: #8b0000; color: white; font-family: 'Orbitron'; font-size: 0.7rem; }
        .table tbody tr:hover { background: rgba(255, 0, 0, 0.1); }

        .radar-box {
            width: 45px; height: 45px;
            border: 2px solid #ff0000;
            border-radius: 50%;
            position: relative;
            opacity: 0.6;
        }
        .radar-box::after {
            content: "";
            width: 100%; height: 2px;
            background: #ff0000;
            position: absolute; top: 50%;
            animation: radar-spin 3s linear infinite;
        }
        @keyframes radar-spin { to { transform: rotate(360deg); } }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="glass-panel">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4>Add Mission</h4>
                    <div class="radar-box"></div>
                </div>

                <?php if ($status_msg != ""): ?>
                    <div class="alert alert-danger bg-dark text-danger border-danger small"><?= $status_msg; ?></div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label">SELECT UNIT (MOTOR)</label>
                        <select name="id_motor" class="form-select" required>
                            <option value="">-- Detection Search --</option>
                            <?php while($m = mysqli_fetch_assoc($motor_list)): ?>
                                <option value="<?= $m['id_motor']; ?>"><?= $m['nama_motor']; ?> [Rp <?= number_format($m['harga_motor'], 0, ',', '.'); ?>]</option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">SELECT PILOT (BUYER)</label>
                        <select name="id_pembeli" class="form-select" required>
                            <option value="">-- Identity Search --</option>
                            <?php while($p = mysqli_fetch_assoc($pembeli_list)): ?>
                                <option value="<?= $p['id_pembeli']; ?>"><?= $p['nama_pembeli']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">MISSION DATE</label>
                        <input type="date" name="tgl_transaksi" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                    </div>

                    <button type="submit" name="tambah_misi" class="btn btn-red w-100 py-3 mt-3">
                        ENGAGE MISSION [+]
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="glass-panel">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Mission Logs</h2>
                    <a href="dashboard.php" class="btn btn-outline-danger btn-sm px-4">
                        <i class="bi bi-speedometer2 me-2"></i>COCKPIT
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr class="text-center">
                                <th>DATE</th>
                                <th>UNIT</th>
                                <th>PILOT</th>
                                <th>CREDITS</th>
                                <th>CMD</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($misi_logs) > 0): ?>
                                <?php while($row = mysqli_fetch_assoc($misi_logs)): ?>
                                <tr class="text-center">
                                    <td class="small opacity-75"><?= $row['tgl_transaksi']; ?></td>
                                    <td class="text-start fw-bold text-danger"><?= $row['nama_motor']; ?></td>
                                    <td class="text-start"><?= $row['nama_pembeli']; ?></td>
                                    <td class="text-warning fw-bold">Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                                    <td>
                                        <a href="?hapus=<?= $row['id_transaksi']; ?>" 
                                           class="btn btn-sm btn-outline-danger btn-delete" 
                                           data-id="<?= $row['id_transaksi']; ?>">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center p-5 text-muted small">NO MISSIONS RECORDED.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // 1. Efek Berhasil Tambah Data
    <?php if ($show_success): ?>
        Swal.fire({
            title: 'MISSION ENGAGED!',
            text: 'Transaction successfully logged into the database.',
            icon: 'success',
            background: '#0f0000',
            color: '#fff',
            confirmButtonColor: '#ff0000',
            iconColor: '#ff0000'
        });
    <?php endif; ?>

    // 2. Efek Setelah Hapus
    <?php if (isset($_GET['status']) && $_GET['status'] == 'deleted'): ?>
        Swal.fire({
            title: 'LOG ERASED!',
            text: 'Mission data has been permanently deleted.',
            icon: 'info',
            background: '#0f0000',
            color: '#fff',
            confirmButtonColor: '#ff0000'
        });
    <?php endif; ?>

    // 3. Konfirmasi Hapus Gahar
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const id = this.getAttribute('data-id');
            
            Swal.fire({
                title: 'ERASE LOG?',
                text: "This mission record will be destroyed forever!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff0000',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'YES, ERASE IT!',
                background: '#0f0000',
                color: '#fff'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `data_transaksi.php?hapus=${id}`;
                }
            })
        });
    });
</script>

</body>
</html>