<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

use PhpOffice\PhpSpreadsheet\IOFactory;
include '../config/db.php';

// Daftar desa dan agama
$daftar_desa = ["PANCAROBA", "SANGKU", "TAPAH", "CANGKOK MANIS", "PANCAMAJU", "SAIRI"];
$daftar_agama = ["Islam", "Katolik", "Protestan", "Hindu", "Budha", "Konghucu"];

$uploadDir = "../uploads/mutasipenduduk/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

/* ================= TAMBAH DATA ================= */
if (isset($_POST['simpan'])) {
    $agama = $_POST['agama'];
    $desa_array = $_POST['desa'];
    $laki_laki_array = $_POST['laki_laki'];
    $perempuan_array = $_POST['perempuan'];
    $dibuat_oleh = $_SESSION['admin_nama'] ?? 'Tidak diketahui';

    $success = true;
    
    for ($i = 0; $i < count($desa_array); $i++) {
        $desa = mysqli_real_escape_string($conn, $desa_array[$i]);
        $laki_laki = (int)$laki_laki_array[$i];
        $perempuan = (int)$perempuan_array[$i];
        
        $sql = "INSERT INTO agama_desa (desa, agama, laki_laki, perempuan, dibuat_oleh, dibuat_pada, diupdate_pada)
                VALUES ('$desa', '".mysqli_real_escape_string($conn, $agama)."', $laki_laki, $perempuan, 
                        '".mysqli_real_escape_string($conn, $dibuat_oleh)."', NOW(), NOW())";
        
        if (!mysqli_query($conn, $sql)) {
            $success = false;
            break;
        }
    }
    
    if ($success) {
        echo "<script>
            Swal.fire({ icon:'success', title:'Berhasil', text:'Data berhasil disimpan!', confirmButtonText:'OK' })
            .then(() => { window.location='?page=agama'; });
        </script>";
    } else {
        echo "<script>
            Swal.fire({ icon:'error', title:'Gagal', text:'Terjadi kesalahan saat menyimpan data!' });
        </script>";
    }
}

/* ================= UPDATE DATA ================= */
if (isset($_POST['update'])) {
    $agama_lama = $_POST['agama_lama'];
    $agama_baru = $_POST['agama'];
    $desa_array = $_POST['desa'];
    $laki_laki_array = $_POST['laki_laki'];
    $perempuan_array = $_POST['perempuan'];
    
    $success = true;
    
    // Jika agama berubah, hapus data lama
    if ($agama_lama != $agama_baru) {
        mysqli_query($conn, "DELETE FROM agama_desa WHERE agama='".mysqli_real_escape_string($conn, $agama_lama)."'");
    }
    
    // Insert atau update data baru
    for ($i = 0; $i < count($desa_array); $i++) {
        $desa = mysqli_real_escape_string($conn, $desa_array[$i]);
        $laki_laki = (int)$laki_laki_array[$i];
        $perempuan = (int)$perempuan_array[$i];
        
        $check = mysqli_query($conn, "SELECT id FROM agama_desa WHERE agama='".mysqli_real_escape_string($conn, $agama_baru)."' AND desa='$desa'");
        
        if (mysqli_num_rows($check) > 0) {
            $query = "UPDATE agama_desa SET laki_laki=$laki_laki, perempuan=$perempuan, diupdate_pada=NOW() 
                      WHERE agama='".mysqli_real_escape_string($conn, $agama_baru)."' AND desa='$desa'";
        } else {
            $query = "INSERT INTO agama_desa (desa, agama, laki_laki, perempuan, dibuat_oleh, dibuat_pada, diupdate_pada) 
                      VALUES ('$desa', '".mysqli_real_escape_string($conn, $agama_baru)."', $laki_laki, $perempuan, 
                              '".mysqli_real_escape_string($conn, $_SESSION['admin_nama'])."', NOW(), NOW())";
        }
        
        if (!mysqli_query($conn, $query)) {
            $success = false;
            break;
        }
    }
    
    if ($success) {
        echo "<script>
            Swal.fire({ icon:'success', title:'Berhasil', text:'Data berhasil diupdate!', confirmButtonText:'OK' })
            .then(() => { window.location='?page=agama'; });
        </script>";
    } else {
        echo "<script>
            Swal.fire({ icon:'error', title:'Gagal', text:'Terjadi kesalahan saat mengupdate data!' });
        </script>";
    }
}

