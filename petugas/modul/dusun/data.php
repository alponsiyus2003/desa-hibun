<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../config/db.php';

// ==== PROSES SIMPAN ====
if (isset($_POST['simpan'])) {
    $nama_dusun  = mysqli_real_escape_string($conn, $_POST['nama_dusun']);
    $dibuat_oleh = mysqli_real_escape_string($conn, $_SESSION['admin_nama'] ?? 'Tidak diketahui');

    $q = mysqli_query($conn, "INSERT INTO dusun (nama_dusun, created_at, dibuat_oleh) 
                              VALUES ('$nama_dusun', NOW(), '$dibuat_oleh')");
    $_SESSION['pesan'] = $q ? "simpan" : "gagal";
    echo "<script>window.location='?page=dusun';</script>";
    exit;
}

// ==== PROSES UPDATE ====
if (isset($_POST['update'])) {
    $id         = intval($_POST['id']);
    $nama_dusun = mysqli_real_escape_string($conn, $_POST['nama_dusun']);

    $q = mysqli_query($conn, "UPDATE dusun SET nama_dusun='$nama_dusun' WHERE id_dusun=$id");
    $_SESSION['pesan'] = $q ? "update" : "gagal";
    echo "<script>window.location='?page=dusun';</script>";
    exit;
}

// ==== PROSES HAPUS SATUAN ====
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $q = mysqli_query($conn, "DELETE FROM dusun WHERE id_dusun=$id");
    $_SESSION['pesan'] = $q ? "hapus" : "gagal";
    echo "<script>window.location='?page=dusun';</script>";
    exit;
}

// ==== PROSES HAPUS TERPILIH ====
if (isset($_POST['hapus_terpilih'])) {
    if (!empty($_POST['pilih'])) {
        foreach ($_POST['pilih'] as $id) {
            mysqli_query($conn, "DELETE FROM dusun WHERE id_dusun=" . intval($id));
        }
        $_SESSION['pesan'] = "hapus_terpilih";
    } else {
        $_SESSION['pesan'] = "gagal";
    }
    echo "<script>window.location='?page=dusun';</script>";
    exit;
}
?>

<style>
/* ===== Header (judul + tombol) ===== */
.dusun-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    padding: 15px;
}

.dusun-header h3 {
    margin: 0;
    padding-left: 5px;
}

.dusun-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    align-items: center;
}

