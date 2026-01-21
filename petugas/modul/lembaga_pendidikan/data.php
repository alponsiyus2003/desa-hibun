<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../config/db.php'; // koneksi database

// Folder upload
$uploadDir = "../uploads/lembaga/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// ================= HAPUS MASSAL =================
if (isset($_POST['delete_selected']) && !empty($_POST['ids'])) {
    $ids = $_POST['ids']; // array ID
    foreach ($ids as $id) {
        $id = mysqli_real_escape_string($conn, $id);
        mysqli_query($conn, "DELETE FROM lembaga_pendidikan WHERE id='$id'");
    }
    echo "ok"; // agar ajax dapat respon
    exit;
}

// ================= TAMBAH DATA =================
if (isset($_POST['simpan'])) {
    $nama_sekolah = mysqli_real_escape_string($conn, $_POST['nama_sekolah']);
    $jumlah_murid = $_POST['jumlah_murid'] ?: 0;
    $tenaga_pengajar = $_POST['tenaga_pengajar'] ?: 0;
    $pns = $_POST['pns'] ?: 0;
    $honorer = $_POST['honorer'] ?: 0;
    $kepemilikan = mysqli_real_escape_string($conn, $_POST['kepemilikan']);
    $terdaftar = mysqli_real_escape_string($conn, $_POST['terdaftar']);
    $akreditasi = mysqli_real_escape_string($conn, $_POST['akreditasi']);

    $dibuat_oleh = $_SESSION['admin_nama'] ?? 'Tidak diketahui';

    $sql = "INSERT INTO lembaga_pendidikan
    (nama_sekolah, jumlah_murid, tenaga_pengajar, pns, honorer, kepemilikan, terdaftar, akreditasi, dibuat_oleh)
    VALUES
    ('$nama_sekolah', '$jumlah_murid', '$tenaga_pengajar', '$pns', '$honorer', '$kepemilikan', '$terdaftar', '$akreditasi', '$dibuat_oleh')";

    mysqli_query($conn, $sql);
    echo "<script>
        Swal.fire({ 
            icon:'success', 
            title:'Berhasil', 
            text:'Data berhasil disimpan!',
            confirmButtonText: 'OK'
        }).then(() => { 
            window.location='?page=lembaga_pendidikan'; 
        });
    </script>";
}

// ================= UPDATE DATA =================
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama_sekolah = mysqli_real_escape_string($conn, $_POST['nama_sekolah']);
    $jumlah_murid = $_POST['jumlah_murid'] ?: 0;
    $tenaga_pengajar = $_POST['tenaga_pengajar'] ?: 0;
    $pns = $_POST['pns'] ?: 0;
    $honorer = $_POST['honorer'] ?: 0;
    $kepemilikan = mysqli_real_escape_string($conn, $_POST['kepemilikan']);
    $terdaftar = mysqli_real_escape_string($conn, $_POST['terdaftar']);
    $akreditasi = mysqli_real_escape_string($conn, $_POST['akreditasi']);

    $sql = "UPDATE lembaga_pendidikan SET
        nama_sekolah='$nama_sekolah',
        jumlah_murid='$jumlah_murid',
        tenaga_pengajar='$tenaga_pengajar',
        pns='$pns',
        honorer='$honorer',
        kepemilikan='$kepemilikan',
        terdaftar='$terdaftar',
        akreditasi='$akreditasi'
        WHERE id='$id'";

    mysqli_query($conn, $sql);
    echo "<script>
        Swal.fire({ 
            icon:'success', 
            title:'Berhasil', 
            text:'Data berhasil diupdate!',
            confirmButtonText: 'OK'
        }).then(() => { 
            window.location='?page=lembaga_pendidikan'; 
        });
    </script>";
}

// ================= HAPUS DATA =================
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM lembaga_pendidikan WHERE id='$id'");
    echo "<script>
        Swal.fire({ 
            icon:'success', 
            title:'Terhapus', 
            text:'Data berhasil dihapus!',
            confirmButtonText: 'OK'
        }).then(() => { 
            window.location='?page=lembaga_pendidikan'; 
        });
    </script>";
}
?>

<style>
/* Header Styling */
.lp-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    padding: 15px;
}

.lp-header h3 {
    margin: 0;
    padding-left: 5px;
}

.lp-actions {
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
    .lp-actions .btn {
        white-space: nowrap;
    }
    
    .btn-text {
        display: inline;
    }
}

