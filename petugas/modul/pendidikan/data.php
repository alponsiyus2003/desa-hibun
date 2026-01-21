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
        mysqli_query($conn, "DELETE FROM pendidikan WHERE id='$id'");
    }
    echo "ok"; // agar ajax dapat respon
    exit;
}

// ================= TAMBAH DATA =================
if (isset($_POST['simpan'])) {
    $nama_pendidikan = $_POST['nama_pendidikan'];
    $pancaroba       = $_POST['pancaroba'] ?: 0;
    $sangku          = $_POST['sangku'] ?: 0;
    $tapah           = $_POST['tapah'] ?: 0;
    $pancamaju       = $_POST['pancamaju'] ?: 0;
    $cangkok_manis   = $_POST['cangkok_manis'] ?: 0;
    $sairi           = $_POST['sairi'] ?: 0;
    $jumlah          = $pancaroba + $sangku + $tapah + $pancamaju + $cangkok_manis + $sairi;

    $dibuat_oleh = $_SESSION['admin_nama'] ?? 'Tidak diketahui';

    $sql = "INSERT INTO pendidikan
    (nama_pendidikan, pancaroba, sangku, tapah, pancamaju, cangkok_manis, sairi, jumlah, dibuat_oleh, dibuat_pada, diupdate_pada)
    VALUES
    ('$nama_pendidikan', '$pancaroba', '$sangku', '$tapah', '$pancamaju', '$cangkok_manis', '$sairi', '$jumlah', '$dibuat_oleh', NOW(), NOW())";

    mysqli_query($conn, $sql);
    echo "<script>
        Swal.fire({ 
            icon:'success', 
            title:'Berhasil', 
            text:'Data berhasil disimpan!',
            confirmButtonText: 'OK'
        }).then(() => { 
            window.location='?page=pendidikan'; 
        });
    </script>";
}

// ================= UPDATE DATA =================
if (isset($_POST['update'])) {
    $id              = $_POST['id'];
    $nama_pendidikan = $_POST['nama_pendidikan'];
    $pancaroba       = $_POST['pancaroba'] ?: 0;
    $sangku          = $_POST['sangku'] ?: 0;
    $tapah           = $_POST['tapah'] ?: 0;
    $pancamaju       = $_POST['pancamaju'] ?: 0;
    $cangkok_manis   = $_POST['cangkok_manis'] ?: 0;
    $sairi           = $_POST['sairi'] ?: 0;
    $jumlah          = $pancaroba + $sangku + $tapah + $pancamaju + $cangkok_manis + $sairi;

    $sql = "UPDATE pendidikan SET
        nama_pendidikan='$nama_pendidikan',
        pancaroba='$pancaroba',
        sangku='$sangku',
        tapah='$tapah',
        pancamaju='$pancamaju',
        cangkok_manis='$cangkok_manis',
        sairi='$sairi',
        jumlah='$jumlah',
        diupdate_pada=NOW()
        WHERE id='$id'";

    mysqli_query($conn, $sql);
    echo "<script>
        Swal.fire({ 
            icon:'success', 
            title:'Berhasil', 
            text:'Data berhasil diupdate!',
            confirmButtonText: 'OK'
        }).then(() => { 
            window.location='?page=pendidikan'; 
        });
    </script>";
}

// ================= HAPUS DATA =================
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM pendidikan WHERE id='$id'");
    echo "<script>
        Swal.fire({ 
            icon:'success', 
            title:'Terhapus', 
            text:'Data berhasil dihapus!',
            confirmButtonText: 'OK'
        }).then(() => { 
            window.location='?page=pendidikan'; 
        });
    </script>";
}
?>

<style>
/* Header Styling */
.pdk-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    padding: 15px;
}

.pdk-header h3 {
    margin: 0;
    padding-left: 5px;
}

.pdk-actions {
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
    .pdk-actions .btn {
        white-space: nowrap;
    }
    
    .btn-text {
        display: inline;
    }
}