/* ===== Table Controls (Show entries & Search) - TIDAK IKUT SCROLL ===== */
.table-controls-wrapper {
    position: sticky;
    top: 0;
    left: 0;
    background: #fff;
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

/* ===== Hanya tabel yang boleh geser ===== */
.table-wrapper {
    overflow-x: auto;
    position: relative;
}

/* ===== Badge & Delete Button ===== */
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

/* ===== Desktop ===== */
@media (min-width: 768px) {
    .dusun-actions .btn {
        white-space: nowrap;
    }
    
    .btn-text {
        display: inline;
    }
}

/* ===== Mobile ===== */
@media (max-width: 767px) {
    .dusun-header {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 12px;
    }

    .dusun-header h3 {
        width: 100%;
        font-size: 1rem !important;
        text-align: left;
    }

    .dusun-actions {
        width: 100%;
        justify-content: stretch;
    }

    /* tombol jadi 2 kolom */
    .dusun-actions .btn {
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

<!-- TABEL DATA -->
<div class="page-inner">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">

                <!-- Header Card -->
                <div class="card-header table-bordered">
                    <div class="dusun-header">
                        <h3 class="h4 mb-0"><i class="fas fa-users mr-2"></i> Data Dusun</h3>

                        <div class="dusun-actions">
                            <button type="button" id="deleteSelected" class="btn btn-danger btn-sm">
                                <i class="fa fa-trash"></i>
                                <span class="btn-text">Hapus Terpilih</span>
                                <span class="badge-count" id="countSelected">0</span>
                            </button>

                            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#tambahModal">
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
                        <form method="POST" id="form-hapus">
                            <table id="" class="table table-bordered mb-0" style="width:100%">
                                <thead>
                                    <tr class="text-center text-white" style="background-color: #00114AFF;">
                                        <th><input type="checkbox" id="checkAll"></th>
                                        <th>No</th>
                                        <th>Nama Dusun</th>
                                        <th>Dibuat Oleh</th>
                                        <th>Dibuat Pada</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="tableBody">
                                    <?php
                                    $no = 1;
                                    $q = mysqli_query($conn, "SELECT * FROM dusun ORDER BY id_dusun DESC");
                                    while ($d = mysqli_fetch_assoc($q)) {
                                    ?>
                                    <tr class="data-row">
                                        <td class="text-center">
                                            <input type="checkbox" class="checkbox-item" name="pilih[]" value="<?= (int)$d['id_dusun'] ?>">
                                        </td>
                                        <td class="text-center"><?= $no++ ?></td>
                                        <td><?= htmlspecialchars($d['nama_dusun']) ?></td>
                                        <td><?= htmlspecialchars($d['dibuat_oleh']) ?></td>
                                        <td class="text-center"><?= date('d-m-Y H:i', strtotime($d['created_at'])) ?></td>
                                        <td class="text-center text-nowrap">
                                            <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editModal<?= (int)$d['id_dusun'] ?>">
                                                <i class="fa fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-danger btn-sm" onclick="hapusData(<?= (int)$d['id_dusun'] ?>)">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Modal Edit -->
                                    <div class="modal fade" id="editModal<?= (int)$d['id_dusun'] ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="POST">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Dusun</h5>
                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <input type="hidden" name="id" value="<?= (int)$d['id_dusun'] ?>">
                                                        <div class="form-group">
                                                            <label>Nama Dusun</label>
                                                            <input type="text" name="nama_dusun" class="form-control" value="<?= htmlspecialchars($d['nama_dusun']) ?>" required>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                        <button type="submit" name="update" class="btn btn-primary">Update</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <?php } ?>
                                </tbody>
                            </table>
                        </form>
                    </div><!-- /table-wrapper -->
                </div><!-- /card-body -->

            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data Dusun</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Dusun</label>
                        <input type="text" name="nama_dusun" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- SWEETALERT NOTIFIKASI -->
<?php if (isset($_SESSION['pesan'])) { ?>
<script>
<?php if ($_SESSION['pesan'] == "simpan") { ?>
    Swal.fire({ icon:'success', title:'Berhasil', text:'Data berhasil disimpan!', confirmButtonText:'OK' })
    .then(()=>{ window.location='?page=dusun'; });
<?php } elseif ($_SESSION['pesan'] == "update") { ?>
    Swal.fire({ icon:'success', title:'Berhasil', text:'Data berhasil diperbarui!', confirmButtonText:'OK' })
    .then(()=>{ window.location='?page=dusun'; });
<?php } elseif ($_SESSION['pesan'] == "hapus") { ?>
    Swal.fire({ icon:'success', title:'Berhasil', text:'Data berhasil dihapus!', confirmButtonText:'OK' })
    .then(()=>{ window.location='?page=dusun'; });
<?php } elseif ($_SESSION['pesan'] == "hapus_terpilih") { ?>
    Swal.fire({ icon:'success', title:'Berhasil', text:'Data terpilih berhasil dihapus!', confirmButtonText:'OK' })
    .then(()=>{ window.location='?page=dusun'; });
<?php } else { ?>
    Swal.fire({ icon:'error', title:'Gagal', text:'Terjadi kesalahan!', confirmButtonText:'OK' })
    .then(()=>{ window.location='?page=dusun'; });
<?php } ?>
</script>
<?php unset($_SESSION['pesan']); } ?>

<script>
/* ===== Sweetalert hapus satuan ===== */
function hapusData(id){
    Swal.fire({
        title: 'Yakin hapus data ini?',
        text: "Data yang dihapus tidak bisa dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location='?page=dusun&hapus='+id;
        }
    });
}

/* ===== Update tombol hapus terpilih ===== */
function updateDeleteButton() {
    var checkedCount = $('.checkbox-item:checked').length;
    
    if (checkedCount > 0) {
        $('#deleteSelected').show();
        $('#countSelected').text(checkedCount);
    } else {
        $('#deleteSelected').hide();
        $('#countSelected').text('0');
    }
}

/* Pilih semua */
$('#checkAll').on('click', function() {
    $('.checkbox-item').prop('checked', this.checked);
    updateDeleteButton();
});

/* Checkbox individual */
$(document).on('change', '.checkbox-item', function() {
    updateDeleteButton();

    var totalCheckbox = $('.checkbox-item').length;
    var checkedCheckbox = $('.checkbox-item:checked').length;
    $('#checkAll').prop('checked', totalCheckbox === checkedCheckbox);
});

/* Hapus terpilih (AJAX) */
$('#deleteSelected').on('click', function() {
    var selected = [];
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
            $.post('', {hapus_terpilih: true, pilih: selected}, function(resp) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: selected.length + ' data berhasil dihapus!',
                    confirmButtonText: 'OK'
                }).then(() => location.reload());
            });
        }
    });
});

/* ===== Show entries + Search ===== */
function applyPaging() {
    var perPage = parseInt($('#entriesPerPage').val(), 10);
    var keyword = ($('#searchInput').val() || '').trim().toLowerCase();

    var $allRows = $('#tableBody tr.data-row');

    // reset
    $allRows.hide();

    // rows yang match search
    var $matchRows = $allRows.filter(function() {
        return $(this).text().toLowerCase().indexOf(keyword) > -1;
    });

    // tampilkan sesuai paging
    $matchRows.slice(0, perPage).show();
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