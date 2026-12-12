<?php
session_start();
if (isset($_SESSION['hasil_ppdb'])) {
    // Hasil lama tidak otomatis ditampilkan; calon siswa dapat mendaftar lagi.
    unset($_SESSION['hasil_ppdb']);
}
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
$errors = $_SESSION['ppdb_errors'] ?? [];
$old = $_SESSION['ppdb_old'] ?? [];
unset($_SESSION['ppdb_errors'], $_SESSION['ppdb_old']);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PPDB - SMK PGRI 2 Ponorogo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-ppdb sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">SMK PGRI 2 PONOROGO</a>
    <span class="navbar-text text-white d-none d-md-inline">Penerimaan Peserta Didik Baru</span>
  </div>
</nav>

<header class="hero">
  <div class="container py-5">
    <div class="row align-items-center g-4">
      <div class="col-lg-8">
        <span class="badge text-bg-warning mb-3">PPDB TAHUN AJARAN BARU</span>
        <h1 class="display-5 fw-bold">Wujudkan Masa Depanmu Bersama Kami!</h1>
        <p class="lead mt-3">Selamat datang di halaman Pendaftaran Peserta Didik Baru SMK PGRI 2 Ponorogo. Isi formulir pendaftaran secara lengkap dan benar.</p>
        <a href="#formulir" class="btn btn-warning btn-lg fw-semibold mt-2">DAFTAR SEKARANG</a>
      </div>
      <div class="col-lg-4">
        <div class="hero-card">
          <div class="display-3">🎓</div>
          <h4 class="fw-bold mt-2">PPDB Online</h4>
          <p class="mb-0">Pendaftaran mudah, cepat, dan dapat dilakukan secara online melalui perangkat kamu.</p>
        </div>
      </div>
    </div>
  </div>
</header>

