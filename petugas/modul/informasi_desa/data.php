<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config/db.php';

// === TAMBAH DATA ===
if (isset($_POST['save'])) {
  $judul = mysqli_real_escape_string($conn, $_POST['judul']);
  $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
  $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
  $jam_operasional = mysqli_real_escape_string($conn, $_POST['jam_operasional']);
  $layanan = mysqli_real_escape_string($conn, $_POST['layanan']);
  $dibuat_oleh = mysqli_real_escape_string($conn, $_SESSION['admin_nama'] ?? 'Admin');

  $q = "INSERT INTO informasi_desa (judul, deskripsi, alamat, jam_operasional, layanan, dibuat_oleh, dibuat_pada, diupdate_pada) 
        VALUES ('$judul','$deskripsi','$alamat','$jam_operasional','$layanan','$dibuat_oleh', NOW(), NOW())";
  $result = mysqli_query($conn, $q);
  
  $_SESSION['pesan'] = $result ? "simpan" : "gagal";
  echo "<script>window.location='?page=informasi_desa';</script>";
  exit;
}

// === EDIT DATA ===
if (isset($_POST['update'])) {
  $id = intval($_POST['id']);
  $judul = mysqli_real_escape_string($conn, $_POST['judul']);
  $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
  $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
  $jam_operasional = mysqli_real_escape_string($conn, $_POST['jam_operasional']);
  $layanan = mysqli_real_escape_string($conn, $_POST['layanan']);

  $q = "UPDATE informasi_desa 
        SET judul='$judul', deskripsi='$deskripsi', alamat='$alamat', 
            jam_operasional='$jam_operasional', layanan='$layanan', diupdate_pada=NOW() 
        WHERE id='$id'";
  $result = mysqli_query($conn, $q);

  $_SESSION['pesan'] = $result ? "update" : "gagal";
  echo "<script>window.location='?page=informasi_desa';</script>";
  exit;
}

// === HAPUS DATA SATUAN ===
if (isset($_GET['hapus'])) {
  $id = intval($_GET['hapus']);
  $result = mysqli_query($conn, "DELETE FROM informasi_desa WHERE id='$id'");
  
  $_SESSION['pesan'] = $result ? "hapus" : "gagal";
  echo "<script>window.location='?page=informasi_desa';</script>";
  exit;
}

// === HAPUS TERPILIH ===
if (isset($_POST['delete_selected']) && !empty($_POST['ids'])) {
    $ids = $_POST['ids']; // array ID
    foreach ($ids as $id) {
        $id = intval($id);
        mysqli_query($conn, "DELETE FROM informasi_desa WHERE id=$id");
    }
    echo "ok";
    exit;
}
?>

<style>
  /* DataTables scrollX: supaya scroll halus dan Show/Search tidak ikut geser */
  .dataTables_scrollBody {
    -webkit-overflow-scrolling: touch;
  }

  /* Tombol aksi horizontal di desktop */
  @media (min-width: 576px) {
    .action-buttons {
      display: flex;
      gap: 5px;
      justify-content: center;
      flex-wrap: nowrap;
    }

    .action-buttons .btn {
      white-space: nowrap;
    }
  }

  /* Tombol aksi vertikal di mobile */
  @media (max-width: 575.98px) {
    .action-buttons {
      display: flex;
      flex-direction: column;
      gap: 5px;
      width: 100%;
    }

    .action-buttons .btn {
      width: 100%;
    }
  }

  /* Styling tabel yang lebih baik */
  .table td, .table th {
    font-size: 13px;
    vertical-align: middle;
  }

  /* Tambahkan border pada tabel untuk memisahkan baris */
  #basic-datatables {
    border-collapse: separate !important;
    border-spacing: 0 !important;
  }

  #basic-datatables thead th {
    border: 1px solid #ffffff !important;
    background-color: #00114AFF !important;
  }

  #basic-datatables tbody tr {
    border: 1px solid #d1d5db !important;
    background-color: #ffffff;
  }

  #basic-datatables tbody tr:hover {
    background-color: #f9fafb;
  }

  #basic-datatables tbody td {
    border-right: 1px solid #e5e7eb !important;
    border-bottom: 1px solid #e5e7eb !important;
    vertical-align: middle;
    padding: 12px 8px;
  }

  #basic-datatables tbody td:first-child {
    border-left: 1px solid #e5e7eb !important;
  }

  #basic-datatables tbody tr:first-child td {
    border-top: 1px solid #e5e7eb !important;
  }

  /* Garis pemisah antar baris yang lebih tegas */
  #basic-datatables tbody tr + tr {
    border-top: 2px solid #d1d5db !important;
  }
</style>

