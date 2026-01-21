<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../config/db.php'; // koneksi database

// ================== KONFIG UPLOAD ==================
$uploadDir = "../uploads/infografis/"; // pastikan folder ini ada
if (!is_dir($uploadDir)) { @mkdir($uploadDir, 0777, true); }

function uploadLampiran($file, $uploadDir) {
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) return null;
    if ($file['error'] !== UPLOAD_ERR_OK) return null;

    $allowed = ['jpg','jpeg','png','webp','pdf','doc','docx','xls','xlsx'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) return null;

    $safeName = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $file['name']);
    $newName  = "infografis_" . date('Ymd_His') . "_" . bin2hex(random_bytes(4)) . "_" . $safeName;

    $dest = $uploadDir . $newName;
    if (move_uploaded_file($file['tmp_name'], $dest)) {
        return $newName; // simpan nama file saja di DB
    }
    return null;
}

// ================= HAPUS MASSAL =================
if (isset($_POST['delete_selected']) && !empty($_POST['ids'])) {
    $ids = $_POST['ids'];
    foreach ($ids as $id) {
        $id = mysqli_real_escape_string($conn, $id);

        // hapus file lampiran dulu
        $q = mysqli_query($conn, "SELECT lampiran FROM infografis WHERE id='$id' LIMIT 1");
        if ($q && mysqli_num_rows($q) > 0) {
            $r = mysqli_fetch_assoc($q);
            if (!empty($r['lampiran'])) {
                $path = $uploadDir . $r['lampiran'];
                if (file_exists($path)) @unlink($path);
            }
        }

        mysqli_query($conn, "DELETE FROM infografis WHERE id='$id'");
    }
    echo "ok";
    exit;
}

// ================= TAMBAH DATA =================
if (isset($_POST['simpan'])) {
    $tahun            = mysqli_real_escape_string($conn, $_POST['tahun']);
    $dusun            = mysqli_real_escape_string($conn, $_POST['dusun']);

    $jumlah_rt_rw     = (int)($_POST['jumlah_rt_rw'] ?: 0);
    $jumlah_kk        = (int)($_POST['jumlah_kk'] ?: 0);
    $jumlah_jiwa      = (int)($_POST['jumlah_jiwa'] ?: 0);

    $total_rumah      = (int)($_POST['total_rumah'] ?: 0);
    $total_kk         = (int)($_POST['total_kk'] ?: 0);
    $total_jiwa       = (int)($_POST['total_jiwa'] ?: 0);

    $jumlah_laki      = (int)($_POST['jumlah_laki'] ?: 0);
    $jumlah_perempuan = (int)($_POST['jumlah_perempuan'] ?: 0);

    // jumlah_jiwa2 (opsional): jika kosong, otomatis laki+perempuan
    $jumlah_jiwa2_in  = $_POST['jumlah_jiwa2'];
    $jumlah_jiwa2     = ($jumlah_jiwa2_in === '' || $jumlah_jiwa2_in === null) ? ($jumlah_laki + $jumlah_perempuan) : (int)$jumlah_jiwa2_in;

    $dibuat_oleh      = mysqli_real_escape_string($conn, $_SESSION['admin_nama'] ?? 'Tidak diketahui');

    $lampiranName = uploadLampiran($_FILES['lampiran'] ?? null, $uploadDir);
    $lampiranSQL  = $lampiranName ? "'" . mysqli_real_escape_string($conn, $lampiranName) . "'" : "NULL";

    $sql = "INSERT INTO infografis
        (tahun, jumlah_rt_rw, dusun, jumlah_kk, jumlah_jiwa, total_rumah, total_kk, total_jiwa,
         jumlah_laki, jumlah_perempuan, jumlah_jiwa2, created_at, lampiran, dibuat_oleh, diupdate_pada)
        VALUES
        ('$tahun', '$jumlah_rt_rw', '$dusun', '$jumlah_kk', '$jumlah_jiwa', '$total_rumah', '$total_kk', '$total_jiwa',
         '$jumlah_laki', '$jumlah_perempuan', '$jumlah_jiwa2', NOW(), $lampiranSQL, '$dibuat_oleh', NOW())";

    mysqli_query($conn, $sql);

    echo "<script>
        Swal.fire({ icon:'success', title:'Berhasil', text:'Data infografis berhasil disimpan!', confirmButtonText:'OK' })
        .then(() => { window.location='?page=infografis'; });
    </script>";
}