/* ================= HAPUS DATA ================= */
if (isset($_GET['hapus'])) {
    $agama = mysqli_real_escape_string($conn, $_GET['hapus']);
    mysqli_query($conn, "DELETE FROM agama_desa WHERE agama='$agama'");
    echo "<script>
        Swal.fire({ icon:'success', title:'Terhapus', text:'Data berhasil dihapus!', confirmButtonText:'OK' })
        .then(() => { window.location='?page=agama'; });
    </script>";
}

/* ================= HAPUS MASSAL ================= */
if (isset($_POST['delete_selected']) && !empty($_POST['ids'])) {
    $ids = $_POST['ids'];
    foreach ($ids as $agama) {
        $agama = mysqli_real_escape_string($conn, $agama);
        mysqli_query($conn, "DELETE FROM agama_desa WHERE agama='$agama'");
    }
    echo "ok";
    exit;
}

// Ambil data dan struktur ulang berdasarkan agama
$query = $conn->query("SELECT * FROM agama_desa ORDER BY agama, desa");
$data = [];
while ($row = $query->fetch_assoc()) {
    $data[$row['agama']][$row['desa']] = $row;
}
?>

<style>
/* ===== Header (judul + tombol) ===== */
.ag-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.6rem;
    width: 100%;
}

.ag-title {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    min-width: 0;
    padding-left: 8px;
}

.ag-title h3 {
    margin: 0;
    font-size: 1.25rem;
    line-height: 1.2;
    white-space: normal;
}

.ag-actions {
    display: flex;
    flex-wrap: wrap;
    justify-content: flex-end;
    gap: 0.5rem;
}

.ag-actions .btn {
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
    color: #080808ff;
    font-weight: bold;
    padding: 3px 10px;
    border-radius: 12px;
    margin-left: 5px;
    font-size: 13px;
}

/* Fix untuk modal */
.modal-backdrop {
    z-index: 1040 !important;
}

.modal {
    z-index: 1050 !important;
}

/* Pastikan tombol aksi bisa diklik */
.table td {
    position: relative;
    z-index: 1;
}

.btn {
    position: relative;
    z-index: 10;
    pointer-events: auto !important;
}