/* Mobile */
@media (max-width: 767px) {
    .lp-header {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 12px;
    }
    
    .lp-header h3 {
        width: 100%;
        font-size: 1rem !important;
        text-align: left;
    }
    
    .lp-actions {
        width: 100%;
        justify-content: stretch;
    }
    
    .lp-actions .btn {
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
                    <div class="lp-header">
                        <h3 class="h4 mb-0"><i class="fas fa-school mr-2"></i> Data Lembaga Pendidikan</h3>
                        
                        <div class="lp-actions">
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
                                    <th>Nama Sekolah</th>
                                    <th>Jumlah Murid</th>
                                    <th>Tenaga Pengajar</th>
                                    <th>PNS</th>
                                    <th>Honorer</th>
                                    <th>Kepemilikan</th>
                                    <th>Terdaftar</th>
                                    <th>Akreditasi</th>
                                    <th>Dibuat Oleh</th>
                                    <th>Dibuat Pada</th>
                                    <th>Diperbarui Pada</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tableBody">
                                <?php
                                $no = 1;
                                $total_murid = 0;
                                $total_pengajar = 0;
                                $total_pns = 0;
                                $total_honorer = 0;

                                $q = mysqli_query($conn, "SELECT * FROM lembaga_pendidikan ORDER BY id ASC");
                                while ($r = mysqli_fetch_assoc($q)) {
                                    $total_murid += $r['jumlah_murid'];
                                    $total_pengajar += $r['tenaga_pengajar'];
                                    $total_pns += $r['pns'];
                                    $total_honorer += $r['honorer'];
                                ?>
                                <tr class="text-center">
                                    <td><input type="checkbox" class="checkbox-item" value="<?= $r['id']; ?>"></td>
                                    <td><?= $no++; ?></td>
                                    <td class="text-left"><?= htmlspecialchars($r['nama_sekolah']); ?></td>
                                    <td><?= $r['jumlah_murid']; ?></td>
                                    <td><?= $r['tenaga_pengajar']; ?></td>
                                    <td><?= $r['pns']; ?></td>
                                    <td><?= $r['honorer']; ?></td>
                                    <td><?= htmlspecialchars($r['kepemilikan']); ?></td>
                                    <td><?= htmlspecialchars($r['terdaftar']); ?></td>
                                    <td><?= htmlspecialchars($r['akreditasi']); ?></td>
                                    <td><?= htmlspecialchars($r['dibuat_oleh']); ?></td>
                                    <td><?= date('d-m-Y H:i', strtotime($r['dibuat_pada'])); ?></td>
                                    <td><?= date('d-m-Y H:i', strtotime($r['diperbarui_pada'])); ?></td>
                                    <td class="text-nowrap">
                                        <button class="btn btn-warning btn-sm mr-1" data-toggle="modal" data-target="#modalEdit" 
                                            onclick="editData(
                                                <?= $r['id']; ?>, 
                                                '<?= htmlspecialchars($r['nama_sekolah'], ENT_QUOTES); ?>', 
                                                '<?= $r['jumlah_murid']; ?>', 
                                                '<?= $r['tenaga_pengajar']; ?>', 
                                                '<?= $r['pns']; ?>', 
                                                '<?= $r['honorer']; ?>', 
                                                '<?= htmlspecialchars($r['kepemilikan'], ENT_QUOTES); ?>', 
                                                '<?= htmlspecialchars($r['terdaftar'], ENT_QUOTES); ?>', 
                                                '<?= htmlspecialchars($r['akreditasi'], ENT_QUOTES); ?>'
                                            )">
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
                                    <td><strong><?= $total_murid; ?></strong></td>
                                    <td><strong><?= $total_pengajar; ?></strong></td>
                                    <td><strong><?= $total_pns; ?></strong></td>
                                    <td><strong><?= $total_honorer; ?></strong></td>
                                    <td colspan="7"></td>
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
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data Lembaga Pendidikan</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Sekolah <span class="text-danger">*</span></label>
                        <input type="text" name="nama_sekolah" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Jumlah Murid</label>
                                <input type="number" name="jumlah_murid" class="form-control" value="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tenaga Pengajar</label>
                                <input type="number" name="tenaga_pengajar" class="form-control" value="0">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>PNS</label>
                                <input type="number" name="pns" class="form-control" value="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Honorer</label>
                                <input type="number" name="honorer" class="form-control" value="0">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Kepemilikan</label>
                                <select name="kepemilikan" class="form-control">
                                    <option value="-">-</option>
                                    <option value="Swasta">Swasta</option>
                                    <option value="Pemerintah">Pemerintah</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Terdaftar</label>
                                <input type="text" name="terdaftar" class="form-control" value="Terdaftar">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Akreditasi</label>
                                <input type="text" name="akreditasi" class="form-control" placeholder="Misal: Akreditasi A" value="-">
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
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Data Lembaga Pendidikan</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="form-group">
                        <label>Nama Sekolah <span class="text-danger">*</span></label>
                        <input type="text" name="nama_sekolah" id="edit_nama_sekolah" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Jumlah Murid</label>
                                <input type="number" name="jumlah_murid" id="edit_jumlah_murid" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tenaga Pengajar</label>
                                <input type="number" name="tenaga_pengajar" id="edit_tenaga_pengajar" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>PNS</label>
                                <input type="number" name="pns" id="edit_pns" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Honorer</label>
                                <input type="number" name="honorer" id="edit_honorer" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Kepemilikan</label>
                                <select name="kepemilikan" id="edit_kepemilikan" class="form-control">
                                    <option value="-">-</option>
                                    <option value="Swasta">Swasta</option>
                                    <option value="Pemerintah">Pemerintah</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Terdaftar</label>
                                <input type="text" name="terdaftar" id="edit_terdaftar" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Akreditasi</label>
                                <select name="akreditasi" id="edit_akreditasi" class="form-control">
                                    <option value="-">-</option>
                                    <option value="Akreditasi A">Akreditasi A</option>
                                    <option value="Akreditasi B">Akreditasi B</option>
                                    <option value="Akreditasi B+">Akreditasi B+</option>
                                    <option value="Akreditasi C">Akreditasi C</option>
                                </select>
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
function editData(id, nama_sekolah, jumlah_murid, tenaga_pengajar, pns, honorer, kepemilikan, terdaftar, akreditasi) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_nama_sekolah').value = nama_sekolah;
    document.getElementById('edit_jumlah_murid').value = jumlah_murid;
    document.getElementById('edit_tenaga_pengajar').value = tenaga_pengajar;
    document.getElementById('edit_pns').value = pns;
    document.getElementById('edit_honorer').value = honorer;
    document.getElementById('edit_kepemilikan').value = kepemilikan;
    document.getElementById('edit_terdaftar').value = terdaftar;
    document.getElementById('edit_akreditasi').value = akreditasi;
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
            window.location = '?page=lembaga_pendidikan&hapus=' + id;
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