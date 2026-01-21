<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../config/db.php'; // koneksi database

// ================= HAPUS MASSAL =================
if (isset($_POST['delete_selected']) && !empty($_POST['ids'])) {
    $ids = $_POST['ids']; // array ID
    foreach ($ids as $id) {
        $id = mysqli_real_escape_string($conn, $id);
        mysqli_query($conn, "DELETE FROM etnis WHERE id='$id'");
    }
    echo "ok"; // agar ajax dapat respon
    exit;
}

// ================= TAMBAH DATA =================
if (isset($_POST['simpan'])) {
    $nama_etnis = $_POST['nama_etnis'];
    $pancaroba_l = $_POST['pancaroba_l'] ?: 0;
    $pancaroba_p = $_POST['pancaroba_p'] ?: 0;
    $sangku_l = $_POST['sangku_l'] ?: 0;
    $sangku_p = $_POST['sangku_p'] ?: 0;
    $tapah_l = $_POST['tapah_l'] ?: 0;
    $tapah_p = $_POST['tapah_p'] ?: 0;
    $pancamaju_l = $_POST['pancamaju_l'] ?: 0;
    $pancamaju_p = $_POST['pancamaju_p'] ?: 0;
    $cangkok_manis_l = $_POST['cangkok_manis_l'] ?: 0;
    $cangkok_manis_p = $_POST['cangkok_manis_p'] ?: 0;
    $sairi_l = $_POST['sairi_l'] ?: 0;
    $sairi_p = $_POST['sairi_p'] ?: 0;
    
    $jumlah_l = $pancaroba_l + $sangku_l + $tapah_l + $pancamaju_l + $cangkok_manis_l + $sairi_l;
    $jumlah_p = $pancaroba_p + $sangku_p + $tapah_p + $pancamaju_p + $cangkok_manis_p + $sairi_p;
    $total = $jumlah_l + $jumlah_p;

    $dibuat_oleh = $_SESSION['admin_nama'] ?? 'Tidak diketahui';

    $sql = "INSERT INTO etnis
    (nama_etnis, pancaroba_l, pancaroba_p, sangku_l, sangku_p, tapah_l, tapah_p, 
     pancamaju_l, pancamaju_p, cangkok_manis_l, cangkok_manis_p, sairi_l, sairi_p, 
     jumlah_l, jumlah_p, total, dibuat_oleh, dibuat_pada, diupdate_pada)
    VALUES
    ('$nama_etnis', '$pancaroba_l', '$pancaroba_p', '$sangku_l', '$sangku_p', '$tapah_l', '$tapah_p',
     '$pancamaju_l', '$pancamaju_p', '$cangkok_manis_l', '$cangkok_manis_p', '$sairi_l', '$sairi_p',
     '$jumlah_l', '$jumlah_p', '$total', '$dibuat_oleh', NOW(), NOW())";

    mysqli_query($conn, $sql);
    echo "<script>
        Swal.fire({ 
            icon:'success', 
            title:'Berhasil', 
            text:'Data berhasil disimpan!', 
            confirmButtonText:'OK' 
        }).then(() => { 
            window.location='?page=etnis'; 
        });
    </script>";
}