<!-- TABEL DATA -->
<div class="page-inner">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <!-- Header Card -->
        <div class="card-header d-flex justify-content-between align-items-center table-bordered">
          <h3 class="h4 mb-0"><i class="fas fa-info-circle mr-2"></i> Informasi Desa</h3>
          <div>
            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#tambahInformasiModal">
              <i class="fa fa-plus"></i> Tambah Informasi
            </button>
            <button type="button" class="btn btn-danger btn-sm" id="deleteSelected" style="display:none;">
              <i class="fa fa-trash"></i> Hapus Terpilih (<span id="selectedCount">0</span>)
            </button>
          </div>
        </div>

        <!-- Body -->
        <div class="card-body table-bordered">
          <!-- HAPUS div table-responsive agar Show/Search tidak ikut geser -->
          <table id="basic-datatables" class="table table-bordered table-striped table-hover" style="width:100%">
            <thead>
              <tr class="text-center text-white" style="background-color: #00114AFF;">
                <th><input type="checkbox" id="checkAll"></th>
                <th>No</th>
                <th>Judul</th>
                <th>Deskripsi</th>
                <th>Alamat</th>
                <th>Jam Operasional</th>
                <th>Layanan</th>
                <th>Dibuat Oleh</th>
                <th>Dibuat Pada</th>
                <th>Diupdate Pada</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              $list = mysqli_query($conn, "SELECT * FROM informasi_desa ORDER BY id ASC");
              if ($list && mysqli_num_rows($list) > 0):
                while ($l = mysqli_fetch_assoc($list)): ?>
                <tr>
                  <td class="text-center"><input type="checkbox" name="pilih[]" class="checkbox-item" value="<?= $l['id'] ?>"></td>
                  <td class="text-center"><?= $no++; ?></td>
                  <td><?= htmlspecialchars($l['judul']); ?></td>
                  <td><?= htmlspecialchars(substr($l['deskripsi'], 0, 100)); ?><?= strlen($l['deskripsi']) > 100 ? '...' : ''; ?></td>
                  <td><?= htmlspecialchars($l['alamat']); ?></td>
                  <td><?= htmlspecialchars($l['jam_operasional']); ?></td>
                  <td><?= htmlspecialchars(substr($l['layanan'], 0, 50)); ?><?= strlen($l['layanan']) > 50 ? '...' : ''; ?></td>
                  <td><?= htmlspecialchars($l['dibuat_oleh']); ?></td>
                  <td><?= date('d-m-Y H:i', strtotime($l['dibuat_pada'])); ?></td>
                  <td><?= date('d-m-Y H:i', strtotime($l['diupdate_pada'])); ?></td>
                  <td class="text-center">
                    <div class="action-buttons">
                      <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editInformasiModal<?= $l['id']; ?>" title="Edit">
                        <i class="fas fa-edit"></i>
                      </button>
                      <button type="button" class="btn btn-danger btn-sm" onclick="hapusData(<?= $l['id']; ?>)" title="Hapus">
                        <i class="fas fa-trash"></i>
                      </button>
                    </div>
                  </td>
                </tr>

                <!-- Modal Edit -->
                <div class="modal fade" id="editInformasiModal<?= $l['id']; ?>" tabindex="-1">
                  <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                     <form method="POST" id="formEdit<?= $l['id']; ?>">
                        <div class="modal-header">
                          <h5 class="modal-title">Edit Informasi Desa</h5>
                          <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                          <input type="hidden" name="id" value="<?= $l['id']; ?>">

                          <div class="form-group">
                            <label>Judul <span class="text-danger">*</span></label>
                            <input name="judul" type="text" class="form-control" value="<?= htmlspecialchars($l['judul']); ?>" required>
                          </div>
                          <div class="form-group">
                            <label>Deskripsi <span class="text-danger">*</span></label>
                            <textarea name="deskripsi" class="form-control" rows="5" required><?= htmlspecialchars($l['deskripsi']); ?></textarea>
                          </div>
                          <div class="form-group">
                            <label>Alamat <span class="text-danger">*</span></label>
                            <input name="alamat" type="text" class="form-control" value="<?= htmlspecialchars($l['alamat']); ?>" required>
                          </div>
                          <div class="form-group">
                            <label>Jam Operasional <span class="text-danger">*</span></label>
                            <input name="jam_operasional" type="text" class="form-control" value="<?= htmlspecialchars($l['jam_operasional']); ?>" required placeholder="Contoh: Senin - Jumat, 08:00 - 16:00">
                          </div>
                          <div class="form-group">
                            <label>Layanan</label>
                            <textarea name="layanan" class="form-control" rows="3" placeholder="Contoh: Pembuatan KTP, KK, Surat Keterangan, dll"><?= htmlspecialchars($l['layanan']); ?></textarea>
                            <small class="form-text text-muted">Opsional. Pisahkan dengan koma atau enter</small>
                          </div>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                          <button type="submit" name="update" class="btn btn-primary"><i class="far fa-save"></i> Update</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              <?php endwhile;
              else: ?>
                <tr><td colspan="11" class="text-center">Belum ada data informasi desa.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahInformasiModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Informasi Desa</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Judul <span class="text-danger">*</span></label>
            <input name="judul" type="text" class="form-control" required placeholder="Contoh: Informasi Desa Pancaroba">
          </div>
          <div class="form-group">
            <label>Deskripsi <span class="text-danger">*</span></label>
            <textarea name="deskripsi" class="form-control" rows="5" required placeholder="Masukkan deskripsi lengkap tentang desa"></textarea>
          </div>
          <div class="form-group">
            <label>Alamat <span class="text-danger">*</span></label>
            <input name="alamat" type="text" class="form-control" required placeholder="Contoh: Jl. Raya Desa No. 123, Kec. ABC">
          </div>
          <div class="form-group">
            <label>Jam Operasional <span class="text-danger">*</span></label>
            <input name="jam_operasional" type="text" class="form-control" required placeholder="Contoh: Senin - Jumat, 08:00 - 16:00">
          </div>
          <div class="form-group">
            <label>Layanan</label>
            <textarea name="layanan" class="form-control" rows="3" placeholder="Contoh: Pembuatan KTP, KK, Surat Keterangan, Legalisir Dokumen"></textarea>
            <small class="form-text text-muted">Opsional. Pisahkan dengan koma atau enter</small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" name="save" class="btn btn-primary"><i class="far fa-save"></i> Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- SWEETALERT NOTIFIKASI -->