// ================= UPDATE DATA =================
if (isset($_POST['update'])) {
    $id              = mysqli_real_escape_string($conn, $_POST['id']);
    $tahun           = mysqli_real_escape_string($conn, $_POST['tahun']);
    $dusun           = mysqli_real_escape_string($conn, $_POST['dusun']);

    $jumlah_rt_rw     = (int)($_POST['jumlah_rt_rw'] ?: 0);
    $jumlah_kk        = (int)($_POST['jumlah_kk'] ?: 0);
    $jumlah_jiwa      = (int)($_POST['jumlah_jiwa'] ?: 0);

    $total_rumah      = (int)($_POST['total_rumah'] ?: 0);
    $total_kk         = (int)($_POST['total_kk'] ?: 0);
    $total_jiwa       = (int)($_POST['total_jiwa'] ?: 0);

    $jumlah_laki      = (int)($_POST['jumlah_laki'] ?: 0);
    $jumlah_perempuan = (int)($_POST['jumlah_perempuan'] ?: 0);

    $jumlah_jiwa2_in  = $_POST['jumlah_jiwa2'];
    $jumlah_jiwa2     = ($jumlah_jiwa2_in === '' || $jumlah_jiwa2_in === null) ? ($jumlah_laki + $jumlah_perempuan) : (int)$jumlah_jiwa2_in;

    // ambil lampiran lama
    $oldLampiran = null;
    $qOld = mysqli_query($conn, "SELECT lampiran FROM infografis WHERE id='$id' LIMIT 1");
    if ($qOld && mysqli_num_rows($qOld) > 0) {
        $oldLampiran = mysqli_fetch_assoc($qOld)['lampiran'];
    }

    // jika upload baru, ganti
    $newLampiran = uploadLampiran($_FILES['lampiran'] ?? null, $uploadDir);
    $lampiranSet = "";
    if ($newLampiran) {
        // hapus file lama
        if (!empty($oldLampiran)) {
            $path = $uploadDir . $oldLampiran;
            if (file_exists($path)) @unlink($path);
        }
        $newLampiranEsc = mysqli_real_escape_string($conn, $newLampiran);
        $lampiranSet = ", lampiran='$newLampiranEsc' ";
    }

    $sql = "UPDATE infografis SET
        tahun='$tahun',
        jumlah_rt_rw='$jumlah_rt_rw',
        dusun='$dusun',
        jumlah_kk='$jumlah_kk',
        jumlah_jiwa='$jumlah_jiwa',
        total_rumah='$total_rumah',
        total_kk='$total_kk',
        total_jiwa='$total_jiwa',
        jumlah_laki='$jumlah_laki',
        jumlah_perempuan='$jumlah_perempuan',
        jumlah_jiwa2='$jumlah_jiwa2'
        $lampiranSet,
        diupdate_pada=NOW()
        WHERE id='$id'";

    mysqli_query($conn, $sql);

    echo "<script>
        Swal.fire({ icon:'success', title:'Berhasil', text:'Data infografis berhasil diupdate!', confirmButtonText:'OK' })
        .then(() => { window.location='?page=infografis'; });
    </script>";
}

// ================= HAPUS DATA =================
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);

    $q = mysqli_query($conn, "SELECT lampiran FROM infografis WHERE id='$id' LIMIT 1");
    if ($q && mysqli_num_rows($q) > 0) {
        $r = mysqli_fetch_assoc($q);
        if (!empty($r['lampiran'])) {
            $path = $uploadDir . $r['lampiran'];
            if (file_exists($path)) @unlink($path);
        }
    }

    mysqli_query($conn, "DELETE FROM infografis WHERE id='$id'");
    echo "<script>
        Swal.fire({ icon:'success', title:'Terhapus', text:'Data berhasil dihapus!', confirmButtonText:'OK' })
        .then(() => { window.location='?page=infografis'; });
    </script>";
}
?>

<style>
/* ===== Header (judul + tombol) ===== */
.ig-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.6rem;
    width: 100%;
}

.ig-title {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    min-width: 0;
    padding-left: 8px;
}

.ig-title h3 {
    margin: 0;
    font-size: 1.25rem;
    line-height: 1.2;
    white-space: normal;
}

.ig-actions {
    display: flex;
    flex-wrap: wrap;
    justify-content: flex-end;
    gap: 0.5rem;
}

.ig-actions .btn {
    white-space: nowrap;
}

