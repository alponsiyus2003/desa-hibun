<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

use PhpOffice\PhpSpreadsheet\IOFactory;
include '../config/db.php'; // koneksi database

// Folder upload
$uploadDir = "../uploads/mutasiantar/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}


// ================= HAPUS MASSAL =================
if (isset($_POST['delete_selected']) && !empty($_POST['ids'])) {
    $ids = $_POST['ids']; // array ID
    foreach ($ids as $id) {
        $id = mysqli_real_escape_string($conn, $id);

        // hapus file lampiran jika ada
        $cek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT lampiran FROM mutasi_antar WHERE id='$id'"));
        if ($cek['lampiran'] && file_exists($uploadDir.$cek['lampiran'])) {
            unlink($uploadDir.$cek['lampiran']);
        }

        mysqli_query($conn, "DELETE FROM mutasi_antar WHERE id='$id'");
    }
    echo "ok"; // agar ajax dapat respon
    exit;
}


// ================= TAMBAH DATA =================
if (isset($_POST['simpan'])) {
    $jenis_mutasi = $_POST['jenis_mutasi'];
    $pindah_lk    = $_POST['pindah_lk'] ?: 0;
    $pindah_pr    = $_POST['pindah_pr'] ?: 0;
    $datang_lk    = $_POST['datang_lk'] ?: 0;
    $datang_pr    = $_POST['datang_pr'] ?: 0;

    $dibuat_oleh = $_SESSION['admin_nama'] ?? 'Tidak diketahui';

    // Upload file lampiran
    $lampiran = null;
    if (!empty($_FILES['lampiran']['name'])) {
        $ext = pathinfo($_FILES['lampiran']['name'], PATHINFO_EXTENSION);
        $lampiran = "lampiran_" . time() . "." . $ext;
        move_uploaded_file($_FILES['lampiran']['tmp_name'], $uploadDir . $lampiran);
    }

    $sql = "INSERT INTO mutasi_antar
    (jenis_mutasi, pindah_lk, pindah_pr, datang_lk, datang_pr, lampiran, dibuat_oleh, created_at, updated_at)
    VALUES
    (
        '$jenis_mutasi',
        '$pindah_lk',
        '$pindah_pr',
        '$datang_lk',
        '$datang_pr',
        ".($lampiran ? "'$lampiran'" : "NULL").",
        '$dibuat_oleh', NOW(), NOW()
    )";

    mysqli_query($conn, $sql);
    echo "<script>
        Swal.fire({ icon:'success', title:'Berhasil', text:'Data berhasil disimpan!' })
        .then(() => { window.location='?page=mutasi_antar'; });
    </script>";
}

// ================= UPDATE DATA =================
if (isset($_POST['update'])) {
    $id           = $_POST['id'];
    $jenis_mutasi = $_POST['jenis_mutasi'];
    $pindah_lk    = $_POST['pindah_lk'] ?: 0;
    $pindah_pr    = $_POST['pindah_pr'] ?: 0;
    $datang_lk    = $_POST['datang_lk'] ?: 0;
    $datang_pr    = $_POST['datang_pr'] ?: 0;

    // cek file baru
    $lampiran_sql = "";
    if (!empty($_FILES['lampiran']['name'])) {
        // hapus file lama
        $cek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT lampiran FROM mutasi_antar WHERE id='$id'"));
        if ($cek['lampiran'] && file_exists($uploadDir.$cek['lampiran'])) {
            unlink($uploadDir.$cek['lampiran']);
        }
        $ext = pathinfo($_FILES['lampiran']['name'], PATHINFO_EXTENSION);
        $lampiran = "lampiran_" . time() . "." . $ext;
        move_uploaded_file($_FILES['lampiran']['tmp_name'], $uploadDir . $lampiran);
        $lampiran_sql = ", lampiran='$lampiran'";
    }

    $sql = "UPDATE mutasi_antar SET
        jenis_mutasi='$jenis_mutasi',
        pindah_lk='$pindah_lk',
        pindah_pr='$pindah_pr',
        datang_lk='$datang_lk',
        datang_pr='$datang_pr'
        $lampiran_sql,
        updated_at=NOW()
        WHERE id='$id'";

    mysqli_query($conn, $sql);
    echo "<script>
        Swal.fire({ icon:'success', title:'Berhasil', text:'Data berhasil diupdate!' })
        .then(() => { window.location='?page=mutasi_antar'; });
    </script>";
}

