<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config/db.php';

// Tambah data
if (isset($_POST['save'])) {
    $nomor       = $_POST['nomor'];
    $kepada      = $_POST['kepada'];
    $sifat       = $_POST['sifat'];
    $lampiran    = $_POST['lampiran'];
    $hal         = $_POST['hal'];
    $isi_surat   = $_POST['isi_surat'];
    $nama_kades  = $_POST['nama_kades'];
    $tanggal     = $_POST['tanggal'];
    $tembusan    = implode("\n", array_filter($_POST['tembusan']));

    $sql = "INSERT INTO sk_biasa (nomor, kepada, sifat, lampiran, hal, isi_surat, nama_kades, tanggal, tembusan)
            VALUES ('$nomor', '$kepada', '$sifat', '$lampiran', '$hal', '$isi_surat', '$nama_kades', '$tanggal', '$tembusan')";

    if (!mysqli_query($conn, $sql)) {
        die('Gagal menyimpan: ' . mysqli_error($conn));
    }

    echo "<script>
        Swal.fire('Berhasil', 'Data berhasil ditambahkan', 'success')
        .then(() => window.location='?page=sk-biasa');
    </script>";
}

// Hapus data
if (isset($_POST['delete'])) {
    $id = $_POST['id'];
    mysqli_query($conn, "DELETE FROM sk_biasa WHERE id='$id'");
    echo "<script>
        Swal.fire('Terhapus', 'Data berhasil dihapus', 'success')
        .then(() => window.location='?page=sk-biasa');
    </script>";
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
        <h4 class="page-title"><i class="fas fa-envelope mr-2"></i> Surat Biasa</h4>
    </div>

    <div class="text-right">
        <button class="btn btn-info btn-sm mb-3" data-toggle="modal" data-target="#modalTambah">
            <i class="fas fa-plus mr-1"></i> Tambah Surat
        </button>
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr class="text-center">
                        <th>No</th>
                        <th>Nomor Surat</th>
                        <th>Tanggal Surat</th>
                        <th>Kepada</th>
                        <th>Hal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $q = mysqli_query($conn, "SELECT * FROM sk_biasa ORDER BY id DESC");
                    while ($d = mysqli_fetch_assoc($q)) {
                    ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td><?= htmlspecialchars($d['nomor']); ?></td>
                        <td><?= htmlspecialchars($d['tanggal']); ?></td>
                        <td><?= htmlspecialchars($d['kepada']); ?></td>
                        <td><?= htmlspecialchars($d['hal']); ?></td>
                        <td class="text-center">
                            <a href="?page=sk-biasa&act=export&id=<?= $d['id']; ?>" class="btn btn-sm btn-success">
                                <i class="fas fa-file-word"></i> Export
                            </a>
                            <form method="post" class="d-inline">
                                <input type="hidden" name="id" value="<?= $d['id']; ?>">
                                <button type="submit" name="delete" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin hapus?')">
                                    <i class="fas fa-trash"></i>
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
                <h5 class="modal-title">Tambah Surat Biasa</h5>
                <button class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Nomor</label>
                    <input name="nomor" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Tanggal Surat</label>
                    <input name="tanggal" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Kepada</label>
                    <input name="kepada" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Sifat</label>
                    <input name="sifat" class="form-control">
                </div>
                <div class="form-group">
                    <label>Lampiran</label>
                    <input name="lampiran" class="form-control">
                </div>
                <div class="form-group">
                    <label>Hal</label>
                    <input name="hal" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Isi Surat</label>
                    <textarea name="isi_surat" class="form-control" rows="4"></textarea>
                </div>
                <div class="form-group">
                    <label>Nama Kepala Desa</label>
                    <input name="nama_kades" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Tembusan</label>
                    <div id="tembusan-group">
                        <div class="input-group mb-2">
                            <input type="text" name="tembusan[]" class="form-control" placeholder="Tembusan 1">
                            <div class="input-group-append">
                                <button type="button" class="btn btn-success add-tembusan">+</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="save" class="btn btn-primary">
                    <i class="fa fa-save"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelector('.add-tembusan').addEventListener('click', function () {
            const group = document.createElement('div');
            group.className = 'input-group mb-2';
            group.innerHTML = `
                <input type="text" name="tembusan[]" class="form-control" placeholder="Tembusan lainnya">
                <div class="input-group-append">
                    <button type="button" class="btn btn-danger remove-tembusan">&times;</button>
                </div>
            `;
            document.getElementById('tembusan-group').appendChild(group);
        });

        document.getElementById('tembusan-group').addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-tembusan')) {
                e.target.closest('.input-group').remove();
            }
        });
    });
</script>