/* ===== Table Controls (Show entries & Search) - TIDAK IKUT SCROLL ===== */
.table-controls-wrapper {
    position: sticky;
    top: 0;
    left: 0;
    background: #fff;
    z-index: 10;
    padding: 12px 12px;
    border-bottom: 1px solid #dee2e6;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}

.show-entries {
    display: flex;
    align-items: center;
    gap: 8px;
}

.search-box {
    display: flex;
    align-items: center;
    gap: 8px;
}

.search-box input {
    padding: 6px 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    width: 220px;
}

/* ===== Hanya tabel yang boleh geser ===== */
.table-wrapper {
    overflow-x: auto;
    position: relative;
}

/* ===== Badge & Delete Button ===== */
#deleteSelected {
    display: none;
    transition: all 0.3s ease;
}

.badge-count {
    background-color: white;
    color: #161616ff;
    font-weight: bold;
    padding: 2px 8px;
    border-radius: 10px;
    margin-left: 5px;
    font-size: 12px;
}

/* ===== Desktop ===== */
@media (min-width: 768px) {
    .ig-actions .btn {
        white-space: nowrap;
    }
    
    .btn-text {
        display: inline;
    }
}

/* ===== Mobile ===== */
@media (max-width: 767px) {
    .ig-header {
        flex-direction: column;
        align-items: stretch;
    }

    .ig-title {
        width: 100%;
        justify-content: flex-start;
        text-align: left;
        padding-left: 10px;
    }

    .ig-actions {
        justify-content: space-between;
    }

    /* tombol jadi 2 kolom */
    .ig-actions .btn {
        flex: 1 1 calc(50% - 0.5rem);
        min-width: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-size: 0.75rem;
        padding: 8px 10px;
    }

    /* hapus terpilih full width */
    #deleteSelected {
        flex: 1 1 100% !important;
        margin-bottom: 4px;
    }

    .btn-text {
        display: inline;
    }

    .btn i {
        margin-right: 4px;
    }

    /* controls jadi rapi */
    .table-controls-wrapper {
        flex-direction: column;
        align-items: stretch;
        padding: 10px 12px;
    }

    .show-entries, .search-box {
        width: 100%;
        justify-content: space-between;
    }

    .search-box input {
        width: 100%;
        flex: 1;
    }
}
</style>