// ================= HAPUS DATA =================
if (isset($_GET['hapus'])) {
  $id = $_GET['hapus'];
  $cek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT lampiran FROM mutasi_antar WHERE id='$id'"));
  if ($cek['lampiran'] && file_exists($uploadDir.$cek['lampiran'])) {
      unlink($uploadDir.$cek['lampiran']);
  }
  mysqli_query($conn, "DELETE FROM mutasi_antar WHERE id='$id'");
  echo "<script>
      Swal.fire({ icon:'success', title:'Terhapus', text:'Data berhasil dihapus!' })
      .then(() => { window.location='?page=mutasi_antar'; });
  </script>";
}
?>

<!-- CSS untuk Responsive Button dan Table Controls -->
<style>
/* Header Styling */
.mutasi-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    padding: 15px;
}

.mutasi-header h3 {
    margin: 0;
    padding-left: 5px;
}

.mutasi-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    align-items: center;
}

/* Table Controls (Show Entries & Search) */
.table-controls-wrapper {
    position: sticky;
    left: 0;
    background: white;
    z-index: 10;
    padding: 15px;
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
    padding: 5px 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    width: 200px;
}

/* Desktop */
@media (min-width: 768px) {
    .mutasi-actions .btn {
        white-space: nowrap;
    }
    
    .btn-text {
        display: inline;
    }
}