// ================= UPDATE DATA =================
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama_etnis = $_POST['nama_etnis'];
    $pancaroba_l = $_POST['pancaroba_l'] ?: 0;
    $pancaroba_p = $_POST['pancaroba_p'] ?: 0;
    $sangku_l = $_POST['sangku_l'] ?: 0;
    $sangku_p = $_POST['sangku_p'] ?: 0;
    $tapah_l = $_POST['tapah_l'] ?: 0;
    $tapah_p = $_POST['tapah_p'] ?: 0;
    $pancamaju_l = $_POST['pancamaju_l'] ?: 0;
    $pancamaju_p = $_POST['pancamaju_p'] ?: 0;
    $cangkok_manis_l = $_POST['cangkok_manis_l'] ?: 0;
    $cangkok_manis_p = $_POST['cangkok_manis_p'] ?: 0;
    $sairi_l = $_POST['sairi_l'] ?: 0;
    $sairi_p = $_POST['sairi_p'] ?: 0;
    
    $jumlah_l = $pancaroba_l + $sangku_l + $tapah_l + $pancamaju_l + $cangkok_manis_l + $sairi_l;
    $jumlah_p = $pancaroba_p + $sangku_p + $tapah_p + $pancamaju_p + $cangkok_manis_p + $sairi_p;
    $total = $jumlah_l + $jumlah_p;

    $sql = "UPDATE etnis SET
        nama_etnis='$nama_etnis',
        pancaroba_l='$pancaroba_l',
        pancaroba_p='$pancaroba_p',
        sangku_l='$sangku_l',
        sangku_p='$sangku_p',
        tapah_l='$tapah_l',
        tapah_p='$tapah_p',
        pancamaju_l='$pancamaju_l',
        pancamaju_p='$pancamaju_p',
        cangkok_manis_l='$cangkok_manis_l',
        cangkok_manis_p='$cangkok_manis_p',
        sairi_l='$sairi_l',
        sairi_p='$sairi_p',
        jumlah_l='$jumlah_l',
        jumlah_p='$jumlah_p',
        total='$total',
        diupdate_pada=NOW()
        WHERE id='$id'";

    mysqli_query($conn, $sql);
    echo "<script>
        Swal.fire({ 
            icon:'success', 
            title:'Berhasil', 
            text:'Data berhasil diupdate!', 
            confirmButtonText:'OK' 
        }).then(() => { 
            window.location='?page=etnis'; 
        });
    </script>";
}

// ================= HAPUS DATA =================
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM etnis WHERE id='$id'");
    echo "<script>
        Swal.fire({ 
            icon:'success', 
            title:'Terhapus', 
            text:'Data berhasil dihapus!', 
            confirmButtonText:'OK' 
        }).then(() => { 
            window.location='?page=etnis'; 
        });
    </script>";
}
?>

<style>
/* Header Styling */
.etnis-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    padding: 15px;
}

.etnis-header h3 {
    margin: 0;
    padding-left: 5px;
}

.etnis-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    align-items: center;
}

/* Table Controls (Show Entries & Search) - FIXED */
.table-controls-wrapper {
    position: sticky;
    top: 0;
    left: 0;
    background: white;
    z-index: 100;
    padding: 12px 15px;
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

/* Table wrapper untuk scroll */
.table-wrapper {
    overflow-x: auto;
    position: relative;
}

.badge-count {
    background-color: white;
    color: #0e0d0dff;
    font-weight: bold;
    padding: 2px 8px;
    border-radius: 10px;
    margin-left: 5px;
    font-size: 12px;
}

#deleteSelected {
    display: none;
}

/* Desktop */
@media (min-width: 768px) {
    .etnis-actions .btn {
        white-space: nowrap;
    }
    
    .btn-text {
        display: inline;
    }
}

