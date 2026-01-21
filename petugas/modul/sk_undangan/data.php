<?php
include '../config/db.php';

if (isset($_POST['save'])) {
    $nomor             = $_POST['nomor'];
    $kepada            = $_POST['kepada'];
    $sifat             = $_POST['sifat'];
    $lampiran          = $_POST['lampiran'];
    $hari              = $_POST['hari'];
    $tanggal           = $_POST['tanggal'];
    $waktu_acara       = $_POST['waktu_acara'];
    $tempat_acara      = $_POST['tempat_acara'];
    $nama_acara        = $_POST['nama_acara'];
    $isi_penutup_surat = $_POST['isi_penutup_surat'];
    $nama_kades        = $_POST['nama_kades'];
    $tanggal_surat     = date('Y-m-d');
    $tembusanArray = $_POST['tembusan'];
    $tembusan = implode("\n", array_map('trim', $tembusanArray));


    $q = "INSERT INTO sk_undangan (nomor, kepada, sifat, lampiran, hari, tanggal, waktu_acara, tempat_acara, nama_acara, isi_penutup_surat, nama_kades, tanggal_surat, tembusan)
          VALUES ('$nomor', '$kepada', '$sifat', '$lampiran', '$hari', '$tanggal', '$waktu_acara', '$tempat_acara', '$nama_acara', '$isi_penutup_surat', '$nama_kades', '$tanggal_surat', '$tembusan')";
    mysqli_query($conn, $q);
    echo "<script>alert('Data berhasil ditambahkan!'); window.location='?page=sk-undangan';</script>";
}

if (isset($_POST['delete'])) {
    $id = $_POST['id'];
    mysqli_query($conn, "DELETE FROM sk_undangan WHERE id='$id'");
    echo "<script>alert('Data berhasil dihapus.'); window.location='?page=sk-undangan';</script>";
}
?>

<style>
/* Mobile (<=575px) */
@media (max-width: 575.98px) {
  .dataTables_wrapper .dataTables_length,
  .dataTables_wrapper .dataTables_filter {
    float: none;
    width: 100%;
    text-align: left;
    margin-bottom: 10px;
  }

  .dataTables_wrapper .dataTables_length label,
  .dataTables_wrapper .dataTables_filter label {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 4px;
    width: 100%;
  }

  .dataTables_wrapper .dataTables_length select,
  .dataTables_wrapper .dataTables_filter input {
    width: 100% !important;
    max-width: 100% !important;
  }

  .dataTables_wrapper .dataTables_filter label {
    align-items: flex-start;
  }

  .dataTables_wrapper .dataTables_filter input {
    width: 100% !important;
    margin-top: 4px;
  }
}

.page-header {
  margin:5px 0 20px 0; /* atas 5px, kanan 0, bawah 20px, kiri 0 */
  padding: 10px 16px;
  
  border-radius: 6px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
}

/* Mobile */
@media (max-width: 575.98px) {
  .page-header {
    margin-top: 50px;   /* lebih turun di HP */
    flex-direction: column;
    align-items: flex-start;
  }
  .page-header .page-title {
    font-size: 16px;
    margin-bottom: 30px;
  }
}
</style>

<!-- Tabel Surat Undangan -->
<div class="page-inner">
  <div class="page-header">
    <h4 class="page-title"><i class="fas fa-calendar-alt"></i> Surat Undangan</h4>
  </div>

  <div class="text-right mb-3">
    <button class="btn btn-primary" data-toggle="modal" data-target="#modalTambah">
      <i class="fa fa-plus"></i> Tambah Surat
    </button>
  </div>

  <div class="card">
    <div class="card-body table_responsive">
      <table class="table table-bordered table-striped">
        <thead>
          <tr class="text-center">
            <th>No</th>
            <th>Nomor</th>
            <th>Kepada</th>
            <th>Hari</th>
            <th>Tanggal</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          $q = mysqli_query($conn, "SELECT * FROM sk_undangan ORDER BY id DESC");
          while ($r = mysqli_fetch_assoc($q)) {
          ?>
          <tr>
            <td class="text-center"><?= $no++; ?></td>
            <td><?= htmlspecialchars($r['nomor']); ?></td>
            <td><?= htmlspecialchars($r['kepada']); ?></td>
            <td><?= htmlspecialchars($r['hari']); ?></td>
            <td><?= date('d-m-Y', strtotime($r['tanggal'])); ?></td>
            <td class="text-center">
              <a href="?page=sk-undangan&act=export&id=<?= $r['id']; ?>" class="btn btn-success btn-sm">
                <i class="fa fa-download"></i> Export
              </a>
              <form method="post" class="d-inline">
                <input type="hidden" name="id" value="<?= $r['id']; ?>">
                <button name="delete" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">
                  <i class="fa fa-trash"></i>
                </button>
              </form>
            </td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Tambah Surat Undangan -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form method="post" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Surat Undangan</h5>
        <button class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">
        <div class="form-group">
          <label>Nomor Surat</label>
          <input type="text" name="nomor" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Kepada</label>
          <input type="text" name="kepada" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Sifat Surat</label>
          <input type="text" name="sifat" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Lampiran</label>
          <input type="text" name="lampiran" class="form-control">
        </div>
        <div class="form-group">
          <label>Hari</label>
          <input type="text" name="hari" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Tanggal Acara</label>
          <input type="date" name="tanggal" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Waktu Acara</label>
          <input type="text" name="waktu_acara" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Tempat Acara</label>
          <input type="text" name="tempat_acara" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Nama Acara</label>
          <input type="text" name="nama_acara" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Isi Penutup Surat</label>
          <textarea name="isi_penutup_surat" class="form-control" rows="3" required></textarea>
        </div>
        <div class="form-group">
          <label>Nama Kepala Desa</label>
          <input type="text" name="nama_kades" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Tembusan</label>
          <div id="tembusan-container">
            <div class="input-group mb-2">
              <input type="text" name="tembusan[]" class="form-control" placeholder="Contoh: Camat Sungai Ambawang" required>
              <div class="input-group-append">
                <button type="button" class="btn btn-danger btn-remove" onclick="this.parentElement.parentElement.remove()">
                  &times;
                </button>
              </div>
            </div>
          </div>
          <button type="button" class="btn btn-sm btn-info" onclick="addTembusan()">+ Tambah Tembusan</button>
        </div>


      <div class="modal-footer">
        <button name="save" class="btn btn-primary">
          <i class="fa fa-save"></i> Simpan
        </button>
      </div>
    </form>
  </div>
</div>
<script>
function addTembusan() {
  const container = document.getElementById('tembusan-container');
  const div = document.createElement('div');
  div.className = 'input-group mb-2';
  div.innerHTML = `
    <input type="text" name="tembusan[]" class="form-control" placeholder="Contoh: Polsek Sungai Ambawang" required>
    <div class="input-group-append">
      <button type="button" class="btn btn-danger btn-remove" onclick="this.parentElement.parentElement.remove()">
        &times;
      </button>
    </div>
  `;
  container.appendChild(div);
}
</script>