/* Mobile */
@media (max-width: 767px) {
    .mutasi-header {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 12px;
    }
    
    .mutasi-header h3 {
        width: 100%;
        font-size: 1rem !important;
        text-align: left;
    }
    
    .mutasi-actions {
        width: 100%;
        justify-content: stretch;
    }
    
    .mutasi-actions .btn {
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
    
    /* Tampilkan teks di mobile */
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

/* Scrollable table with fixed controls */
.table-wrapper {
    overflow-x: auto;
    position: relative;
}
</style>

<!-- Tabel -->
<div class="page-inner">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <!-- Header Card -->
        <div class="card-header table-bordered">
          <div class="mutasi-header">
            <h3 class="h4 mb-0"><i class="fas fa-users mr-2"></i> Data Mutasi Penduduk</h3>
            
            <div class="mutasi-actions">
              <button class="btn btn-danger btn-sm" id="deleteSelected" style="display: none;">
                <i class="fa fa-trash"></i>
                <span class="btn-text">Hapus Terpilih</span>
                <span id="countSelected" class="badge badge-light ml-1">0</span>
              </button>
              
              <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambah">
                <i class="fa fa-plus"></i>
                <span class="btn-text">Tambah Data</span>
              </button>
              
              <a href="?page=mutasi_antar&act=export" class="btn btn-success btn-sm">
                <i class="fa fa-download"></i>
                <span class="btn-text">Export</span>
              </a>

              <button class="btn btn-info btn-sm" data-toggle="modal" data-target="#modalImportExcel">
                <i class="fa fa-file-import"></i>
                <span class="btn-text">Import Excel</span>
              </button>
            </div>
          </div>
        </div>

        <!-- Body -->
        <div class="card-body table-bordered p-0">
          <!-- Table Controls -->
          <div class="table-controls-wrapper">
            <div class="show-entries">
              <label class="mb-0">Show
                <select id="entriesPerPage" class="form-control form-control-sm d-inline-block" style="width: auto;">
                  <option value="10">10</option>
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
          
          <!-- Table Wrapper -->
          <div class="table-wrapper">
            <table id="basic-datatables" class="table table-bordered mb-0" style="width:100%">
              <thead>
                <tr class="text-center text-white" style="background-color: #00114AFF;">
                  <th><input type="checkbox" id="select_all"></th>
                  <th>No</th>
                  <th>Jenis Mutasi</th>
                  <th>Pindah L</th>
                  <th>Pindah P</th>
                  <th>Pindah Total</th>
                  <th>Datang L</th>
                  <th>Datang P</th>
                  <th>Datang Total</th>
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
$total_pindah_lk = 0;
$total_pindah_pr = 0;
$total_pindah_total = 0;
$total_datang_lk = 0;
$total_datang_pr = 0;
$total_datang_total = 0;

$q = mysqli_query($conn, "SELECT * FROM mutasi_antar ORDER BY id ASC");
while ($r = mysqli_fetch_assoc($q)) {
    $total_pindah_lk += $r['pindah_lk'];
    $total_pindah_pr += $r['pindah_pr'];
    $total_pindah_total += $r['pindah_total'];
    $total_datang_lk += $r['datang_lk'];
    $total_datang_pr += $r['datang_pr'];
    $total_datang_total += $r['datang_total'];
?>
<tr class="text-center">
   <td><input type="checkbox" class="checkbox-item" value="<?= $r['id']; ?>"></td>
   <td><?= $no++; ?></td>
   <td><?= htmlspecialchars($r['jenis_mutasi']); ?></td>
   <td><?= $r['pindah_lk']; ?></td>
   <td><?= $r['pindah_pr']; ?></td>
   <td><?= $r['pindah_total']; ?></td>
   <td><?= $r['datang_lk']; ?></td>
   <td><?= $r['datang_pr']; ?></td>
   <td><?= $r['datang_total']; ?></td>
   <td>
     <?php if ($r['lampiran']): ?>
       <a href="../uploads/mutasiantar/<?= htmlspecialchars($r['lampiran']); ?>" target="_blank">Lihat</a>
     <?php else: ?>
       -
     <?php endif; ?>
   </td>
   <td><?= htmlspecialchars($r['dibuat_oleh']); ?></td>
   <td><?= date('d-m-Y H:i', strtotime($r['created_at'])); ?></td>
   <td><?= date('d-m-Y H:i', strtotime($r['updated_at'])); ?></td>
   <td class="text-nowrap">
     <button class="btn btn-warning btn-sm mr-1" data-toggle="modal" data-target="#modalEdit" onclick="editData(<?= $r['id']; ?>, '<?= htmlspecialchars($r['jenis_mutasi']); ?>', '<?= $r['pindah_lk']; ?>', '<?= $r['pindah_pr']; ?>', '<?= $r['datang_lk']; ?>', '<?= $r['datang_pr']; ?>', '<?= htmlspecialchars($r['lampiran']); ?>')">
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
   <td colspan="3">JUMLAH</td>
   <td><?= $total_pindah_lk; ?></td>
   <td><?= $total_pindah_pr; ?></td>
   <td><?= $total_pindah_total; ?></td>
   <td><?= $total_datang_lk; ?></td>
   <td><?= $total_datang_pr; ?></td>
   <td><?= $total_datang_total; ?></td>
   <td colspan="5"></td>
</tr>
              </tbody>
            </table>
          </div>
        </div>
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
                    <h5 class="modal-title">Tambah Data Mutasi Antar</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group"><label>Jenis Mutasi</label><input type="text" name="jenis_mutasi" class="form-control" required></div>
                    <div class="row">
                        <div class="col"><label>Pindah LK</label><input type="number" name="pindah_lk" class="form-control" value="0"></div>
                        <div class="col"><label>Pindah PR</label><input type="number" name="pindah_pr" class="form-control" value="0"></div>
                    </div>
                    <div class="row">
                        <div class="col"><label>Datang LK</label><input type="number" name="datang_lk" class="form-control" value="0"></div>
                        <div class="col"><label>Datang PR</label><input type="number" name="datang_pr" class="form-control" value="0"></div>
                    </div>
                    <div class="form-group">
                        <label>Lampiran (opsional)</label>
                        <input type="file" name="lampiran" class="form-control">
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
                    <h5 class="modal-title">Edit Data Mutasi Antar</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="form-group"><label>Jenis Mutasi</label><input type="text" name="jenis_mutasi" id="edit_jenis_mutasi" class="form-control" required></div>
                    <div class="row">
                        <div class="col"><label>Pindah LK</label><input type="number" name="pindah_lk" id="edit_pindah_lk" class="form-control"></div>
                        <div class="col"><label>Pindah PR</label><input type="number" name="pindah_pr" id="edit_pindah_pr" class="form-control"></div>
                    </div>
                    <div class="row">
                        <div class="col"><label>Datang LK</label><input type="number" name="datang_lk" id="edit_datang_lk" class="form-control"></div>
                        <div class="col"><label>Datang PR</label><input type="number" name="datang_pr" id="edit_datang_pr" class="form-control"></div>
                    </div>
                    <div class="form-group">
                        <label>Lampiran (opsional)</label>
                        <div id="current_lampiran"></div>
                        <input type="file" name="lampiran" class="form-control">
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
function editData(id, jenis_mutasi, pindah_lk, pindah_pr, datang_lk, datang_pr, lampiran) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_jenis_mutasi').value = jenis_mutasi;
    document.getElementById('edit_pindah_lk').value = pindah_lk;
    document.getElementById('edit_pindah_pr').value = pindah_pr;
    document.getElementById('edit_datang_lk').value = datang_lk;
    document.getElementById('edit_datang_pr').value = datang_pr;

    const currentLampiran = document.getElementById('current_lampiran');
    if (lampiran) {
        currentLampiran.innerHTML = '<p>Current: <a href="../uploads/mutasiantar/' + lampiran + '" target="_blank">View</a></p>';
    } else {
        currentLampiran.innerHTML = '';
    }
}

function hapusData(id) {
    Swal.fire({
        title: 'Anda yakin akan menghapus data?',
        text: "Data yang dihapus tidak bisa dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'OK',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location = '?page=mutasi_antar&hapus=' + id;
        }
    });
}

// Fungsi untuk update tampilan tombol hapus
function updateDeleteButton() {
    let selected = [];
    $('.checkbox-item:checked').each(function() {
        selected.push($(this).val());
    });
    
    if (selected.length > 0) {
        $('#deleteSelected').show();
        $('#countSelected').text(selected.length);
    } else {
        $('#deleteSelected').hide();
        $('#countSelected').text('0');
    }
}

/* Pilih semua */
$('#select_all').click(function() {
    $('.checkbox-item').prop('checked', this.checked);
    updateDeleteButton();
});

/* Update tombol saat checkbox individual diklik */
$(document).on('change', '.checkbox-item', function() {
    updateDeleteButton();
    
    // Update status select_all
    let totalCheckbox = $('.checkbox-item').length;
    let checkedCheckbox = $('.checkbox-item:checked').length;
    $('#select_all').prop('checked', totalCheckbox === checkedCheckbox);
});

/* Hapus massal */
$('#deleteSelected').click(function() {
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
        text: 'Anda akan menghapus ' + selected.length + ' data yang terpilih. Data yang dihapus tidak dapat dikembalikan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus ' + selected.length + ' data!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post('', {delete_selected: true, ids: selected}, function(resp) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: selected.length + ' data berhasil dihapus!',
                    timer: 1500
                }).then(() => {
                    location.reload();
                });
            });
        }
    });
});

// Search functionality
$('#searchInput').on('keyup', function() {
    var value = $(this).val().toLowerCase();
    $('#tableBody tr').filter(function() {
        // Skip the JUMLAH row
        if ($(this).find('td:first').attr('colspan')) {
            $(this).show();
            return;
        }
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
    });
});

// Entries per page functionality
$('#entriesPerPage').on('change', function() {
    var perPage = parseInt($(this).val());
    var rows = $('#tableBody tr').not(':last'); // Exclude JUMLAH row
    
    rows.hide();
    rows.slice(0, perPage).show();
});

// Jalankan saat halaman dimuat
$(document).ready(function() {
    updateDeleteButton();
    // Set default entries
    var perPage = parseInt($('#entriesPerPage').val());
    var rows = $('#tableBody tr').not(':last');
    rows.hide();
    rows.slice(0, perPage).show();
});
</script>