<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../config/db.php';
require_once '../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;

// Daftar desa (biar konsisten urutannya)
$daftar_desa = ["PANCAROBA", "SANGKU", "TAPAH", "CANGKOK MANIS", "PANCAMAJU", "SAIRI"];

// ================= HAPUS MASSAL =================
if (isset($_POST['delete_selected']) && !empty($_POST['ids'])) {
    $ids = $_POST['ids']; // array umur_label
    foreach ($ids as $umur_label) {
        $umur_label = mysqli_real_escape_string($conn, $umur_label);
        mysqli_query($conn, "DELETE FROM umur_penduduk WHERE umur_label='$umur_label'");
    }
    echo "ok";
    exit;
}

// ================= TAMBAH DATA =================
if (isset($_POST['simpan'])) {
    $umur_label = $_POST['umur_label'];
    $desa_array = $_POST['desa'];
    $laki_laki_array = $_POST['laki_laki'];
    $perempuan_array = $_POST['perempuan'];
    $created_by = $_SESSION['username'] ?? $_SESSION['admin_nama'] ?? 'admin';
    
    $success = true;
    
    // Loop untuk setiap desa
    for ($i = 0; $i < count($desa_array); $i++) {
        $desa = mysqli_real_escape_string($conn, $desa_array[$i]);
        $laki_laki = (int)$laki_laki_array[$i];
        $perempuan = (int)$perempuan_array[$i];
        
        $query = "INSERT INTO umur_penduduk (umur_label, desa, laki_laki, perempuan, created_by, created_at, updated_at) 
                  VALUES ('$umur_label', '$desa', $laki_laki, $perempuan, '$created_by', NOW(), NOW())";
        
        if (!mysqli_query($conn, $query)) {
            $success = false;
            break;
        }
    }
    
    if ($success) {
       echo "<script>
    Swal.fire({ 
        icon:'success', 
        title:'Berhasil', 
        text:'Data berhasil disimpan!',
        confirmButtonText: 'OK'
    }).then(() => { 
        window.location='?page=umur'; 
    });
</script>";
    } else {
        echo "<script>
            Swal.fire({ icon:'error', title:'Gagal', text:'Terjadi kesalahan saat menyimpan data!' });
        </script>";
    }
}

// ================= UPDATE DATA =================
if (isset($_POST['update'])) {
    $umur_label = $_POST['umur_label'];
    $desa_array = $_POST['desa'];
    $laki_laki_array = $_POST['laki_laki'];
    $perempuan_array = $_POST['perempuan'];
    $updated_by = $_SESSION['username'] ?? $_SESSION['admin_nama'] ?? 'admin';
    
    $success = true;
    
    // Loop untuk setiap desa
    for ($i = 0; $i < count($desa_array); $i++) {
        $desa = mysqli_real_escape_string($conn, $desa_array[$i]);
        $laki_laki = (int)$laki_laki_array[$i];
        $perempuan = (int)$perempuan_array[$i];
        
        // Cek apakah data sudah ada
        $check = mysqli_query($conn, "SELECT id FROM umur_penduduk WHERE umur_label='$umur_label' AND desa='$desa'");
        
        if (mysqli_num_rows($check) > 0) {
            // Update jika sudah ada
            $query = "UPDATE umur_penduduk 
                      SET laki_laki=$laki_laki, perempuan=$perempuan, updated_at=NOW() 
                      WHERE umur_label='$umur_label' AND desa='$desa'";
        } else {
            // Insert jika belum ada
            $query = "INSERT INTO umur_penduduk (umur_label, desa, laki_laki, perempuan, created_by, created_at, updated_at) 
                      VALUES ('$umur_label', '$desa', $laki_laki, $perempuan, '$updated_by', NOW(), NOW())";
        }
        
        if (!mysqli_query($conn, $query)) {
            $success = false;
            break;
        }
    }
    
    if ($success) {
        echo "<script>
    Swal.fire({ 
        icon:'success', 
        title:'Berhasil', 
        text:'Data berhasil diupdate!',
        confirmButtonText: 'OK'
    }).then(() => { 
        window.location='?page=umur'; 
    });
</script>";
    } else {
        echo "<script>
            Swal.fire({ icon:'error', title:'Gagal', text:'Terjadi kesalahan saat mengupdate data!' });
        </script>";
    }
}

