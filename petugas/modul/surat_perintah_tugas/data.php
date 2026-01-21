<?php
include '../config/db.php';

if (isset($_POST['save'])) {
  $nomor         = $_POST['nomor'];
  $dasar_surat   = $_POST['dasar_surat'];
  $nama          = implode(',', $_POST['nama']);
  $jabatan       = implode(',', $_POST['jabatan']);
  $surat_untuk   = $_POST['surat_untuk'];
  $tanggal_surat = date('Y-m-d');
  $nama_kades    = $_POST['nama_kades'];

  $query = "INSERT INTO surat_perintah_tugas (nomor, dasar_surat, nama, jabatan, surat_untuk, tanggal_surat, nama_kades)
            VALUES ('$nomor', '$dasar_surat', '$nama', '$jabatan', '$surat_untuk', '$tanggal_surat', '$nama_kades')";

  mysqli_query($conn, $query);
  echo "<script>alert('Data berhasil disimpan'); window.location='?page=surat-perintah-tugas';</script>";
}

if (isset($_POST['delete'])) {
  $id = $_POST['id'];
  mysqli_query($conn, "DELETE FROM surat_perintah_tugas WHERE id='$id'");
  echo "<script>alert('Data berhasil dihapus'); window.location='?page=surat-perintah-tugas';</script>";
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

<div class="page-inner">
  <div class="page-header">
    <h4 class="page-title">Surat Perintah Tugas</h4>
  </div>
  <div class="text-right mb-3">
    <button class="btn btn-primary" data-toggle="modal" data-target="#modalTambah">
      <i class="fa fa-plus"></i> Tambah Data
    </button>
  </div>
  <div class="card">
    <div class="card-body table-responsive">
      <table class="table table-bordered">
        <thead>
          <tr class="text-center">
            <th>No</th>
            <th>Nomor</th>
            <th>Untuk</th>
            <th>Tanggal</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          $q = mysqli_query($conn, "SELECT * FROM surat_perintah_tugas ORDER BY id DESC");
          while ($r = mysqli_fetch_assoc($q)) {
          ?>
          <tr>
            <td class="text-center"><?= $no++; ?></td>
            <td><?= htmlspecialchars($r['nomor']); ?></td>
            <td><?= htmlspecialchars($r['surat_untuk']); ?></td>
            <td><?= date('d-m-Y', strtotime($r['tanggal_surat'])); ?></td>
            <td class="text-center">
              <a href="?page=surat-perintah-tugas&act=export&id=<?= $r['id'] ?>" class="btn btn-success btn-sm">
                <i class="fa fa-download"></i> Export
              </a>
              <form method="post" class="d-inline">
                <input type="hidden" name="id" value="<?= $r['id']; ?>">
                <button name="delete" onclick="return confirm('Yakin ingin hapus?')" class="btn btn-danger btn-sm">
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

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form method="post" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Surat Perintah Tugas</h5>
        <button class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Nomor Surat</label>
          <input type="text" name="nomor" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Dasar Surat</label>
          <textarea name="dasar_surat" class="form-control" rows="3" required></textarea>
        </div>
        <div id="anggotaContainer">
          <label>Daftar Petugas</label>
          <div class="form-row anggota-row mb-2">
            <div class="col">
              <input type="text" name="nama[]" class="form-control" placeholder="Nama" required>
            </div>
            <div class="col">
              <input type="text" name="jabatan[]" class="form-control" placeholder="Jabatan" required>
            </div>
            <div class="col-auto">
              <button type="button" class="btn btn-danger btn-sm remove-anggota">&times;</button>
            </div>
          </div>
        </div>
        <button type="button" class="btn btn-secondary btn-sm" id="tambahAnggota">+ Tambah Petugas</button>
        <div class="form-group mt-3">
          <label>Untuk</label>
          <textarea name="surat_untuk" class="form-control" rows="3" required></textarea>
        </div>
        <div class="form-group">
          <label>Nama Kepala Desa</label>
          <input type="text" name="nama_kades" class="form-control" required>
        </div>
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
  document.getElementById('tambahAnggota').addEventListener('click', function() {
    const container = document.getElementById('anggotaContainer');
    const row = document.createElement('div');
    row.className = 'form-row anggota-row mb-2';
    row.innerHTML = `
      <div class="col">
        <input type="text" name="nama[]" class="form-control" placeholder="Nama" required>
      </div>
      <div class="col">
        <input type="text" name="jabatan[]" class="form-control" placeholder="Jabatan" required>
      </div>
      <div class="col-auto">
        <button type="button" class="btn btn-danger btn-sm remove-anggota">&times;</button>
      </div>
    `;
    container.appendChild(row);
  });

  document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-anggota')) {
      e.target.closest('.anggota-row').remove();
    }
  });
</script>