<div class="page-inner">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">

                <!-- Header Card -->
                <div class="card-header table-bordered">
                    <div class="ig-header">
                        <div class="ig-title">
                            <i class="fas fa-chart-bar"></i>
                            <h3>Data Infografis</h3>
                        </div>

                        <div class="ig-actions">
                            <button class="btn btn-danger btn-sm" id="deleteSelected">
                                <i class="fa fa-trash"></i>
                                <span class="btn-text">Hapus Terpilih</span>
                                <span class="badge-count" id="badgeCount">0</span>
                            </button>

                            <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambah">
                                <i class="fa fa-plus"></i>
                                <span class="btn-text">Tambah Data</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Body -->
                <div class="card-body table-bordered p-0">

                    <!-- Show entries + Search (tidak ikut geser) -->
                    <div class="table-controls-wrapper">
                        <div class="show-entries">
                            <label class="mb-0">Show
                                <select id="entriesPerPage" class="form-control form-control-sm d-inline-block" style="width:auto;">
                                    <option value="10" selected>10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select>
                                entries
                            </label>
                        </div>

                        <div class="search-box">
                            <label class="mb-0">Search:</label>
                            <input type="text" id="searchInput" placeholder="Cari data...">
                        </div>
                    </div>

                    <!-- Hanya tabel yang geser -->
                    <div class="table-wrapper">
                        <table id="basic-datatables" class="table table-bordered mb-0" style="width:100%">
                            <thead>
                                <tr class="text-center text-white" style="background-color:#00114AFF;">
                                    <th><input type="checkbox" id="select_all"></th>
                                    <th>No</th>
                                    <th>Tahun</th>
                                    <th>Dusun</th>
                                    <th>RT/RW</th>
                                    <th>Jumlah KK</th>
                                    <th>Jumlah Jiwa</th>
                                    <th>Total Rumah</th>
                                    <th>Total KK</th>
                                    <th>Total Jiwa</th>
                                    <th>Laki-laki</th>
                                    <th>Perempuan</th>
                                    <th>Jumlah Jiwa (L+P)</th>
                                    <th>Lampiran</th>
                                    <th>Dibuat Oleh</th>
                                    <th>Dibuat Pada</th>
                                    <th>Update Terakhir</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tableBody">
                                <?php
                                $no = 1;

                                $sum_rt_rw = 0; $sum_kk = 0; $sum_jiwa = 0;
                                $sum_total_rumah = 0; $sum_total_kk = 0; $sum_total_jiwa = 0;
                                $sum_laki = 0; $sum_perempuan = 0; $sum_jiwa2 = 0;

                                $q = mysqli_query($conn, "SELECT * FROM infografis ORDER BY id DESC");
                                while ($r = mysqli_fetch_assoc($q)) {
                                    $sum_rt_rw += (int)$r['jumlah_rt_rw'];
                                    $sum_kk += (int)$r['jumlah_kk'];
                                    $sum_jiwa += (int)$r['jumlah_jiwa'];
                                    $sum_total_rumah += (int)$r['total_rumah'];
                                    $sum_total_kk += (int)$r['total_kk'];
                                    $sum_total_jiwa += (int)$r['total_jiwa'];
                                    $sum_laki += (int)$r['jumlah_laki'];
                                    $sum_perempuan += (int)$r['jumlah_perempuan'];
                                    $sum_jiwa2 += (int)$r['jumlah_jiwa2'];

                                    $rowJson = htmlspecialchars(json_encode($r), ENT_QUOTES, 'UTF-8');
                                ?>
                                <tr class="text-center data-row">
                                    <td><input type="checkbox" class="checkbox-item" value="<?= $r['id']; ?>"></td>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($r['tahun']); ?></td>
                                    <td class="text-left"><?= htmlspecialchars($r['dusun']); ?></td>
                                    <td><?= (int)$r['jumlah_rt_rw']; ?></td>
                                    <td><?= (int)$r['jumlah_kk']; ?></td>
                                    <td><?= (int)$r['jumlah_jiwa']; ?></td>
                                    <td><?= (int)$r['total_rumah']; ?></td>
                                    <td><?= (int)$r['total_kk']; ?></td>
                                    <td><?= (int)$r['total_jiwa']; ?></td>
                                    <td><?= (int)$r['jumlah_laki']; ?></td>
                                    <td><?= (int)$r['jumlah_perempuan']; ?></td>
                                    <td><strong><?= (int)$r['jumlah_jiwa2']; ?></strong></td>
                                    <td>
                                        <?php if (!empty($r['lampiran'])): ?>
                                            <a class="btn btn-sm btn-info" target="_blank" href="../uploads/infografis/<?= urlencode($r['lampiran']); ?>">
                                                <i class="fa fa-file"></i> Lihat
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($r['dibuat_oleh'] ?? '-'); ?></td>
                                    <td><?= !empty($r['created_at']) ? date('d-m-Y H:i', strtotime($r['created_at'])) : '-'; ?></td>
                                    <td><?= !empty($r['diupdate_pada']) ? date('d-m-Y H:i', strtotime($r['diupdate_pada'])) : '-'; ?></td>
                                    <td class="text-nowrap">
                                        <button class="btn btn-warning btn-sm mr-1" data-toggle="modal" data-target="#modalEdit"
                                            onclick='editData(<?= $rowJson; ?>)'>
                                            <i class="fa fa-edit"></i>
                                        </button>
                                        <button class="btn btn-danger btn-sm" onclick="hapusData(<?= (int)$r['id']; ?>)">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php } ?>

                                <!-- Baris JUMLAH -->
                                <tr class="text-center text-white footer-row" style="background-color:#00114AFF;">
                                    <td colspan="4"><strong>JUMLAH</strong></td>
                                    <td><?= $sum_rt_rw; ?></td>
                                    <td><?= $sum_kk; ?></td>
                                    <td><?= $sum_jiwa; ?></td>
                                    <td><?= $sum_total_rumah; ?></td>
                                    <td><?= $sum_total_kk; ?></td>
                                    <td><?= $sum_total_jiwa; ?></td>
                                    <td><?= $sum_laki; ?></td>
                                    <td><?= $sum_perempuan; ?></td>
                                    <td><strong><?= $sum_jiwa2; ?></strong></td>
                                    <td colspan="5"></td>
                                </tr>

                            </tbody>
                        </table>
                    </div><!-- /table-wrapper -->
                </div><!-- /card-body -->

            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data Infografis</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-3">
                            <label>Tahun <span class="text-danger">*</span></label>
                            <input type="text" name="tahun" class="form-control" placeholder="Contoh: 2025" required>
                        </div>
                        <div class="col-md-9">
                            <label>Dusun <span class="text-danger">*</span></label>
                            <input type="text" name="dusun" class="form-control" placeholder="Nama dusun" required>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-3">
                            <label>Jumlah RT/RW</label>
                            <input type="number" name="jumlah_rt_rw" class="form-control" value="0" min="0">
                        </div>
                        <div class="col-md-3">
                            <label>Jumlah KK</label>
                            <input type="number" name="jumlah_kk" class="form-control" value="0" min="0">
                        </div>
                        <div class="col-md-3">
                            <label>Jumlah Jiwa</label>
                            <input type="number" name="jumlah_jiwa" class="form-control" value="0" min="0">
                        </div>
                        <div class="col-md-3">
                            <label>Total Rumah</label>
                            <input type="number" name="total_rumah" class="form-control" value="0" min="0">
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-md-3">
                            <label>Total KK</label>
                            <input type="number" name="total_kk" class="form-control" value="0" min="0">
                        </div>
                        <div class="col-md-3">
                            <label>Total Jiwa</label>
                            <input type="number" name="total_jiwa" class="form-control" value="0" min="0">
                        </div>
                        <div class="col-md-3">
                            <label>Jumlah Laki-laki</label>
                            <input type="number" name="jumlah_laki" class="form-control" value="0" min="0">
                        </div>
                        <div class="col-md-3">
                            <label>Jumlah Perempuan</label>
                            <input type="number" name="jumlah_perempuan" class="form-control" value="0" min="0">
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-md-3">
                            <label>Jumlah Jiwa (L+P)</label>
                            <input type="number" name="jumlah_jiwa2" class="form-control" placeholder="Kosongkan agar otomatis" min="0">
                            <small class="form-text text-muted">Jika dikosongkan, otomatis = laki-laki + perempuan</small>
                        </div>
                        <div class="col-md-9">
                            <label>Lampiran (opsional)</label>
                            <input type="file" name="lampiran" class="form-control">
                            <small class="form-text text-muted">Format: jpg/jpeg/png/webp/pdf/doc/docx/xls/xlsx</small>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Data Infografis</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">

                    <div class="row">
                        <div class="col-md-3">
                            <label>Tahun <span class="text-danger">*</span></label>
                            <input type="text" name="tahun" id="edit_tahun" class="form-control" required>
                        </div>
                        <div class="col-md-9">
                            <label>Dusun <span class="text-danger">*</span></label>
                            <input type="text" name="dusun" id="edit_dusun" class="form-control" required>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-3">
                            <label>Jumlah RT/RW</label>
                            <input type="number" name="jumlah_rt_rw" id="edit_jumlah_rt_rw" class="form-control" min="0">
                        </div>
                        <div class="col-md-3">
                            <label>Jumlah KK</label>
                            <input type="number" name="jumlah_kk" id="edit_jumlah_kk" class="form-control" min="0">
                        </div>
                        <div class="col-md-3">
                            <label>Jumlah Jiwa</label>
                            <input type="number" name="jumlah_jiwa" id="edit_jumlah_jiwa" class="form-control" min="0">
                        </div>
                        <div class="col-md-3">
                            <label>Total Rumah</label>
                            <input type="number" name="total_rumah" id="edit_total_rumah" class="form-control" min="0">
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-md-3">
                            <label>Total KK</label>
                            <input type="number" name="total_kk" id="edit_total_kk" class="form-control" min="0">
                        </div>
                        <div class="col-md-3">
                            <label>Total Jiwa</label>
                            <input type="number" name="total_jiwa" id="edit_total_jiwa" class="form-control" min="0">
                        </div>
                        <div class="col-md-3">
                            <label>Jumlah Laki-laki</label>
                            <input type="number" name="jumlah_laki" id="edit_jumlah_laki" class="form-control" min="0">
                        </div>
                        <div class="col-md-3">
                            <label>Jumlah Perempuan</label>
                            <input type="number" name="jumlah_perempuan" id="edit_jumlah_perempuan" class="form-control" min="0">
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-md-3">
                            <label>Jumlah Jiwa (L+P)</label>
                            <input type="number" name="jumlah_jiwa2" id="edit_jumlah_jiwa2" class="form-control" min="0">
                        </div>
                        <div class="col-md-9">
                            <label>Ganti Lampiran (opsional)</label>
                            <input type="file" name="lampiran" class="form-control">
                            <small class="form-text text-muted">Jika upload baru, lampiran lama akan diganti</small>
                            <div class="mt-2" id="edit_lampiran_preview"></div>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" name="update" class="btn btn-success">Update</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editData(row){
    // row berisi data 1 baris dari DB
    $('#edit_id').val(row.id);
    $('#edit_tahun').val(row.tahun);
    $('#edit_dusun').val(row.dusun);

    $('#edit_jumlah_rt_rw').val(row.jumlah_rt_rw);
    $('#edit_jumlah_kk').val(row.jumlah_kk);
    $('#edit_jumlah_jiwa').val(row.jumlah_jiwa);

    $('#edit_total_rumah').val(row.total_rumah);
    $('#edit_total_kk').val(row.total_kk);
    $('#edit_total_jiwa').val(row.total_jiwa);

    $('#edit_jumlah_laki').val(row.jumlah_laki);
    $('#edit_jumlah_perempuan').val(row.jumlah_perempuan);
    $('#edit_jumlah_jiwa2').val(row.jumlah_jiwa2);

    if(row.lampiran){
        $('#edit_lampiran_preview').html(
            `<a class="btn btn-sm btn-info" target="_blank" href="../uploads/infografis/${encodeURIComponent(row.lampiran)}">
                <i class="fa fa-file"></i> Lihat Lampiran Saat Ini
            </a>`
        );
    } else {
        $('#edit_lampiran_preview').html(`<span class="text-muted">Tidak ada lampiran.</span>`);
    }
}

