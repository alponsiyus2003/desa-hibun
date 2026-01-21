<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Surat Keterangan - Desa Panca Roba</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f9f9f9;
    }
    .hero {
      background: linear-gradient(120deg, #007bff, #00bcd4);
      color: white;
      padding: 50px 0;
      text-align: center;
    }
    .form-section {
      background: white;
      border-radius: 8px;
      padding: 30px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
      margin-top: -50px;
    }
  </style>
</head>
<body>

<div class="hero">
  <h1>Pelayanan Surat Keterangan</h1>
  <p>Desa Panca Roba</p>
</div>

<div class="container">
  <div class="form-section mt-5 mb-4">
    <h4>Formulir Permohonan Surat Keterangan</h4>
    <form action="proses_surat.php" method="post">
      <div class="mb-3">
        <label for="nama" class="form-label">Nama Lengkap</label>
        <input type="text" class="form-control" name="nama" required>
      </div>
      <div class="mb-3">
        <label for="nik" class="form-label">NIK</label>
        <input type="text" class="form-control" name="nik" required>
      </div>
      <div class="mb-3">
        <label for="jenis" class="form-label">Jenis Surat</label>
        <select name="jenis" class="form-select" required>
          <option value="">-- Pilih --</option>
          <option value="sk_domisili">Surat Keterangan Domisili</option>
          <option value="sk_usaha">Surat Keterangan Usaha</option>
          <option value="sk_tidak_mampu">Surat Keterangan Tidak Mampu</option>
          <option value="sk_ktp_s sementara">Surat Pengantar KTP Sementara</option>
        </select>
      </div>
      <div class="mb-3">
        <label for="keperluan" class="form-label">Keperluan</label>
        <textarea name="keperluan" class="form-control" rows="3" required></textarea>
      </div>
      <div class="mb-3">
        <label for="kontak" class="form-label">Nomor HP / WhatsApp</label>
        <input type="text" class="form-control" name="kontak" required>
      </div>
      <button type="submit" class="btn btn-primary">Ajukan Permohonan</button>
    </form>
  </div>

  <div class="my-5">
    <h5>📌 Informasi Pelayanan</h5>
    <ul>
      <li>Waktu layanan: Senin - Jumat, pukul 08.00 - 14.00 WIB</li>
      <li>Proses maksimal 1x24 jam (hari kerja)</li>
      <li>Warga wajib menyertakan fotokopi KTP dan KK saat mengambil surat</li>
    </ul>
  </div>

  <div class="mb-5">
    <h5>🔍 Cek Status Surat</h5>
    <form action="cek_status.php" method="get" class="row g-3">
      <div class="col-auto">
        <input type="text" name="kode" class="form-control" placeholder="Masukkan Kode Surat" required>
      </div>
      <div class="col-auto">
        <button type="submit" class="btn btn-secondary">Cek Status</button>
      </div>
    </form>
  </div>
</div>

</body>
</html>