/* ===== Mobile ===== */
@media (max-width: 767px) {
    .ag-header {
        flex-direction: column;
        align-items: stretch;
    }

    .ag-title {
        width: 100%;
        justify-content: flex-start;
        text-align: left;
        padding-left: 10px;
    }

    .ag-actions {
        justify-content: space-between;
    }

    /* tombol jadi 2 kolom */
    .ag-actions .btn {
        flex: 1 1 calc(50% - 0.5rem);
        min-width: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    /* hapus terpilih full width */
    #deleteSelected {
        flex: 1 1 100% !important;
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
                    <div class="ag-header">
                        <div class="ag-title">
                            <i class="fas fa-praying-hands"></i>
                            <h3>Data Agama</h3>
                        </div>

                        <div class="ag-actions">
                            <button id="deleteSelected" class="btn btn-danger btn-sm">
                                <i class="fa fa-trash"></i> Hapus Terpilih
                                <span class="badge-count" id="badgeCount">0</span>
                            </button>

                            <a href="?page=agama&act=export" class="btn btn-success btn-sm">
                                <i class="fa fa-download"></i> Export
                            </a>

                            <button class="btn btn-info btn-sm" data-toggle="modal" data-target="#modalImport">
                                <i class="fa fa-upload"></i> Import Excel
                            </button>

                            <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambah">
                                <i class="fa fa-plus"></i> Tambah Data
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
                                <tr class="text-center text-white" style="background-color: #00114AFF;">
                                    <th rowspan="2"><input type="checkbox" id="select_all"></th>
                                    <th rowspan="2">AGAMA</th>
                                    <?php foreach ($daftar_desa as $desa): ?>
                                        <th colspan="2"><?= $desa ?></th>
                                    <?php endforeach; ?>
                                    <th colspan="3">JUMLAH</th>
                                    <th rowspan="2">Dibuat Oleh</th>
                                    <th rowspan="2">Dibuat Pada</th>
                                    <th rowspan="2">Diupdate Pada</th>
                                    <th rowspan="2">Aksi</th>
                                </tr>
                                <tr class="text-center text-white" style="background-color: #00114AFF;">
                                    <?php foreach ($daftar_desa as $desa): ?>
                                        <th>L</th>
                                        <th>P</th>
                                    <?php endforeach; ?>
                                    <th>L</th>
                                    <th>P</th>
                                    <th>L+P</th>
                                </tr>
                            </thead>
                            <tbody id="tableBody">
                                <?php foreach ($daftar_agama as $agama): 
                                    if (!isset($data[$agama])) continue;
                                ?>
                                <tr class="text-center data-row">
                                    <td><input type="checkbox" class="checkbox-item" value="<?= $agama ?>"></td>
                                    <td><?= $agama ?></td>
                                    <?php 
                                    $totalL = $totalP = 0;
                                    $dibuat_oleh = '';
                                    $dibuat_pada = '';
                                    $diupdate_pada = '';
                                    
                                    foreach ($daftar_desa as $desa): 
                                        $l = isset($data[$agama][$desa]) ? $data[$agama][$desa]['laki_laki'] : 0;
                                        $p = isset($data[$agama][$desa]) ? $data[$agama][$desa]['perempuan'] : 0;
                                        $totalL += $l;
                                        $totalP += $p;
                                        
                                        // Ambil info tracking dari salah satu desa (biasanya sama untuk satu agama)
                                        if (empty($dibuat_oleh) && isset($data[$agama][$desa])) {
                                            $dibuat_oleh = $data[$agama][$desa]['dibuat_oleh'];
                                            $dibuat_pada = $data[$agama][$desa]['dibuat_pada'];
                                            $diupdate_pada = $data[$agama][$desa]['diupdate_pada'];
                                        }
                                    ?>
                                        <td><?= $l ?></td>
                                        <td><?= $p ?></td>
                                    <?php endforeach; ?>
                                    <td><b><?= $totalL ?></b></td>
                                    <td><b><?= $totalP ?></b></td>
                                    <td><b><?= $totalL + $totalP ?></b></td>
                                    <td><?= htmlspecialchars($dibuat_oleh) ?></td>
                                    <td><?= $dibuat_pada ? date('d-m-Y H:i', strtotime($dibuat_pada)) : '-' ?></td>
                                    <td><?= $diupdate_pada ? date('d-m-Y H:i', strtotime($diupdate_pada)) : '-' ?></td>
                                    <td class="text-nowrap">
                                        <button type="button" class="btn btn-warning btn-sm mr-1 btn-edit-data" data-agama="<?= htmlspecialchars($agama) ?>">
                                            <i class="fa fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger btn-sm btn-hapus-data" data-agama="<?= htmlspecialchars($agama) ?>">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>

                                <!-- Baris JUMLAH -->
                                <tr class="text-center text-white footer-row" style="background-color: #00114AFF;">
                                    <th colspan="2">JUMLAH</th>
                                    <?php 
                                    $grandTotalL = $grandTotalP = 0;
                                    foreach ($daftar_desa as $desa) {
                                        $sumL = $sumP = 0;
                                        foreach ($data as $agamaData) {
                                            $sumL += isset($agamaData[$desa]) ? $agamaData[$desa]['laki_laki'] : 0;
                                            $sumP += isset($agamaData[$desa]) ? $agamaData[$desa]['perempuan'] : 0;
                                        }
                                        echo "<th>{$sumL}</th><th>{$sumP}</th>";
                                        $grandTotalL += $sumL;
                                        $grandTotalP += $sumP;
                                    }
                                    echo "<th>{$grandTotalL}</th><th>{$grandTotalP}</th>";
                                    $grandAll = $grandTotalL + $grandTotalP;
                                    echo "<th>{$grandAll}</th>";
                                    ?>
                                    <th colspan="4"></th>
                                </tr>

                                <!-- Baris TOTAL -->
                                <tr class="text-center text-white footer-row" style="background-color: #00114AFF;">
                                    <th colspan="2">TOTAL</th>
                                    <?php 
                                    foreach ($daftar_desa as $desa) {
                                        $sumL = $sumP = 0;
                                        foreach ($data as $agamaData) {
                                            $sumL += isset($agamaData[$desa]) ? $agamaData[$desa]['laki_laki'] : 0;
                                            $sumP += isset($agamaData[$desa]) ? $agamaData[$desa]['perempuan'] : 0;
                                        }
                                        $desaTotal = $sumL + $sumP;
                                        echo "<th colspan='2'>{$desaTotal}</th>";
                                    }
                                    echo "<th colspan='3'>{$grandAll}</th>";
                                    ?>
                                    <th colspan="4"></th>
                                </tr>
                            </tbody>
                        </table>
                    </div><!-- /table-wrapper -->
                </div><!-- /card-body -->
            </div>
        </div>
    </div>
</div>

<!-- Modal Import -->
<div class="modal fade" id="modalImport">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Import Excel</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Pilih File Excel</label>
                        <input type="file" name="excel_file" class="form-control" accept=".xlsx,.xls">
                        <small class="text-muted">*Format: .xlsx atau .xls</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" name="import_excel" class="btn btn-info">Import</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form method="POST" action="" id="formTambah">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalTambahLabel">Tambah Data Agama</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Agama <span class="text-danger">*</span></label>
                        <select name="agama" class="form-control" required>
                            <option value="">-- Pilih Agama --</option>
                            <?php foreach ($daftar_agama as $agama): ?>
                                <option value="<?= $agama ?>"><?= $agama ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <hr>
                    <h6 class="mb-3">Data per Desa</h6>
                    <div class="row">
                        <?php foreach ($daftar_desa as $desa): ?>
                            <div class="col-md-6 border p-3 mb-2">
                                <h6 class="text-primary"><?= $desa ?></h6>
                                <input type="hidden" name="desa[]" value="<?= $desa ?>">
                                <div class="form-group">
                                    <label>Laki-laki</label>
                                    <input type="number" name="laki_laki[]" class="form-control" min="0" value="0" required>
                                </div>
                                <div class="form-group">
                                    <label>Perempuan</label>
                                    <input type="number" name="perempuan[]" class="form-control" min="0" value="0" required>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fa fa-times"></i> Batal
                    </button>
                    <button type="submit" name="simpan" class="btn btn-primary">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1" role="dialog" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form method="POST" action="" id="formEdit">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title" id="modalEditLabel">Edit Data Agama</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Agama <span class="text-danger">*</span></label>
                        <input type="hidden" name="agama_lama" id="edit_agama_lama">
                        <select name="agama" id="edit_agama" class="form-control" required>
                            <option value="">-- Pilih Agama --</option>
                            <?php foreach ($daftar_agama as $agama): ?>
                                <option value="<?= $agama ?>"><?= $agama ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted"><i class="fa fa-info-circle"></i> Anda bisa mengubah nama agama</small>
                    </div>
                    <hr>
                    <h6 class="mb-3">Data per Desa</h6>
                    <div class="row" id="editFormContainer">
                        <!-- Will be filled by JavaScript -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" id="btnBatalEdit">
                        <i class="fa fa-times"></i> Batal
                    </button>
                    <button type="submit" name="update" class="btn btn-warning text-white">
                        <i class="fa fa-save"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Data dari PHP
const dataAgama = <?= json_encode($data) ?>;
const daftarDesa = <?= json_encode($daftar_desa) ?>;
const daftarAgama = <?= json_encode($daftar_agama) ?>;

console.log('Data Agama loaded:', dataAgama);
console.log('Daftar Desa loaded:', daftarDesa);

// Fungsi untuk edit data
function editData(agama) {
    console.log('Edit data dipanggil untuk:', agama);
    
    // Tutup semua modal yang terbuka
    $('.modal').modal('hide');
    $('.modal-backdrop').remove();
    $('body').removeClass('modal-open').css('padding-right', '');
    
    // Tunggu sebentar
    setTimeout(function() {
        // Set nilai agama lama (hidden) dan agama (dropdown)
        $('#edit_agama_lama').val(agama);
        $('#edit_agama').val(agama);
        console.log('Agama di-set ke:', agama);
        
        // Generate form untuk setiap desa
        let html = '';
        daftarDesa.forEach(function(desa) {
            const l = dataAgama[agama] && dataAgama[agama][desa] ? dataAgama[agama][desa].laki_laki : 0;
            const p = dataAgama[agama] && dataAgama[agama][desa] ? dataAgama[agama][desa].perempuan : 0;
            
            html += '<div class="col-md-6 border p-3 mb-2">';
            html += '<h6 class="text-warning"><i class="fa fa-map-marker-alt"></i> ' + desa + '</h6>';
            html += '<input type="hidden" name="desa[]" value="' + desa + '">';
            html += '<div class="form-group">';
            html += '<label>Laki-laki</label>';
            html += '<input type="number" name="laki_laki[]" class="form-control" value="' + l + '" min="0" required>';
            html += '</div>';
            html += '<div class="form-group">';
            html += '<label>Perempuan</label>';
            html += '<input type="number" name="perempuan[]" class="form-control" value="' + p + '" min="0" required>';
            html += '</div>';
            html += '</div>';
        });
        
        $('#editFormContainer').html(html);
        console.log('Form container diisi');
        
        // Buka modal
        $('#modalEdit').modal('show');
        console.log('Modal edit dibuka');
    }, 300);
}

// Fungsi hapus data
function hapusData(agama) {
    console.log('Hapus data dipanggil untuk:', agama);
    
    Swal.fire({
        title: 'Anda yakin akan menghapus data?',
        text: "Data agama " + agama + " akan dihapus!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        cancelButtonText: 'Batal',
        confirmButtonText: 'Ya, Hapus!'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location = "?page=agama&hapus=" + encodeURIComponent(agama);
        }
    });
}

// Fungsi untuk update tampilan tombol hapus
function updateDeleteButton() {
    let count = $('.checkbox-item:checked').length;
    if (count > 0) {
        $('#deleteSelected').show();
        $('#badgeCount').text(count);
    } else {
        $('#deleteSelected').hide();
        $('#select_all').prop('checked', false);
    }
}

/* ===== Show entries + Search (JUMLAH & TOTAL selalu tampil) ===== */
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

// Document ready
$(document).ready(function() {
    console.log('Document ready');
    
    /* ========== EVENT DELEGATION UNTUK TOMBOL EDIT & HAPUS ========== */
    
    // Handler untuk tombol EDIT menggunakan event delegation
    $(document).on('click', '.btn-edit-data', function(e) {
        e.preventDefault();
        e.stopPropagation();
        const agama = $(this).data('agama');
        console.log('Tombol edit diklik untuk:', agama);
        editData(agama);
    });
    
    // Handler untuk tombol HAPUS menggunakan event delegation
    $(document).on('click', '.btn-hapus-data', function(e) {
        e.preventDefault();
        e.stopPropagation();
        const agama = $(this).data('agama');
        console.log('Tombol hapus diklik untuk:', agama);
        hapusData(agama);
    });
    
    /* ========== HANDLER UNTUK MODAL ========== */
    
    // Handler untuk tombol close (X) di semua modal
    $(document).on('click', '.modal .close', function(e) {
        e.preventDefault();
        $(this).closest('.modal').modal('hide');
    });
    
    // Handler untuk tombol dengan data-dismiss="modal"
    $(document).on('click', 'button[data-dismiss="modal"]', function(e) {
        e.preventDefault();
        $(this).closest('.modal').modal('hide');
    });
    
    // Bersihkan backdrop saat modal ditutup
    $('.modal').on('hidden.bs.modal', function () {
        $('.modal-backdrop').remove();
        $('body').removeClass('modal-open').css('padding-right', '');
    });
    
    // Reset form saat modal ditutup
    $('#modalTambah').on('hidden.bs.modal', function () {
        $('#formTambah')[0].reset();
    });
    
    $('#modalEdit').on('hidden.bs.modal', function () {
        $('#editFormContainer').html('');
        $('#edit_agama').val('');
        $('#edit_agama_lama').val('');
    });
    
    /* ========== CHECKBOX & HAPUS MASSAL ========== */
    
    // Pilih semua checkbox
    $('#select_all').on('click', function() {
        $('.checkbox-item').prop('checked', this.checked);
        updateDeleteButton();
    });
    
    // Update saat checkbox individual diklik
    $(document).on('change', '.checkbox-item', function() {
        updateDeleteButton();
        
        // Update select_all status
        var totalItems = $('.checkbox-item').length;
        var checkedItems = $('.checkbox-item:checked').length;
        $('#select_all').prop('checked', totalItems === checkedItems);
    });
    
    // Hapus massal
    $('#deleteSelected').on('click', function() {
        let selected = [];
        $('.checkbox-item:checked').each(function() {
            selected.push($(this).val());
        });
        
        if (selected.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Oops',
                text: 'Tidak ada data yang dipilih!'
            });
            return;
        }
        
        Swal.fire({
            title: 'Anda yakin?',
            text: 'Anda akan menghapus ' + selected.length + ' data agama yang terpilih!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('', {delete_selected: true, ids: selected}, function(resp) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: selected.length + ' data agama berhasil dihapus!',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location = '?page=agama';
                    });
                });
            }
        });
    });
    
    /* ========== SHOW ENTRIES & SEARCH ========== */
    $('#searchInput').on('keyup', function() {
        applyPaging();
    });

    $('#entriesPerPage').on('change', function() {
        applyPaging();
    });
    
    // Initial
    updateDeleteButton();
    applyPaging();
    
    console.log('Semua event handler terpasang');
});
</script>