/* Mobile */
@media (max-width: 767px) {
    .pdk-header {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 12px;
    }
    
    .pdk-header h3 {
        width: 100%;
        font-size: 1rem !important;
        text-align: left;
    }
    
    .pdk-actions {
        width: 100%;
        justify-content: stretch;
    }
    
    .pdk-actions .btn {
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
                    <div class="pdk-header">
                        <h3 class="h4 mb-0"><i class="fas fa-graduation-cap mr-2"></i> Data Penduduk Berdasarkan Pendidikan</h3>
                        
                        <div class="pdk-actions">
                            <button class="btn btn-danger btn-sm" id="deleteSelected">
                                <i class="fa fa-trash"></i>
                                <span class="btn-text">Hapus Terpilih</span>
                                <span class="badge-count" id="badgeCount">0</span>
                            </button>
                            
                            <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambah">
                                <i class="fa fa-plus"></i>
                                <span class="btn-text">Tambah Data</span>
                            </button>
                            
                            <a href="?page=pendidikan&act=export" class="btn btn-success btn-sm">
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
                                    <th><input type="checkbox" id="select_all"></th>
                                    <th>No</th>
                                    <th>Pendidikan</th>
                                    <th>Pancaroba</th>
                                    <th>Sangku</th>
                                    <th>Tapah</th>
                                    <th>Pancamaju</th>
                                    <th>Cangkok Manis</th>
                                    <th>Sairi</th>
                                    <th>Jumlah</th>
                                    <th>Dibuat Oleh</th>
                                    <th>Dibuat Pada</th>
                                    <th>Update Terakhir</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tableBody">
                                <?php
                                $no = 1;
                                $total_pancaroba = 0;
                                $total_sangku = 0;
                                $total_tapah = 0;
                                $total_pancamaju = 0;
                                $total_cangkok_manis = 0;
                                $total_sairi = 0;
                                $total_jumlah = 0;

                                $q = mysqli_query($conn, "SELECT * FROM pendidikan ORDER BY id ASC");
                                while ($r = mysqli_fetch_assoc($q)) {
                                    $total_pancaroba += $r['pancaroba'];
                                    $total_sangku += $r['sangku'];
                                    $total_tapah += $r['tapah'];
                                    $total_pancamaju += $r['pancamaju'];
                                    $total_cangkok_manis += $r['cangkok_manis'];
                                    $total_sairi += $r['sairi'];
                                    $total_jumlah += $r['jumlah'];
                                ?>
                                <tr class="text-center">
                                    <td><input type="checkbox" class="checkbox-item" value="<?= $r['id']; ?>"></td>
                                    <td><?= $no++; ?></td>
                                    <td class="text-left"><?= htmlspecialchars($r['nama_pendidikan']); ?></td>
                                    <td><?= $r['pancaroba']; ?></td>
                                    <td><?= $r['sangku']; ?></td>
                                    <td><?= $r['tapah']; ?></td>
                                    <td><?= $r['pancamaju']; ?></td>
                                    <td><?= $r['cangkok_manis']; ?></td>
                                    <td><?= $r['sairi']; ?></td>
                                    <td><?= $r['jumlah']; ?></td>
                                    <td><?= htmlspecialchars($r['dibuat_oleh']); ?></td>
                                    <td><?= date('d-m-Y H:i', strtotime($r['dibuat_pada'])); ?></td>
                                    <td><?= date('d-m-Y H:i', strtotime($r['diupdate_pada'])); ?></td>
                                    <td class="text-nowrap">
                                        <button class="btn btn-warning btn-sm mr-1" data-toggle="modal" data-target="#modalEdit" 
                                            onclick="editData(<?= $r['id']; ?>, '<?= htmlspecialchars($r['nama_pendidikan'], ENT_QUOTES); ?>', <?= $r['pancaroba']; ?>, <?= $r['sangku']; ?>, <?= $r['tapah']; ?>, <?= $r['pancamaju']; ?>, <?= $r['cangkok_manis']; ?>, <?= $r['sairi']; ?>)">
                                            <i class="fa fa-edit"></i>
                                        </button>
                                        <button class="btn btn-danger btn-sm" onclick="hapusData(<?= $r['id']; ?>)">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php } ?>

                                <!-- Baris JUMLAH -->
                                <tr class="text-center text-white" style="background-color: #00114AFF;">
                                    <td colspan="3"><strong>JUMLAH</strong></td>
                                    <td><strong><?= $total_pancaroba; ?></strong></td>
                                    <td><strong><?= $total_sangku; ?></strong></td>
                                    <td><strong><?= $total_tapah; ?></strong></td>
                                    <td><strong><?= $total_pancamaju; ?></strong></td>
                                    <td><strong><?= $total_cangkok_manis; ?></strong></td>
                                    <td><strong><?= $total_sairi; ?></strong></td>
                                    <td><strong><?= $total_jumlah; ?></strong></td>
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
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data Pendidikan</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Pendidikan <span class="text-danger">*</span></label>
                        <input type="text" name="nama_pendidikan" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Pancaroba</label>
                                <input type="number" name="pancaroba" class="form-control" value="0">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Sangku</label>
                                <input type="number" name="sangku" class="form-control" value="0">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Tapah</label>
                                <input type="number" name="tapah" class="form-control" value="0">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Pancamaju</label>
                                <input type="number" name="pancamaju" class="form-control" value="0">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Cangkok Manis</label>
                                <input type="number" name="cangkok_manis" class="form-control" value="0">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Sairi</label>
                                <input type="number" name="sairi" class="form-control" value="0">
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
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Data Pendidikan</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="form-group">
                        <label>Pendidikan <span class="text-danger">*</span></label>
                        <input type="text" name="nama_pendidikan" id="edit_nama_pendidikan" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Pancaroba</label>
                                <input type="number" name="pancaroba" id="edit_pancaroba" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Sangku</label>
                                <input type="number" name="sangku" id="edit_sangku" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Tapah</label>
                                <input type="number" name="tapah" id="edit_tapah" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Pancamaju</label>
                                <input type="number" name="pancamaju" id="edit_pancamaju" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Cangkok Manis</label>
                                <input type="number" name="cangkok_manis" id="edit_cangkok_manis" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Sairi</label>
                                <input type="number" name="sairi" id="edit_sairi" class="form-control">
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
function editData(id, nama_pendidikan, pancaroba, sangku, tapah, pancamaju, cangkok_manis, sairi) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_nama_pendidikan').value = nama_pendidikan;
    document.getElementById('edit_pancaroba').value = pancaroba;
    document.getElementById('edit_sangku').value = sangku;
    document.getElementById('edit_tapah').value = tapah;
    document.getElementById('edit_pancamaju').value = pancamaju;
    document.getElementById('edit_cangkok_manis').value = cangkok_manis;
    document.getElementById('edit_sairi').value = sairi;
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
            window.location = '?page=pendidikan&hapus=' + id;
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

/* ===== Show entries + Search (JUMLAH selalu tampil) ===== */
function isFooterRow($tr) {
    var firstTd = $tr.find('td:first');
    return !!(firstTd.length && firstTd.attr('colspan'));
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