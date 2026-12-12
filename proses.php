<?php
session_start();
require_once "config.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$fields = ['nama_lengkap','nisn','tempat_lahir','tanggal_lahir','jenis_kelamin','alamat','asal_sekolah','no_hp','jurusan'];
$data = [];
foreach ($fields as $field) {
    $data[$field] = trim($_POST[$field] ?? '');
}

$errors = [];
if ($data['nama_lengkap'] === '' || mb_strlen($data['nama_lengkap']) > 100) $errors[] = "Nama lengkap wajib diisi (maksimal 100 karakter).";
if (!preg_match('/^[0-9]{10}$/', $data['nisn'])) $errors[] = "NISN wajib terdiri tepat dari 10 digit angka.";
if ($data['tempat_lahir'] === '' || mb_strlen($data['tempat_lahir']) > 50) $errors[] = "Tempat lahir wajib diisi (maksimal 50 karakter).";
$date = DateTime::createFromFormat('Y-m-d', $data['tanggal_lahir']);
if (!$date || $date->format('Y-m-d') !== $data['tanggal_lahir']) $errors[] = "Tanggal lahir tidak valid.";
if (!in_array($data['jenis_kelamin'], ['Laki-laki','Perempuan'], true)) $errors[] = "Jenis kelamin wajib dipilih.";
if ($data['alamat'] === '') $errors[] = "Alamat wajib diisi.";
if ($data['asal_sekolah'] === '' || mb_strlen($data['asal_sekolah']) > 100) $errors[] = "Asal sekolah wajib diisi (maksimal 100 karakter).";
if (!preg_match('/^[0-9]{8,15}$/', $data['no_hp'])) $errors[] = "Nomor HP harus berisi 8 sampai 15 digit angka.";
if (!in_array($data['jurusan'], ['RPL','TKJ'], true)) $errors[] = "Pilihan jurusan tidak valid.";

if (!$errors) {
    $check = $conn->prepare("SELECT id FROM pendaftaran WHERE nisn = ?");
    $check->bind_param("s", $data['nisn']);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) $errors[] = "NISN tersebut sudah terdaftar. Gunakan NISN yang benar.";
    $check->close();
}

if ($errors) {
    $_SESSION['ppdb_errors'] = $errors;
    $_SESSION['ppdb_old'] = $data;
    header("Location: index.php#formulir");
    exit;
}

$stmt = $conn->prepare("INSERT INTO pendaftaran
    (nama_lengkap, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param(
    "sssssssss",
    $data['nama_lengkap'],
    $data['nisn'],
    $data['tempat_lahir'],
    $data['tanggal_lahir'],
    $data['jenis_kelamin'],
    $data['alamat'],
    $data['asal_sekolah'],
    $data['no_hp'],
    $data['jurusan']
);

if ($stmt->execute()) {
    $_SESSION['hasil_ppdb'] = [
        'id' => $stmt->insert_id,
        'nama_lengkap' => $data['nama_lengkap'],
        'nisn' => $data['nisn'],
        'jurusan' => $data['jurusan']
    ];
    header("Location: hasil.php");
    exit;
}

// Jaga-jaga jika ada proses lain yang memasukkan NISN bersamaan.
if ($stmt->errno === 1062) {
    $_SESSION['ppdb_errors'] = ["NISN tersebut sudah terdaftar."];
    $_SESSION['ppdb_old'] = $data;
    header("Location: index.php#formulir");
    exit;
}
$error = $stmt->error;
$stmt->close();
die("Gagal menyimpan pendaftaran: " . htmlspecialchars($error));
