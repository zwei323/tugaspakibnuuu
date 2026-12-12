<?php
session_start();
if (!isset($_SESSION['hasil_ppdb'])) {
    header("Location: index.php");
    exit;
}
$hasil = $_SESSION['hasil_ppdb'];
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
unset($_SESSION['hasil_ppdb']);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pendaftaran Berhasil - PPDB SMK PGRI 2 Ponorogo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/style.css" rel="stylesheet">
</head>
<body class="result-bg">
  <main class="container py-5">
    <div class="result-card mx-auto text-center">
      <div class="success-icon">✓</div>
      <span class="badge text-bg-success mb-3">PENDAFTARAN BERHASIL</span>
      <h1 class="h2 fw-bold">Terima Kasih!</h1>
      <p class="text-secondary">Data pendaftaran kamu berhasil disimpan ke database PPDB SMK PGRI 2 Ponorogo.</p>
      <div class="text-start bg-light rounded-3 p-3 my-4">
        <div class="d-flex justify-content-between py-2 border-bottom"><span>Nomor Pendaftaran</span><strong>#<?= h($hasil['id']) ?></strong></div>
        <div class="d-flex justify-content-between py-2 border-bottom"><span>Nama Lengkap</span><strong><?= h($hasil['nama_lengkap']) ?></strong></div>
        <div class="d-flex justify-content-between py-2 border-bottom"><span>NISN</span><strong><?= h($hasil['nisn']) ?></strong></div>
        <div class="d-flex justify-content-between py-2"><span>Pilihan Jurusan</span><strong><?= h($hasil['jurusan']) ?></strong></div>
      </div>
      <div class="alert alert-info text-start">Simpan informasi ini sebagai bukti bahwa data pendaftaran telah tersimpan.</div>
      <a href="index.php" class="btn btn-primary">Kembali ke Halaman Utama</a>
      <button onclick="window.print()" class="btn btn-outline-secondary">Cetak Bukti</button>
    </div>
  </main>
</body>
</html>
