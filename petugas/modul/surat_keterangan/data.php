<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config/db.php';

if (isset($_POST['save'])) {
    $nomor             = $_POST['nomor'];
    $nama_kades        = $_POST['nama_kades'];
    $nama              = $_POST['nama'];
    $nik               = $_POST['nik'];
    $tempat_lahir      = $_POST['tempat_lahir'];
    $gender            = $_POST['gender'];
    $agama             = $_POST['agama'];
    $status            = $_POST['status'];
    $pekerjaan         = $_POST['pekerjaan'];
    $alamat            = $_POST['alamat'];
    $keterangan        = $_POST['keterangan'];
    $desa              = $_POST['desa'];
    $kecamatan         = $_POST['kecamatan'];
    $seorang           = $_POST['seorang'];
    $pergunaan_surat   = $_POST['pergunaan_surat'];
    $tanggal_surat     = date('Y-m-d'); // gunakan tanggal sekarang

    $q = "INSERT INTO surat_keterangan (nomor, nama_kades, nama, nik, tempat_lahir, gender, agama, status, pekerjaan, alamat, keterangan, desa, kecamatan, seorang, pergunaan_surat, tanggal_surat)
          VALUES ('$nomor', '$nama_kades', '$nama', '$nik', '$tempat_lahir', '$gender', '$agama', '$status', '$pekerjaan', '$alamat', '$keterangan', '$desa', '$kecamatan', '$seorang', '$pergunaan_surat', '$tanggal_surat')";
    mysqli_query($conn, $q);
    echo "<script>alert('Berhasil menambah data'); window.location='?page=surat-keterangan';</script>";
}

if (isset($_POST['delete'])) {
    $id = $_POST['id'];
    mysqli_query($conn, "DELETE FROM surat_keterangan WHERE id='$id'");
    echo "<script>alert('Berhasil menghapus'); window.location='?page=surat-keterangan';</script>";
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
        <h4 class="page-title"><i class="fas fa-envelope mr-2"></i> Surat Keterangan</h4>
    </div>

    <div class="text-right">
        <button class="btn btn-info btn-sm mb-3" data-toggle="modal" data-target="#modalTambah">
            <i class="fas fa-plus mr-1"></i> Tambah Surat
        </button>
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered">
                <thead class="text-center">
                    <tr>
                        <th>No</th>
                        <th>Nomor Surat</th>
                        <th>Nama</th>
                        <th>NIK</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                $query = mysqli_query($conn, "SELECT * FROM surat_keterangan ORDER BY id DESC");
                while ($row = mysqli_fetch_assoc($query)) {
                ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td><?= htmlspecialchars($row['nomor']); ?></td>
                        <td><?= htmlspecialchars($row['nama']); ?></td>
                        <td><?= htmlspecialchars($row['nik']); ?></td>
                        <td class="text-center">
                            <a href="?page=surat-keterangan&act=export&id=<?= $row['id']; ?>" class="btn btn-sm btn-success">
                                <i class="fas fa-download"></i> Export
                            </a>
                            <form method="post" class="d-inline">
                                <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                <button name="delete" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')">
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
                <h5 class="modal-title">Tambah Surat Keterangan</h5>
                <button class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <?php
                $fields = [
                    'nomor' => 'Nomor Surat',
                    'nama_kades' => 'Nama Kepala Desa',
                    'nama' => 'Nama Warga',
                    'nik' => 'NIK',
                    'tempat_lahir' => 'Tempat/Tanggal Lahir',
                    'agama' => 'Agama',
                    'status' => 'Status Perkawinan',
                    'pekerjaan' => 'Pekerjaan',
                    'alamat' => 'Alamat',
                    'keterangan' => 'Keterangan Tambahan',
                    'desa' => 'Nama Desa',
                    'kecamatan' => 'Kecamatan',
                    'seorang' => 'Status (misal: seorang yang pernah mengikuti..)',
                    'pergunaan_surat' => 'Surat ini Untuk Keperluan'
                ];

                foreach ($fields as $name => $label) {
                    echo "<div class='form-group'>
                            <label>$label</label>
                            <input name='$name' class='form-control' required>
                          </div>";
                }
                ?>
                <div class="form-group">
                    <label>Jenis Kelamin</label>
                    <select name="gender" class="form-control" required>
                        <option value="">- Pilih -</option>
                        <option value="Laki-Laki">Laki-Laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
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
