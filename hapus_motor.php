<?php
include 'config.php';
session_start();

// Proteksi: Hanya pilot yang sudah login yang bisa menghapus armada
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Ambil ID dari URL
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Eksekusi penghapusan unit
    $query = "DELETE FROM motor WHERE id_motor = '$id'";
    
    if (mysqli_query($conn, $query)) {
        // Jika berhasil, kembali ke hangar dengan status sukses
        header("Location: jenis_motor.php?pesan=hapus_berhasil");
    } else {
        // Jika gagal karena relasi database (misal motor sudah ada di transaksi)
        echo "Gagal menghapus unit! Motor ini kemungkinan masih terikat dengan data transaksi.";
        echo "<br><a href='jenis_motor.php'>Kembali ke Hangar</a>";
    }
} else {
    // Jika tidak ada ID, balik lagi ke hangar
    header("Location: jenis_motor.php");
}
?>