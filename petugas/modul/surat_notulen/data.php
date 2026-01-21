<?php
include '../config/db.php';

// Simpan data baru
if (isset($_POST['save'])) {
    $jenis_rapat     = $_POST['jenis_rapat'];
    $hari            = $_POST['hari'];
    $tanggal         = $_POST['tanggal'];
    $acara_array     = $_POST['acara'];
    $peserta_array   = $_POST['peserta'];
    $nama_ketua      = $_POST['nama_ketua'];
    $nama_sekretaris = $_POST['nama_sekretaris'];
    $pencatat        = $_POST['pencatat'];
    $pembahasan      = $_POST['pembahasan'];
    $kesimpulan      = $_POST['kesimpulan'];
    $nama_penjabat   = $_POST['nama_penjabat'];

    // Gabungkan acara dan peserta dengan newline
    $acara   = implode("\n", array_map('trim', $acara_array));
    $peserta = implode("\n", array_map('trim', $peserta_array));

    $q = "INSERT INTO sk_notulen (jenis_rapat, hari, tanggal, acara, nama_ketua, nama_sekretaris, pencatat, peserta, pembahasan, kesimpulan, nama_penjabat)
          VALUES ('$jenis_rapat', '$hari', '$tanggal', '$acara', '$nama_ketua', '$nama_sekretaris', '$pencatat', '$peserta', '$pembahasan', '$kesimpulan', '$nama_penjabat')";
    mysqli_query($conn, $q);
    echo "<script>alert('Notulen berhasil ditambahkan!'); window.location='?page=surat-notulen';</script>";
}

// Hapus data
if (isset($_POST['delete'])) {
    $id = $_POST['id'];
    mysqli_query($conn, "DELETE FROM sk_notulen WHERE id='$id'");
    echo "<script>alert('Data berhasil dihapus.'); window.location='?page=surat-notulen';</script>";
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

<!-- TABEL -->
<div class="page-inner">
  <div class="page-header">
    <h4 class="page-title"><i class="fas fa-book"></i> Notulen Rapat</h4>
  </div>

  <div class="text-right mb-3">
    <button class="btn btn-primary" data-toggle="modal" data-target="#modalTambah">
      <i class="fa fa-plus"></i> Tambah Notulen
    </button>
  </div>

  <div class="card">
    <div class="card-body table-responsive">
      <table class="table table-bordered table-striped">
        <thead>
          <tr class="text-center">
            <th>No</th>
            <th>Jenis</th>
            <th>Hari</th>
            <th>Tanggal</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          $q = mysqli_query($conn, "SELECT * FROM sk_notulen ORDER BY id DESC");
          while ($r = mysqli_fetch_assoc($q)) {
          ?>
          <tr>
            <td class="text-center"><?= $no++; ?></td>
            <td><?= htmlspecialchars(ucfirst($r['jenis_rapat'])); ?></td>
            <td><?= htmlspecialchars($r['hari']); ?></td>
            <td><?= date('d-m-Y', strtotime($r['tanggal'])); ?></td>
            <td class="text-center">
              <a href="?page=surat-notulen&act=export&id=<?= $r['id']; ?>" class="btn btn-success btn-sm">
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

<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form method="post" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Notulen Rapat</h5>
        <button class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">
        <div class="form-group">
          <label>Jenis Rapat</label>
          <select name="jenis_rapat" class="form-control" required>
            <option value="">-- Pilih Jenis --</option>
            <option value="rapat">Rapat</option>
            <option value="sidang">Sidang</option>
          </select>
        </div>

        <div class="form-group">
          <label>Hari</label>
          <input type="text" name="hari" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Tanggal</label>
          <input type="date" name="tanggal" class="form-control" required>
        </div>

        <!-- Acara dinamis -->
        <div class="form-group">
          <label>Acara</label>
          <div id="acara-container">
            <div class="input-group mb-2">
              <input type="text" name="acara[]" class="form-control" placeholder="Contoh: Pemaparan Program" required>
              <div class="input-group-append">
                <button type="button" class="btn btn-danger" onclick="this.parentElement.parentElement.remove()">×</button>
              </div>
            </div>
          </div>
          <button type="button" class="btn btn-sm btn-info" onclick="addAcara()">+ Tambah Acara</button>
        </div>

        <div class="form-group">
          <label>Nama Ketua</label>
          <input type="text" name="nama_ketua" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Nama Sekretaris</label>
          <input type="text" name="nama_sekretaris" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Pencatat</label>
          <input type="text" name="pencatat" class="form-control" required>
        </div>

        <!-- Peserta dinamis -->
        <div class="form-group">
          <label>Peserta</label>
          <div id="peserta-container">
            <div class="input-group mb-2">
              <input type="text" name="peserta[]" class="form-control" placeholder="Contoh: Budi Santoso" required>
              <div class="input-group-append">
                <button type="button" class="btn btn-danger" onclick="this.parentElement.parentElement.remove()">×</button>
              </div>
            </div>
          </div>
          <button type="button" class="btn btn-sm btn-info" onclick="addPeserta()">+ Tambah Peserta</button>
        </div>

        <div class="form-group">
          <label>Pembahasan</label>
          <textarea name="pembahasan" class="form-control" rows="3" required></textarea>
        </div>

        <div class="form-group">
          <label>Kesimpulan</label>
          <textarea name="kesimpulan" class="form-control" rows="3" required></textarea>
        </div>

        <div class="form-group">
          <label>Nama Penjabat/Pimpinan</label>
          <input type="text" name="nama_penjabat" class="form-control" required>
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

<!-- SCRIPT: Tambah input dinamis -->
<script>
function addAcara() {
  const container = document.getElementById('acara-container');
  const div = document.createElement('div');
  div.className = 'input-group mb-2';
  div.innerHTML = `
    <input type="text" name="acara[]" class="form-control" placeholder="Contoh: Pembukaan Acara" required>
    <div class="input-group-append">
      <button type="button" class="btn btn-danger" onclick="this.parentElement.parentElement.remove()">×</button>
    </div>
  `;
  container.appendChild(div);
}

function addPeserta() {
  const container = document.getElementById('peserta-container');
  const div = document.createElement('div');
  div.className = 'input-group mb-2';
  div.innerHTML = `
    <input type="text" name="peserta[]" class="form-control" placeholder="Contoh: Andi Suryanto" required>
    <div class="input-group-append">
      <button type="button" class="btn btn-danger" onclick="this.parentElement.parentElement.remove()">×</button>
    </div>
  `;
  container.appendChild(div);
}
</script>