function hapusData(id) {
    Swal.fire({
        title: 'Anda yakin akan menghapus data?',
        text: "Data yang dihapus tidak bisa dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location = '?page=infografis&hapus=' + id;
        }
    });
}

// Fungsi untuk update tampilan tombol hapus
function updateDeleteButton() {
    var checkedCount = $('.checkbox-item:checked').length;
    
    if (checkedCount > 0) {
        $('#deleteSelected').show();
        $('#badgeCount').text(checkedCount);
    } else {
        $('#deleteSelected').hide();
    }
}

/* Pilih semua */
$('#select_all').click(function() {
    $('.checkbox-item').prop('checked', this.checked);
    updateDeleteButton();
});

/* Update button saat checkbox item di klik */
$(document).on('click', '.checkbox-item', function() {
    updateDeleteButton();
    
    // Update select_all status
    var totalItems = $('.checkbox-item').length;
    var checkedItems = $('.checkbox-item:checked').length;
    $('#select_all').prop('checked', totalItems === checkedItems);
});

/* Hapus massal */
$('#deleteSelected').click(function() {
    let selected = [];
    $('.checkbox-item:checked').each(function() {
        selected.push($(this).val());
    });

    if (selected.length === 0) {
        Swal.fire({ icon:'warning', title:'Oops', text:'Tidak ada data yang dipilih!' });
        return;
    }

    Swal.fire({
        title: 'Hapus Data Terpilih?',
        text: 'Anda yakin ingin menghapus ' + selected.length + ' data yang terpilih?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post('', { delete_selected: true, ids: selected }, function(resp) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: selected.length + ' data berhasil dihapus!',
                    confirmButtonText: 'OK'
                }).then(() => { location.reload(); });
            });
        }
    });
});

/* ===== Show entries + Search (JUMLAH selalu tampil) ===== */
function isFooterRow($tr) {
    return $tr.hasClass('footer-row');
}

function applyPaging() {
    var perPage = parseInt($('#entriesPerPage').val(), 10);
    var keyword = ($('#searchInput').val() || '').trim().toLowerCase();

    var $allRows = $('#tableBody tr');
    var $dataRows = $allRows.filter('.data-row');
    var $footerRows = $allRows.filter('.footer-row');

    // reset
    $dataRows.hide();

    // rows yang match search
    var $matchRows = $dataRows.filter(function() {
        return $(this).text().toLowerCase().indexOf(keyword) > -1;
    });

    // tampilkan sesuai paging
    $matchRows.slice(0, perPage).show();

    // footer selalu tampil
    $footerRows.show();
}

$('#searchInput').on('keyup', function() {
    applyPaging();
});

$('#entriesPerPage').on('change', function() {
    applyPaging();
});

$(document).ready(function() {
    updateDeleteButton();
    applyPaging();
});
</script>