/* Mobile */
@media (max-width: 767px) {
    .etnis-header {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 12px;
    }
    
    .etnis-header h3 {
        width: 100%;
        font-size: 1rem !important;
        text-align: left;
    }
    
    .etnis-actions {
        width: 100%;
        justify-content: stretch;
    }
    
    .etnis-actions .btn {
        flex: 1 1 calc(50% - 4px);
        min-width: 0;
        font-size: 0.75rem;
        padding: 8px 10px;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
    }
    
    /* Tombol Hapus Terpilih full width */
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
    
    /* Table Controls Mobile */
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

<!-- Tabel -->
<div class="page-inner">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <!-- Header Card -->
                <div class="card-header table-bordered">
                    <div class="etnis-header">
                        <h3 class="h4 mb-0"><i class="fas fa-users mr-2"></i> Data Penduduk Berdasarkan Etnis</h3>
                        
                        <div class="etnis-actions">
                            <button class="btn btn-danger btn-sm" id="deleteSelected">
                                <i class="fa fa-trash"></i>
                                <span class="btn-text">Hapus Terpilih</span>
                                <span class="badge-count" id="badgeCount">0</span>
                            </button>
                            
                            <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambah">
                                <i class="fa fa-plus"></i>
                                <span class="btn-text">Tambah Data</span>
                            </button>
                            
                            <a href="?page=etnis&act=export" class="btn btn-success btn-sm">
                                <i class="fa fa-download"></i>
                                <span class="btn-text">Export</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Body -->
                <div class="card-body table-bordered p-0">
                    <!-- Table Controls (Show Entries & Search) -->
                    <div class="table-controls-wrapper">
                        <div class="show-entries">
                            <label class="mb-0">Show
                                <select id="entriesPerPage" class="form-control form-control-sm d-inline-block" style="width: auto;">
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
                    
                    <!-- Table Wrapper (hanya tabel yang scroll) -->
                    <div class="table-wrapper">
                        <table id="basic-datatables" class="table table-bordered mb-0" style="width:100%">
                            <thead>
                                <tr class="text-center text-white" style="background-color: #00114AFF;">
                                    <th rowspan="2"><input type="checkbox" id="select_all"></th>
                                    <th rowspan="2">No</th>
                                    <th rowspan="2">Etnis</th>
                                    <th colspan="2">Pancaroba</th>
                                    <th colspan="2">Sangku</th>
                                    <th colspan="2">Tapah</th>
                                    <th colspan="2">Cangkok Manis</th>
                                    <th colspan="2">Panca Maju</th>
                                    <th colspan="2">Sairi</th>
                                    <th colspan="2">Jumlah</th>
                                    <th rowspan="2">Total</th>
                                    <th rowspan="2">Dibuat Oleh</th>
                                    <th rowspan="2">Dibuat Pada</th>
                                    <th rowspan="2">Update Terakhir</th>
                                    <th rowspan="2">Aksi</th>
                                </tr>
                                <tr class="text-center text-white" style="background-color: #00114AFF;">
                                    <th>L</th><th>P</th>
                                    <th>L</th><th>P</th>
                                    <th>L</th><th>P</th>
                                    <th>L</th><th>P</th>
                                    <th>L</th><th>P</th>
                                    <th>L</th><th>P</th>
                                    <th>L</th><th>P</th>
                                </tr>
                            </thead>
                            <tbody id="tableBody">
                                <?php
                                $no = 1;
                                $total_pancaroba_l = 0; $total_pancaroba_p = 0;
                                $total_sangku_l = 0; $total_sangku_p = 0;
                                $total_tapah_l = 0; $total_tapah_p = 0;
                                $total_pancamaju_l = 0; $total_pancamaju_p = 0;
                                $total_cangkok_manis_l = 0; $total_cangkok_manis_p = 0;
                                $total_sairi_l = 0; $total_sairi_p = 0;
                                $total_jumlah_l = 0; $total_jumlah_p = 0;
                                $grand_total = 0;

                                $q = mysqli_query($conn, "SELECT * FROM etnis ORDER BY id ASC");
                                while ($r = mysqli_fetch_assoc($q)) {
                                    $total_pancaroba_l += $r['pancaroba_l'];
                                    $total_pancaroba_p += $r['pancaroba_p'];
                                    $total_sangku_l += $r['sangku_l'];
                                    $total_sangku_p += $r['sangku_p'];
                                    $total_tapah_l += $r['tapah_l'];
                                    $total_tapah_p += $r['tapah_p'];
                                    $total_pancamaju_l += $r['pancamaju_l'];
                                    $total_pancamaju_p += $r['pancamaju_p'];
                                    $total_cangkok_manis_l += $r['cangkok_manis_l'];
                                    $total_cangkok_manis_p += $r['cangkok_manis_p'];
                                    $total_sairi_l += $r['sairi_l'];
                                    $total_sairi_p += $r['sairi_p'];
                                    $total_jumlah_l += $r['jumlah_l'];
                                    $total_jumlah_p += $r['jumlah_p'];
                                    $grand_total += $r['total'];
                                ?>
                                <tr class="text-center">
                                    <td><input type="checkbox" class="checkbox-item" value="<?= $r['id']; ?>"></td>
                                    <td><?= $no++; ?></td>
                                    <td class="text-left"><?= htmlspecialchars($r['nama_etnis']); ?></td>
                                    <td><?= $r['pancaroba_l']; ?></td>
                                    <td><?= $r['pancaroba_p']; ?></td>
                                    <td><?= $r['sangku_l']; ?></td>
                                    <td><?= $r['sangku_p']; ?></td>
                                    <td><?= $r['tapah_l']; ?></td>
                                    <td><?= $r['tapah_p']; ?></td>
                                    <td><?= $r['cangkok_manis_l']; ?></td>
                                    <td><?= $r['cangkok_manis_p']; ?></td>
                                    <td><?= $r['pancamaju_l']; ?></td>
                                    <td><?= $r['pancamaju_p']; ?></td>
                                    <td><?= $r['sairi_l']; ?></td>
                                    <td><?= $r['sairi_p']; ?></td>
                                    <td><?= $r['jumlah_l']; ?></td>
                                    <td><?= $r['jumlah_p']; ?></td>
                                    <td><strong><?= $r['total']; ?></strong></td>
                                    <td><?= htmlspecialchars($r['dibuat_oleh']); ?></td>
                                    <td><?= date('d-m-Y H:i', strtotime($r['dibuat_pada'])); ?></td>
                                    <td><?= date('d-m-Y H:i', strtotime($r['diupdate_pada'])); ?></td>
                                    <td class="text-nowrap">
                                        <button class="btn btn-warning btn-sm mr-1" data-toggle="modal" data-target="#modalEdit" 
                                            onclick="editData(<?= $r['id']; ?>, '<?= htmlspecialchars($r['nama_etnis'], ENT_QUOTES); ?>', 
                                            <?= $r['pancaroba_l']; ?>, <?= $r['pancaroba_p']; ?>,
                                            <?= $r['sangku_l']; ?>, <?= $r['sangku_p']; ?>,
                                            <?= $r['tapah_l']; ?>, <?= $r['tapah_p']; ?>,
                                            <?= $r['pancamaju_l']; ?>, <?= $r['pancamaju_p']; ?>,
                                            <?= $r['cangkok_manis_l']; ?>, <?= $r['cangkok_manis_p']; ?>,
                                            <?= $r['sairi_l']; ?>, <?= $r['sairi_p']; ?>)">
                                            <i class="fa fa-edit"></i>
                                        </button>
                                        <button class="btn btn-danger btn-sm" onclick="hapusData(<?= $r['id']; ?>)">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php } ?>

                                <!-- Baris JUMLAH -->
                                <tr class="text-center text-white footer-row" style="background-color: #00114AFF;">
                                    <td colspan="3"><strong>JUMLAH</strong></td>
                                    <td><strong><?= $total_pancaroba_l; ?></strong></td>
                                    <td><strong><?= $total_pancaroba_p; ?></strong></td>
                                    <td><strong><?= $total_sangku_l; ?></strong></td>
                                    <td><strong><?= $total_sangku_p; ?></strong></td>
                                    <td><strong><?= $total_tapah_l; ?></strong></td>
                                    <td><strong><?= $total_tapah_p; ?></strong></td>
                                    <td><strong><?= $total_cangkok_manis_l; ?></strong></td>
                                    <td><strong><?= $total_cangkok_manis_p; ?></strong></td>
                                    <td><strong><?= $total_pancamaju_l; ?></strong></td>
                                    <td><strong><?= $total_pancamaju_p; ?></strong></td>
                                    <td><strong><?= $total_sairi_l; ?></strong></td>
                                    <td><strong><?= $total_sairi_p; ?></strong></td>
                                    <td><strong><?= $total_jumlah_l; ?></strong></td>
                                    <td><strong><?= $total_jumlah_p; ?></strong></td>
                                    <td><strong><?= $grand_total; ?></strong></td>
                                    <td colspan="4"></td>
                                </tr>
                                
                                <!-- Baris TOTAL -->
                                <tr class="text-center footer-row" style="background-color: #f0f0f0;">
                                    <td colspan="3"><strong>TOTAL</strong></td>
                                    <td colspan="2"><strong><?= $total_pancaroba_l + $total_pancaroba_p; ?></strong></td>
                                    <td colspan="2"><strong><?= $total_sangku_l + $total_sangku_p; ?></strong></td>
                                    <td colspan="2"><strong><?= $total_tapah_l + $total_tapah_p; ?></strong></td>
                                    <td colspan="2"><strong><?= $total_cangkok_manis_l + $total_cangkok_manis_p; ?></strong></td>
                                    <td colspan="2"><strong><?= $total_pancamaju_l + $total_pancamaju_p; ?></strong></td>
                                    <td colspan="2"><strong><?= $total_sairi_l + $total_sairi_p; ?></strong></td>
                                    <td colspan="2"></td>
                                    <td><strong><?= $grand_total; ?></strong></td>
                                    <td colspan="4"></td>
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
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data Etnis</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Etnis <span class="text-danger">*</span></label>
                        <input type="text" name="nama_etnis" class="form-control" required>
                    </div>
                    
                    <h6 class="mt-3 mb-2"><strong>Pancaroba</strong></h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Laki-laki</label>
                                <input type="number" name="pancaroba_l" class="form-control" value="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Perempuan</label>
                                <input type="number" name="pancaroba_p" class="form-control" value="0">
                            </div>
                        </div>
                    </div>
                    
                    <h6 class="mt-3 mb-2"><strong>Sangku</strong></h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Laki-laki</label>
                                <input type="number" name="sangku_l" class="form-control" value="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Perempuan</label>
                                <input type="number" name="sangku_p" class="form-control" value="0">
                            </div>
                        </div>
                    </div>
                    
                    <h6 class="mt-3 mb-2"><strong>Tapah</strong></h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Laki-laki</label>
                                <input type="number" name="tapah_l" class="form-control" value="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Perempuan</label>
                                <input type="number" name="tapah_p" class="form-control" value="0">
                            </div>
                        </div>
                    </div>
                    
                    <h6 class="mt-3 mb-2"><strong>Cangkok Manis</strong></h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Laki-laki</label>
                                <input type="number" name="cangkok_manis_l" class="form-control" value="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Perempuan</label>
                                <input type="number" name="cangkok_manis_p" class="form-control" value="0">
                            </div>
                        </div>
                    </div>
                    
                    <h6 class="mt-3 mb-2"><strong>Panca Maju</strong></h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Laki-laki</label>
                                <input type="number" name="pancamaju_l" class="form-control" value="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Perempuan</label>
                                <input type="number" name="pancamaju_p" class="form-control" value="0">
                            </div>
                        </div>
                    </div>
                    
                    <h6 class="mt-3 mb-2"><strong>Sairi</strong></h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Laki-laki</label>
                                <input type="number" name="sairi_l" class="form-control" value="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Perempuan</label>
                                <input type="number" name="sairi_p" class="form-control" value="0">
                            </div>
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
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Data Etnis</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="form-group">
                        <label>Nama Etnis <span class="text-danger">*</span></label>
                        <input type="text" name="nama_etnis" id="edit_nama_etnis" class="form-control" required>
                    </div>
                    
                    <h6 class="mt-3 mb-2"><strong>Pancaroba</strong></h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Laki-laki</label>
                                <input type="number" name="pancaroba_l" id="edit_pancaroba_l" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Perempuan</label>
                                <input type="number" name="pancaroba_p" id="edit_pancaroba_p" class="form-control">
                            </div>
                        </div>
                    </div>
                    
                    <h6 class="mt-3 mb-2"><strong>Sangku</strong></h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Laki-laki</label>
                                <input type="number" name="sangku_l" id="edit_sangku_l" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Perempuan</label>
                                <input type="number" name="sangku_p" id="edit_sangku_p" class="form-control">
                            </div>
                        </div>
                    </div>
                    
                    <h6 class="mt-3 mb-2"><strong>Tapah</strong></h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Laki-laki</label>
                                <input type="number" name="tapah_l" id="edit_tapah_l" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Perempuan</label>
                                <input type="number" name="tapah_p" id="edit_tapah_p" class="form-control">
                            </div>
                        </div>
                    </div>
                    
                    <h6 class="mt-3 mb-2"><strong>Cangkok Manis</strong></h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Laki-laki</label>
                                <input type="number" name="cangkok_manis_l" id="edit_cangkok_manis_l" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Perempuan</label>
                                <input type="number" name="cangkok_manis_p" id="edit_cangkok_manis_p" class="form-control">
                            </div>
                        </div>
                    </div>
                    
                    <h6 class="mt-3 mb-2"><strong>Panca Maju</strong></h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Laki-laki</label>
                                <input type="number" name="pancamaju_l" id="edit_pancamaju_l" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Perempuan</label>
                                <input type="number" name="pancamaju_p" id="edit_pancamaju_p" class="form-control">
                            </div>
                        </div>
                    </div>
                    
                    <h6 class="mt-3 mb-2"><strong>Sairi</strong></h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Laki-laki</label>
                                <input type="number" name="sairi_l" id="edit_sairi_l" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Perempuan</label>
                                <input type="number" name="sairi_p" id="edit_sairi_p" class="form-control">
                            </div>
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
function editData(id, nama_etnis, pancaroba_l, pancaroba_p, sangku_l, sangku_p, 
                  tapah_l, tapah_p, pancamaju_l, pancamaju_p, cangkok_manis_l, 
                  cangkok_manis_p, sairi_l, sairi_p) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_nama_etnis').value = nama_etnis;
    document.getElementById('edit_pancaroba_l').value = pancaroba_l;
    document.getElementById('edit_pancaroba_p').value = pancaroba_p;
    document.getElementById('edit_sangku_l').value = sangku_l;
    document.getElementById('edit_sangku_p').value = sangku_p;
    document.getElementById('edit_tapah_l').value = tapah_l;
    document.getElementById('edit_tapah_p').value = tapah_p;
    document.getElementById('edit_pancamaju_l').value = pancamaju_l;
    document.getElementById('edit_pancamaju_p').value = pancamaju_p;
    document.getElementById('edit_cangkok_manis_l').value = cangkok_manis_l;
    document.getElementById('edit_cangkok_manis_p').value = cangkok_manis_p;
    document.getElementById('edit_sairi_l').value = sairi_l;
    document.getElementById('edit_sairi_p').value = sairi_p;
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
            window.location = '?page=etnis&hapus=' + id;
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
        Swal.fire({
            icon:'warning', 
            title:'Oops', 
            text:'Tidak ada data yang dipilih!',
            confirmButtonText: 'OK'
        });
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
            $.post('', {delete_selected: true, ids: selected}, function(resp) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: selected.length + ' data berhasil dihapus',
                    confirmButtonText: 'OK'
                }).then(() => {
                    location.reload();
                });
            });
        }
    });
});

/* ===== Show entries + Search (JUMLAH & TOTAL selalu tampil) ===== */
function isFooterRow($tr) {
    return $tr.hasClass('footer-row') || $tr.find('td[colspan="3"]').length > 0;
}

function applyPaging() {
    var perPage = parseInt($('#entriesPerPage').val(), 10);
    var keyword = ($('#searchInput').val() || '').trim().toLowerCase();
    
    var $allRows = $('#tableBody tr');
    var $dataRows = $allRows.filter(function(){ return !isFooterRow($(this)); });
    var $footerRows = $allRows.filter(function(){ return isFooterRow($(this)); });
    
    // reset
    $dataRows.hide();
    
    // rows yang match search
    var $matchRows = $dataRows.filter(function(){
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