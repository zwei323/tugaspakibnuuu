document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('formPendaftaran');
  if (!form) return;

  const nama = document.getElementById('nama_lengkap');
  const namaInfo = document.getElementById('namaInfo');
  const jurusan = document.getElementById('jurusan');
  const jurusanInfo = document.getElementById('jurusanInfo');
  const modalEl = document.getElementById('modalKonfirmasi');
  const modal = new bootstrap.Modal(modalEl);
  let siapKirim = false;

  // Event oninput: memberi umpan balik ketika nama berubah.
  nama.addEventListener('input', function () {
    namaInfo.textContent = nama.value.trim() ? 'Nama sudah diisi.' : 'Isi nama sesuai identitas.';
    namaInfo.className = nama.value.trim() ? 'form-text text-success' : 'form-text text-danger';
  });

  // Event onkeyup: contoh respons saat tombol keyboard dilepas.
  nama.addEventListener('keyup', function () {
    nama.value = nama.value.replace(/\s{2,}/g, ' ');
  });

  // Event onchange: merespons pilihan jurusan.
  jurusan.addEventListener('change', function () {
    jurusanInfo.textContent = jurusan.value ? 'Pilihan kamu: ' + jurusan.value : 'Pilih salah satu jurusan.';
    jurusanInfo.className = jurusan.value ? 'form-text text-success' : 'form-text text-secondary';
  });

  // Event onsubmit: validasi sebelum form benar-benar dikirim.
  form.addEventListener('submit', function (event) {
    if (siapKirim) return;
    event.preventDefault();

    const nisn = document.getElementById('nisn');
    const hp = document.getElementById('no_hp');
    nisn.value = nisn.value.trim();
    hp.value = hp.value.trim();

    if (!form.checkValidity()) {
      form.classList.add('was-validated');
      form.reportValidity();
      return;
    }
    if (!/^\d{10}$/.test(nisn.value)) {
      nisn.setCustomValidity('NISN harus tepat 10 digit angka.');
      nisn.reportValidity();
      nisn.setCustomValidity('');
      return;
    }
    if (!/^\d{8,15}$/.test(hp.value)) {
      hp.setCustomValidity('Nomor HP harus 8 sampai 15 digit angka.');
      hp.reportValidity();
      hp.setCustomValidity('');
      return;
    }

    const jk = form.querySelector('input[name="jenis_kelamin"]:checked');
    const rows = [
      ['Nama Lengkap', nama.value],
      ['NISN', nisn.value],
      ['Tempat Lahir', document.getElementById('tempat_lahir').value],
      ['Tanggal Lahir', document.getElementById('tanggal_lahir').value],
      ['Jenis Kelamin', jk ? jk.value : ''],
      ['Alamat', document.getElementById('alamat').value],
      ['Asal Sekolah', document.getElementById('asal_sekolah').value],
      ['Nomor HP', hp.value],
      ['Pilihan Jurusan', jurusan.value]
    ];
    const tbody = document.getElementById('ringkasanData');
    tbody.replaceChildren();
    rows.forEach(function (item) {
      const tr = document.createElement('tr');
      const th = document.createElement('th');
      const td = document.createElement('td');
      th.textContent = item[0];
      td.textContent = item[1];
      tr.append(th, td);
      tbody.appendChild(tr);
    });
    modal.show();
  });

  // Event onclick: tombol persetujuan mengirim formulir.
  document.getElementById('btnKirim').addEventListener('click', function () {
    siapKirim = true;
    this.disabled = true;
    this.textContent = 'Mengirim...';
    form.requestSubmit();
  });
});
