<?php
include '../config/db.php';

if (isset($_POST['save'])) {
    $nomor_surat   = $_POST['nomor_surat'];
    $surat_tentang = $_POST['surat_tentang'];
    $dasar_surat   = $_POST['dasar_surat'];
    $nama          = $_POST['nama'];
    $jabatan       = $_POST['jabatan'];
    $alamat        = $_POST['alamat'];
    $surat_untuk   = $_POST['surat_untuk'];
    $tgl_surat     = date('Y-m-d');
    $nama_kades    = $_POST['nama_kades'];

    $q = "INSERT INTO surat_izin (nomor_surat, surat_tentang, dasar_surat, nama, jabatan, alamat, surat_untuk, tgl_surat, nama_kades)
          VALUES ('$nomor_surat', '$surat_tentang', '$dasar_surat', '$nama', '$jabatan', '$alamat', '$surat_untuk', '$tgl_surat', '$nama_kades')";
    mysqli_query($conn, $q);
    echo "<script>alert('Data berhasil ditambahkan!'); window.location='?page=sk-izin';</script>";
}

if (isset($_POST['delete'])) {
    $id = $_POST['id'];
    mysqli_query($conn, "DELETE FROM surat_izin WHERE id='$id'");
    echo "<script>alert('Data berhasil dihapus.'); window.location='?page=sk-izin';</script>";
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
    <h4 class="page-title"><i class="fas fa-file-signature"></i> Surat Izin</h4>
  </div>

  <div class="text-right mb-3">
    <button class="btn btn-primary" data-toggle="modal" data-target="#modalTambah">
      <i class="fa fa-plus"></i> Tambah Surat
    </button>
  </div>

  <div class="card">
    <div class="card-body table-responsive">
      <table class="table table-bordered table-striped">
        <thead>
          <tr class="text-center">
            <th>No</th>
            <th>Nomor</th>
            <th>Nama</th>
            <th>Jabatan</th>
            <th>Tujuan</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          $q = mysqli_query($conn, "SELECT * FROM surat_izin ORDER BY id DESC");
          while ($r = mysqli_fetch_assoc($q)) {
          ?>
          <tr>
            <td class="text-center"><?= $no++; ?></td>
            <td><?= htmlspecialchars($r['nomor_surat']); ?></td>
            <td><?= htmlspecialchars($r['nama']); ?></td>
            <td><?= htmlspecialchars($r['jabatan']); ?></td>
            <td><?= htmlspecialchars($r['surat_untuk']); ?></td>
            <td class="text-center">
              <a href="?page=sk-izin&act=export&id=<?= $r['id']; ?>" class="btn btn-success btn-sm">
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

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form method="post" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Surat Izin</h5>
        <button class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Nomor Surat</label>
          <input type="text" name="nomor_surat" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Surat Tentang</label>
          <input type="text" name="surat_tentang" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Dasar Surat</label>
          <input type="text" name="dasar_surat" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Nama</label>
          <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Jabatan</label>
          <input type="text" name="jabatan" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Alamat</label>
          <textarea name="alamat" class="form-control" rows="2" required></textarea>
        </div>
        <div class="form-group">
          <label>Untuk Keperluan</label>
          <textarea name="surat_untuk" class="form-control" rows="2" required></textarea>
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