// ================= HAPUS DATA =================
if (isset($_GET['hapus'])) {
    $umur_label = mysqli_real_escape_string($conn, $_GET['hapus']);
    mysqli_query($conn, "DELETE FROM umur_penduduk WHERE umur_label='$umur_label'");
   echo "<script>
    Swal.fire({ 
        icon:'success', 
        title:'Terhapus', 
        text:'Data berhasil dihapus!',
        confirmButtonText: 'OK'
    }).then(() => { 
        window.location='?page=umur'; 
    });
</script>";
}

// Ambil data dari DB
$query = $conn->query("SELECT * FROM umur_penduduk ORDER BY umur_label, desa");
$data = [];
while ($row = $query->fetch_assoc()) {
    $data[$row['umur_label']][$row['desa']] = $row;
}
?>

<style>
/* ===== Container dengan padding seperti pindah_datang ===== */
.umur-container {
    padding: 20px 15px;
}

/* ===== Header (judul + tombol) ===== */
.umur-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: .6rem;
    width: 100%;
}

.umur-title {
    display: flex;
    align-items: center;
    gap: .5rem;
    min-width: 0;
    padding-left: 8px;
}

.umur-title h3 {
    margin: 0;
    font-size: 1.25rem;
    line-height: 1.2;
    white-space: normal;
}

.umur-actions {
    display: flex;
    flex-wrap: wrap;
    justify-content: flex-end;
    gap: .5rem;
}

.umur-actions .btn {
    white-space: nowrap;
}

/* ===== Table Controls (Show entries & Search) - FIXED POSITION ===== */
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

.badge-count {
    background-color: white;
    color: #090909ff;
    font-weight: bold;
    padding: 2px 8px;
    border-radius: 10px;
    margin-left: 5px;
    font-size: 12px;
}

#deleteSelected {
    display: none;
}

