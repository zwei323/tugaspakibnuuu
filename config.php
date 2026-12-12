<?php
// Sesuaikan konfigurasi jika username/password MySQL di komputer berbeda.
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_ppdb";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi database gagal: " . htmlspecialchars($conn->connect_error));
}
$conn->set_charset("utf8mb4");