<?php if (isset($_SESSION['pesan'])) { ?>
<script>
<?php if ($_SESSION['pesan'] == "simpan") { ?>
    Swal.fire({ 
        icon:'success', 
        title:'Berhasil', 
        text:'Informasi desa berhasil ditambahkan!', 
        confirmButtonText:'OK' 
    }).then(()=>{ window.location='?page=informasi_desa'; });
<?php } elseif ($_SESSION['pesan'] == "update") { ?>
    Swal.fire({ 
        icon:'success', 
        title:'Berhasil', 
        text:'Informasi desa berhasil diperbarui!', 
        confirmButtonText:'OK' 
    }).then(()=>{ window.location='?page=informasi_desa'; });
<?php } elseif ($_SESSION['pesan'] == "hapus") { ?>
    Swal.fire({ 
        icon:'success', 
        title:'Berhasil', 
        text:'Informasi desa berhasil dihapus!', 
        confirmButtonText:'OK' 
    }).then(()=>{ window.location='?page=informasi_desa'; });
<?php } else { ?>
    Swal.fire({ 
        icon:'error', 
        title:'Gagal', 
        text:'Terjadi kesalahan!', 
        confirmButtonText:'OK' 
    }).then(()=>{ window.location='?page=informasi_desa'; });
<?php } ?>
</script>
<?php 
    unset($_SESSION['pesan']); 
} ?>

<!-- JAVASCRIPT -->
<script>
// ================== INISIALISASI DATATABLES DENGAN SCROLLX ==================
$(document).ready(function() {
  // INIT DATATABLES: scrollX supaya kontrol (Show/Search) tidak ikut geser
  if ($('#basic-datatables').length && !$.fn.DataTable.isDataTable('#basic-datatables')) {
    $('#basic-datatables').DataTable({
      scrollX: true,
      autoWidth: false
    });
  }
});

// SWEETALERT KONFIRMASI HAPUS
function hapusData(id){
    Swal.fire({
        title: 'Yakin hapus data ini?',
        text: "Informasi desa yang dihapus tidak bisa dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location='?page=informasi_desa&hapus='+id;
        }
    });
}

// Ceklis semua
document.getElementById('checkAll').addEventListener('change', function(){
    let checkboxes = document.querySelectorAll('input[name="pilih[]"]');
    for (let checkbox of checkboxes) {
        checkbox.checked = this.checked;
    }
    updateSelectedCount();
});

// Update count saat checkbox item diklik
document.querySelectorAll('.checkbox-item').forEach(function(checkbox) {
    checkbox.addEventListener('change', updateSelectedCount);
});

// Fungsi update counter dan tampilkan/sembunyikan tombol
function updateSelectedCount() {
    let count = document.querySelectorAll('input[name="pilih[]"]:checked').length;
    document.getElementById('selectedCount').textContent = count;
    
    let btnHapus = document.getElementById('deleteSelected');
    if (count > 0) {
        btnHapus.style.display = 'inline-block';
    } else {
        btnHapus.style.display = 'none';
    }
}

// HAPUS MASSAL
document.getElementById('deleteSelected').addEventListener('click', function() {
    let selected = [];
    document.querySelectorAll('input[name="pilih[]"]:checked').forEach(function(checkbox) {
        selected.push(checkbox.value);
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
        text: 'Anda yakin ingin menghapus ' + selected.length + ' data ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Kirim data via AJAX menggunakan FormData
            let formData = new FormData();
            formData.append('delete_selected', 'true');
            
            // Kirim setiap ID sebagai array
            selected.forEach(function(id) {
                formData.append('ids[]', id);
            });

            fetch('?page=informasi_desa', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: selected.length + ' informasi desa berhasil dihapus.'
                }).then(() => {
                    location.reload();
                });
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Terjadi kesalahan saat menghapus data.'
                });
            });
        }
    });
});

// Jalankan saat halaman dimuat
$(document).ready(function() {
    updateSelectedCount();
});
</script>