/* ===== Mobile ===== */
@media (max-width: 767px) {
    .umur-container {
        padding: 15px 10px;
    }

    .umur-header {
        flex-direction: column;
        align-items: stretch;
    }

    .umur-title {
        width: 100%;
        justify-content: flex-start;
        text-align: left;
        padding-left: 10px;
    }

    .umur-actions {
        justify-content: space-between;
    }

    /* tombol jadi 2 kolom */
    .umur-actions .btn {
        flex: 1 1 calc(50% - .5rem);
        min-width: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-size: 0.8rem;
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

    .show-entries,
    .search-box {
        width: 100%;
        justify-content: space-between;
    }

    .search-box input {
        width: 100%;
        flex: 1;
    }
}
</style>

<!-- Tabel dengan container padding -->
<div class="umur-container">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
  
      <!-- Header Card -->
      <div class="card-header table-bordered">
        <div class="umur-header">
          <div class="umur-title">
            <i class="fas fa-users"></i>
            <h3>Data Jumlah Umur Penduduk</h3>
          </div>

          <div class="umur-actions">
            <button class="btn btn-danger btn-sm" id="deleteSelected">
              <i class="fa fa-trash"></i> Hapus Terpilih 
              <span class="badge-count" id="badgeCount">0</span>
            </button>

            <a href="?page=pindah_datang&act=export" class="btn btn-success btn-sm">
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
          <table id="" class="table table-bordered mb-0" style="width:100%">
            <thead>
              <tr class="text-center text-white" style="background-color: #00114AFF;">
                <th rowspan="2"><input type="checkbox" id="checkAll"></th>
                <th rowspan="2">UMUR/Thn</th>
                <?php foreach ($daftar_desa as $desa): ?>
                  <th colspan="2"><?= $desa ?></th>
                <?php endforeach; ?>
                <th colspan="2">JUMLAH</th>
                <th rowspan="2">Dibuat Oleh</th>
                <th rowspan="2">Dibuat Pada</th>
                <th rowspan="2">Update Terakhir</th>
                <th rowspan="2">Aksi</th>
              </tr>
              <tr class="text-center text-white" style="background-color: #00114AFF;">
                <?php foreach ($daftar_desa as $desa): ?>
                  <th>L</th>
                  <th>P</th>
                <?php endforeach; ?>
                <th>L</th>
                <th>P</th>
              </tr>
            </thead>
            <tbody id="tableBody">
              <?php foreach ($data as $umur => $desaData): ?>
              <tr>
                <td><input type="checkbox" class="checkItem" value="<?= $umur ?>"></td>
                <td><?= $umur ?></td>
                <?php 
                $totalL = $totalP = 0;
                $created_by = '';
                $created_at = '';
                $updated_at = '';
                
                foreach ($daftar_desa as $desa): 
                    $l = isset($desaData[$desa]) ? $desaData[$desa]['laki_laki'] : 0;
                    $p = isset($desaData[$desa]) ? $desaData[$desa]['perempuan'] : 0;
                    $totalL += $l;
                    $totalP += $p;
                    
                    // Ambil info created_by dari salah satu desa
                    if (empty($created_by) && isset($desaData[$desa])) {
                        $created_by = $desaData[$desa]['created_by'];
                        $created_at = $desaData[$desa]['created_at'];
                        $updated_at = $desaData[$desa]['updated_at'];
                    }
                ?>
                  <td><?= $l ?></td>
                  <td><?= $p ?></td>
                <?php endforeach; ?>
                <td><b><?= $totalL ?></b></td>
                <td><b><?= $totalP ?></b></td>
                <td><?= htmlspecialchars($created_by) ?></td>
                <td><?= $created_at ? date('d-m-Y H:i', strtotime($created_at)) : '-' ?></td>
                <td><?= $updated_at ? date('d-m-Y H:i', strtotime($updated_at)) : '-' ?></td>
                
                <td class="text-nowrap">
                  <button class="btn btn-warning btn-sm mr-1" onclick="editData('<?= htmlspecialchars($umur) ?>')">
                    <i class="fa fa-edit"></i>
                  </button>
                  <button class="btn btn-danger btn-sm" onclick="hapusData('<?= htmlspecialchars($umur) ?>')">
                    <i class="fa fa-trash"></i>
                  </button>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>

            <tfoot>
              <tr class="text-center text-white" style="background-color: #00114AFF;">
                <th colspan="2" class="text-center">JUMLAH</th>
                <?php 
                $grandTotalL = $grandTotalP = 0;
                foreach ($daftar_desa as $desa) {
                    $sumL = $sumP = 0;
                    foreach ($data as $desaData) {
                        $sumL += isset($desaData[$desa]) ? $desaData[$desa]['laki_laki'] : 0;
                        $sumP += isset($desaData[$desa]) ? $desaData[$desa]['perempuan'] : 0;
                    }
                    echo "<th>{$sumL}</th><th>{$sumP}</th>";
                    $grandTotalL += $sumL;
                    $grandTotalP += $sumP;
                }
                echo "<th>{$grandTotalL}</th><th>{$grandTotalP}</th>";
                ?>
                <th colspan="4"></th>
              </tr>
              <tr style="background-color:#00114AFF; color:#00114AFF;">
                <th colspan="2" class="text-center">TOTAL</th>
                <?php 
                foreach ($daftar_desa as $desa) {
                    $sumL = $sumP = 0;
                    foreach ($data as $desaData) {
                        $sumL += isset($desaData[$desa]) ? $desaData[$desa]['laki_laki'] : 0;
                        $sumP += isset($desaData[$desa]) ? $desaData[$desa]['perempuan'] : 0;
                    }
                    $desaTotal = $sumL + $sumP;
                    echo "<th colspan='2' class='text-center'>{$desaTotal}</th>";
                }
                $grandAll = $grandTotalL + $grandTotalP;
                echo "<th colspan='2' class='text-center'>{$grandAll}</th>";
                ?>
                <th colspan="4"></th>
              </tr>
            </tfoot>
          </table>
        </div><!-- /table-wrapper -->
      </div><!-- /card-body -->

    </div>
  </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title">Tambah Data Umur Penduduk</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <div class="form-group">
              <label>Umur/Thn</label>
              <input type="text" name="umur_label" class="form-control" required>
          </div>
          <div class="row">
            <?php foreach ($daftar_desa as $desa): ?>
              <div class="col-md-6 border p-2">
                <h6><?= $desa ?></h6>
                <input type="hidden" name="desa[]" value="<?= $desa ?>">
                <div class="form-group">
                    <label>Laki-laki</label>
                    <input type="number" name="laki_laki[]" class="form-control" value="0" required>
                </div>
                <div class="form-group">
                    <label>Perempuan</label>
                    <input type="number" name="perempuan[]" class="form-control" value="0" required>
                </div>
              </div>
            <?php endforeach; ?>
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
<div class="modal fade" id="modalEdit" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST">
        <div class="modal-header bg-warning text-white">
          <h5 class="modal-title">Edit Data Umur Penduduk</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <div class="form-group">
              <label>Umur/Thn</label>
              <input type="text" name="umur_label" id="edit_umur_label" class="form-control" readonly>
          </div>
          <div class="row" id="editFormContainer">
            <!-- Will be filled by JavaScript -->
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="update" class="btn btn-warning">Update</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Script -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Data untuk edit
const dataUmur = <?= json_encode($data) ?>;
const daftarDesa = <?= json_encode($daftar_desa) ?>;

function editData(umur) {
    $('#edit_umur_label').val(umur);
    
    let html = '';
    daftarDesa.forEach(desa => {
        const l = dataUmur[umur] && dataUmur[umur][desa] ? dataUmur[umur][desa].laki_laki : 0;
        const p = dataUmur[umur] && dataUmur[umur][desa] ? dataUmur[umur][desa].perempuan : 0;
        
        html += `
            <div class="col-md-6 border p-2">
                <h6>${desa}</h6>
                <input type="hidden" name="desa[]" value="${desa}">
                <div class="form-group">
                    <label>Laki-laki</label>
                    <input type="number" name="laki_laki[]" class="form-control" value="${l}" required>
                </div>
                <div class="form-group">
                    <label>Perempuan</label>
                    <input type="number" name="perempuan[]" class="form-control" value="${p}" required>
                </div>
            </div>
        `;
    });
    
    $('#editFormContainer').html(html);
    $('#modalEdit').modal('show');
}

function hapusData(umur) {
    Swal.fire({
        title: 'Anda yakin akan menghapus data?',
        text: "Data umur " + umur + " akan dihapus!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonText: 'Batal',
        confirmButtonText: 'Ya, Hapus!'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location = "?page=umur&hapus=" + encodeURIComponent(umur);
        }
    })
}

