<?php
// 1. Pengaturan Database
$host     = "localhost";      // Biasanya tetap localhost
$user     = "root";           // Username default XAMPP adalah root
$password = "";               // Password default XAMPP adalah kosong
$database = "dafi";   // Pastikan nama database ini sama dengan yang kamu buat di phpMyAdmin

// 2. Membuat Koneksi
$conn = mysqli_connect($host, $user, $password, $database);

// 3. Cek Koneksi
// Jika koneksi gagal, program akan berhenti dan menampilkan pesan error
if (!$conn) {
    die("<div style='color:red; font-family:sans-serif;'>
            <h3>Koneksi Database Gagal!</h3>
            <p>Pesan Error: " . mysqli_connect_error() . "</p>
         </div>");
}

// Set timezone agar waktu input data sesuai dengan waktu lokal (WIB)
date_default_timezone_set('Asia/Jakarta');
?>