<main class="container py-5">
  <section class="mb-5">
    <div class="text-center mb-4">
      <span class="section-kicker">PROGRAM KEAHLIAN</span>
      <h2 class="fw-bold">Pilihan Jurusan</h2>
      <p class="text-secondary">Pilih program keahlian sesuai minat dan bakatmu.</p>
    </div>
    <div class="row g-4">
      <div class="col-md-6">
        <div class="major-card h-100">
          <div class="major-icon">💻</div>
          <h3>Rekayasa Perangkat Lunak (RPL)</h3>
          <p class="text-secondary mb-0">Mempelajari pembuatan perangkat lunak, pemrograman, dan pengembangan aplikasi berbasis web maupun teknologi digital.</p>
        </div>
      </div>
      <div class="col-md-6">
        <div class="major-card h-100">
          <div class="major-icon">🌐</div>
          <h3>Teknik Komputer dan Jaringan (TKJ)</h3>
          <p class="text-secondary mb-0">Mempelajari komputer, instalasi jaringan, konfigurasi perangkat jaringan, serta pemeliharaan sistem komputer.</p>
        </div>
      </div>
    </div>
  </section>

  <section id="formulir" class="form-section">
    <div class="text-center mb-4">
      <span class="section-kicker">FORMULIR ONLINE</span>
      <h2 class="fw-bold">Formulir Pendaftaran</h2>
      <p class="text-secondary">Lengkapi seluruh data di bawah ini.</p>
    </div>

    <?php if ($errors): ?>
      <div class="alert alert-danger">
        <strong>Pendaftaran belum dapat diproses:</strong>
        <ul class="mb-0 mt-2">
          <?php foreach ($errors as $err): ?><li><?= h($err) ?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form id="formPendaftaran" action="proses.php" method="POST" class="form-card" novalidate>
      <div class="row g-3">
        <div class="col-md-6">
          <label for="nama_lengkap" class="form-label">Nama Lengkap *</label>
          <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" maxlength="100" required value="<?= h($old['nama_lengkap'] ?? '') ?>" placeholder="Masukkan nama lengkap">
          <div class="form-text" id="namaInfo">Isi nama sesuai identitas.</div>
        </div>
        <div class="col-md-6">
          <label for="nisn" class="form-label">NISN *</label>
          <input type="text" class="form-control" id="nisn" name="nisn" inputmode="numeric" maxlength="10" pattern="[0-9]{10}" required value="<?= h($old['nisn'] ?? '') ?>" placeholder="10 digit angka">
          <div class="form-text">NISN harus terdiri tepat dari 10 digit angka.</div>
        </div>
        <div class="col-md-6">
          <label for="tempat_lahir" class="form-label">Tempat Lahir *</label>
          <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" maxlength="50" required value="<?= h($old['tempat_lahir'] ?? '') ?>">
        </div>
        <div class="col-md-6">
          <label for="tanggal_lahir" class="form-label">Tanggal Lahir *</label>
          <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required value="<?= h($old['tanggal_lahir'] ?? '') ?>">
        </div>
        <div class="col-12">
          <label class="form-label d-block">Jenis Kelamin *</label>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="jenis_kelamin" id="laki" value="Laki-laki" required <?= (($old['jenis_kelamin'] ?? '') === 'Laki-laki') ? 'checked' : '' ?>>
            <label class="form-check-label" for="laki">Laki-laki</label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="jenis_kelamin" id="perempuan" value="Perempuan" <?= (($old['jenis_kelamin'] ?? '') === 'Perempuan') ? 'checked' : '' ?>>
            <label class="form-check-label" for="perempuan">Perempuan</label>
          </div>
        </div>
        <div class="col-12">
          <label for="alamat" class="form-label">Alamat *</label>
          <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?= h($old['alamat'] ?? '') ?></textarea>
        </div>
        <div class="col-md-6">
          <label for="asal_sekolah" class="form-label">Asal Sekolah *</label>
          <input type="text" class="form-control" id="asal_sekolah" name="asal_sekolah" maxlength="100" required value="<?= h($old['asal_sekolah'] ?? '') ?>">
        </div>
        <div class="col-md-6">
          <label for="no_hp" class="form-label">Nomor HP *</label>
          <input type="tel" class="form-control" id="no_hp" name="no_hp" inputmode="numeric" maxlength="15" pattern="[0-9]{8,15}" required value="<?= h($old['no_hp'] ?? '') ?>" placeholder="Contoh: 081234567890">
          <div class="form-text">Masukkan 8–15 digit angka tanpa spasi.</div>
        </div>
        <div class="col-md-6">
          <label for="jurusan" class="form-label">Pilihan Jurusan *</label>
          <select class="form-select" id="jurusan" name="jurusan" required>
            <option value="">-- Pilih Jurusan --</option>
            <option value="RPL" <?= (($old['jurusan'] ?? '') === 'RPL') ? 'selected' : '' ?>>Rekayasa Perangkat Lunak (RPL)</option>
            <option value="TKJ" <?= (($old['jurusan'] ?? '') === 'TKJ') ? 'selected' : '' ?>>Teknik Komputer dan Jaringan (TKJ)</option>
          </select>
          <div class="form-text" id="jurusanInfo">Pilih salah satu jurusan.</div>
        </div>
      </div>
      <div class="d-flex flex-wrap gap-2 mt-4">
        <button type="submit" class="btn btn-primary btn-lg">Periksa &amp; Konfirmasi</button>
        <button type="reset" class="btn btn-outline-secondary btn-lg">Reset Formulir</button>
      </div>
      <p class="small text-secondary mt-3 mb-0">* Wajib diisi. Pastikan data yang dimasukkan sudah benar.</p>
    </form>
  </section>
</main>

<footer class="footer text-center py-4">
  <div class="container"><strong>SMK PGRI 2 Ponorogo</strong><br><small>Website Pendaftaran Peserta Didik Baru</small></div>
</footer>

<div class="modal fade" id="modalKonfirmasi" tabindex="-1" aria-labelledby="judulModal" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="judulModal">Konfirmasi Data Pendaftaran</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <p class="text-secondary">Periksa kembali data berikut sebelum dikirim.</p>
        <div class="table-responsive">
          <table class="table table-bordered align-middle mb-0">
            <tbody id="ringkasanData"></tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Kembali Perbaiki</button>
        <button type="button" class="btn btn-primary" id="btnKirim">Ya, Kirim Pendaftaran</button>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/app.js"></script>
</body>
</html>