// Fungsi untuk update tampilan tombol hapus
function updateDeleteButton() {
    var checkedCount = $(".checkItem:checked").length;
    
    if (checkedCount > 0) {
        $("#deleteSelected").show();
        $("#badgeCount").text(checkedCount);
    } else {
        $("#deleteSelected").hide();
    }
}

// Check all checkbox
$("#checkAll").click(function(){
    $(".checkItem").prop('checked', $(this).prop('checked'));
    updateDeleteButton();
});

// Update button saat checkbox item di klik
$(document).on('click', '.checkItem', function(){
    updateDeleteButton();
    
    // Update checkAll status
    var totalItems = $(".checkItem").length;
    var checkedItems = $(".checkItem:checked").length;
    $("#checkAll").prop('checked', totalItems === checkedItems);
});

// Tombol hapus terpilih
$("#deleteSelected").click(function(){
    var ids = [];
    $(".checkItem:checked").each(function(){
        ids.push($(this).val());
    });
    
    if(ids.length === 0){
        Swal.fire({
            icon:'warning', 
            title:'Oops', 
            text:'Pilih data terlebih dahulu!',
            confirmButtonText: 'OK'
        });
        return;
    }
    
    Swal.fire({
        title: 'Hapus Data Terpilih?',
        text: "Anda yakin ingin menghapus " + ids.length + " data yang terpilih?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        cancelButtonText: 'Batal',
        confirmButtonText: 'Ya, Hapus!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post('', {delete_selected: true, ids: ids}, function(res){
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: ids.length + ' data berhasil dihapus',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location='?page=umur';
                });
            });
        }
    })
});

/* ===== Show entries + Search (JUMLAH & TOTAL selalu tampil) ===== */
function isFooterRow($tr){
  return $tr.closest('tfoot').length > 0;
}

function applyPaging(){
  var perPage = parseInt($('#entriesPerPage').val(), 10);
  var keyword = ($('#searchInput').val() || '').trim().toLowerCase();

  var $allRows = $('#tableBody tr');

  // reset
  $allRows.hide();

  // rows yang match search
  var $matchRows = $allRows.filter(function(){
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