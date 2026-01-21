<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config/db.php';

// FUNGSI EKSTRAK URL DARI IFRAME
function extractMapUrl($input) {
    $input = trim($input);

    // Jika input adalah tag iframe lengkap, ekstrak src
    if (strpos($input, '<iframe') !== false) {
        preg_match('/src=["\']([^"\']+)["\']/', $input, $matches);
        return isset($matches[1]) ? $matches[1] : $input;
    }

    // Jika sudah URL langsung
    return $input;
}

// === TAMBAH DATA ===
if (isset($_POST['save'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $link_peta_raw = $_POST['link_peta'];
    $link_peta = mysqli_real_escape_string($conn, extractMapUrl($link_peta_raw));
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $dibuat_oleh = mysqli_real_escape_string($conn, $_SESSION['admin_nama'] ?? 'Admin');

    $q = "INSERT INTO listing_peta (judul, link_peta, keterangan, dibuat_oleh) 
          VALUES ('$judul', '$link_peta', '$keterangan', '$dibuat_oleh')";
    $result = mysqli_query($conn, $q);

    if (!$result) {
        $_SESSION['pesan'] = "gagal";
        $_SESSION['error_detail'] = mysqli_error($conn);
    } else {
        $_SESSION['pesan'] = "simpan";
    }

    echo "<script>window.location='?page=listing_peta';</script>";
    exit;
}

// === EDIT DATA ===
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $link_peta_raw = $_POST['link_peta'];
    $link_peta = mysqli_real_escape_string($conn, extractMapUrl($link_peta_raw));
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $diperbarui_oleh = mysqli_real_escape_string($conn, $_SESSION['admin_nama'] ?? 'Admin');

    $q = "UPDATE listing_peta 
          SET judul='$judul', link_peta='$link_peta', keterangan='$keterangan', 
              diperbarui_oleh='$diperbarui_oleh' 
          WHERE id='$id'";
    $result = mysqli_query($conn, $q);

    if (!$result) {
        $_SESSION['pesan'] = "gagal";
        $_SESSION['error_detail'] = mysqli_error($conn);
    } else {
        $_SESSION['pesan'] = "update";
    }

    echo "<script>window.location='?page=listing_peta';</script>";
    exit;
}

// === HAPUS DATA SATUAN ===
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $result = mysqli_query($conn, "DELETE FROM listing_peta WHERE id='$id'");

    $_SESSION['pesan'] = $result ? "hapus" : "gagal";
    echo "<script>window.location='?page=listing_peta';</script>";
    exit;
}

// === HAPUS TERPILIH (AJAX) ===
if (isset($_POST['delete_selected']) && !empty($_POST['ids'])) {
    $ids = $_POST['ids'];
    foreach ($ids as $id) {
        $id = intval($id);
        mysqli_query($conn, "DELETE FROM listing_peta WHERE id=$id");
    }
    echo "ok";
    exit;
}

// === TOGGLE STATUS (AJAX) ===
if (isset($_POST['toggle_status'])) {
    $id = intval($_POST['id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $new_status = ($status == 'aktif') ? 'nonaktif' : 'aktif';

    mysqli_query($conn, "UPDATE listing_peta SET status='$new_status' WHERE id=$id");
    echo $new_status;
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap + FontAwesome -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10/dist/sweetalert2.min.css">

  <!-- DataTables -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

  <style>
    /* PENTING: agar scroll kiri-kanan cuma di tabel, show/search tidak ikut geser */
    .dataTables_scrollBody {
      -webkit-overflow-scrolling: touch;
    }

    /* Opsional: rapikan header card agar tombol rapi */
    .card-header .btn {
      margin-left: 6px;
    }
  </style>
</head>

<body>

<!-- TABEL DATA -->
<div class="page-inner">
  <div class="row">
    <div class="col-lg-12">

      <!-- INFO BOX -->
      <div class="border rounded p-3 mb-3" style="background:#fff;">
  <h5 class="mb-2"><i class="fas fa-info-circle mr-2"></i>Cara Mendapatkan Link Embed Google Maps:</h5>
  <ol class="mb-0 pl-3">
    <li>Buka <strong>Google Maps</strong> di browser</li>
    <li>Cari lokasi desa yang ingin ditampilkan</li>
    <li>Klik tombol <strong>Share</strong> (Bagikan)</li>
    <li>Pilih tab <strong>Embed a map</strong> (Sematkan peta)</li>
    <li>Pilih ukuran peta (disarankan: Large atau Custom)</li>
    <li>Copy <strong>seluruh kode HTML iframe</strong> yang muncul</li>
    <li>Paste di form di bawah (sistem akan otomatis ekstrak URL-nya)</li>
  </ol>
</div>


      <div class="card">

        <!-- Header Card -->
        <div class="card-header d-flex justify-content-between align-items-center table-bordered">
          <h3 class="h4 mb-0"><i class="fas fa-map-marked-alt mr-2"></i> Listing Peta Desa</h3>
          <div>
            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#tambahListingModal">
              <i class="fa fa-plus"></i> Tambah Listing
            </button>
            <button type="button" class="btn btn-danger btn-sm" id="deleteSelected" style="display:none;">
              <i class="fa fa-trash"></i> Hapus Terpilih (<span id="selectedCount">0</span>)
            </button>
          </div>
        </div>

        <!-- Body -->
        <div class="card-body table-bordered">

          <!-- PENTING: JANGAN pakai div.table-responsive. Biarkan DataTables scrollX -->
          <table id="basic-datatables" class="table table-bordered table-hover" style="width:100%">
            <thead>
              <tr class="text-center text-white" style="background-color: #00114AFF;">
                <th style="width: 40px;"><input type="checkbox" id="checkAll"></th>
                <th style="width: 50px;">No</th>
                <th>Judul</th>
                <th style="width: 120px;">Link Peta</th>
                <th style="width: 100px;">Status</th>
                <th>Dibuat Oleh</th>
                <th style="width: 140px;">Dibuat Pada</th>
                <th>Diperbarui Oleh</th>
                <th style="width: 140px;">Diperbarui Pada</th>
                <th style="width: 150px;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              $list = mysqli_query($conn, "SELECT * FROM listing_peta ORDER BY dibuat_pada DESC");
              if ($list && mysqli_num_rows($list) > 0):
                while ($l = mysqli_fetch_assoc($list)): ?>
                <tr>
                  <td class="text-center">
                    <input type="checkbox" name="pilih[]" class="checkbox-item" value="<?= $l['id'] ?>">
                  </td>
                  <td class="text-center"><?= $no++; ?></td>
                  <td><?= htmlspecialchars($l['judul']); ?></td>
                  <td class="text-center">
                    <button class="btn btn-outline-primary btn-sm" data-toggle="modal" data-target="#viewListingModal<?= $l['id']; ?>" title="Preview Peta">
                      <i class="fas fa-map-marked-alt"></i> Lihat
                    </button>
                  </td>
                  <td class="text-center">
                    <button class="btn btn-<?= $l['status'] == 'aktif' ? 'success' : 'secondary' ?> btn-sm toggle-status"
                            data-id="<?= $l['id'] ?>"
                            data-status="<?= $l['status'] ?>">
                      <?= $l['status'] == 'aktif' ? '✓ Aktif' : '✗ Nonaktif' ?>
                    </button>
                  </td>
                  <td><?= htmlspecialchars($l['dibuat_oleh']); ?></td>
                  <td class="text-center"><?= date('d-m-Y H:i', strtotime($l['dibuat_pada'])); ?></td>
                  <td><?= htmlspecialchars($l['diperbarui_oleh'] ?? '-'); ?></td>
                  <td class="text-center"><?= $l['diperbarui_pada'] ? date('d-m-Y H:i', strtotime($l['diperbarui_pada'])) : '-'; ?></td>

                  <td class="text-center">
                    <div class="d-flex justify-content-center" style="gap: 6px;">
                      <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#viewListingModal<?= $l['id']; ?>" title="Lihat Detail">
                        <i class="fas fa-eye"></i>
                      </button>
                      <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editListingModal<?= $l['id']; ?>" title="Edit">
                        <i class="fas fa-edit"></i>
                      </button>
                      <button type="button" class="btn btn-danger btn-sm" onclick="hapusData(<?= $l['id']; ?>)" title="Hapus">
                        <i class="fas fa-trash"></i>
                      </button>
                    </div>
                  </td>
                </tr>

                <!-- Modal View Detail -->
                <div class="modal fade" id="viewListingModal<?= $l['id']; ?>" tabindex="-1">
                  <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title"><i class="fas fa-map-marked-alt mr-2"></i><?= htmlspecialchars($l['judul']); ?></h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                      </div>
                      <div class="modal-body">
                        <div class="mb-3">
                          <h6 class="font-weight-bold">Preview Peta:</h6>
                          <div class="border rounded" style="height: 400px; overflow: hidden;">
                            <iframe src="<?= htmlspecialchars($l['link_peta']); ?>"
                                    width="100%"
                                    height="100%"
                                    style="border:0;"
                                    allowfullscreen=""
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                          </div>
                        </div>

                        <div class="mb-3">
                          <h6 class="font-weight-bold">Link Peta:</h6>
                          <div class="alert alert-secondary small mb-0" style="word-break: break-all;">
                            <code><?= htmlspecialchars($l['link_peta']); ?></code>
                          </div>
                        </div>

                        <div>
                          <h6 class="font-weight-bold">Keterangan Letak Geografis:</h6>
                          <div class="alert alert-light mb-0">
                            <?= nl2br(htmlspecialchars($l['keterangan'])); ?>
                          </div>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Modal Edit -->
                <div class="modal fade" id="editListingModal<?= $l['id']; ?>" tabindex="-1">
                  <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                      <form method="POST">
                        <div class="modal-header">
                          <h5 class="modal-title">Edit Listing Peta</h5>
                          <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                          <input type="hidden" name="id" value="<?= $l['id']; ?>">

                          <div class="form-group">
                            <label>Judul Peta <span class="text-danger">*</span></label>
                            <input name="judul" type="text" class="form-control" value="<?= htmlspecialchars($l['judul']); ?>" required>
                          </div>

                          <div class="form-group">
                            <label>Link Embed Google Maps <span class="text-danger">*</span></label>
                            <textarea name="link_peta" class="form-control" rows="3" required><?= htmlspecialchars($l['link_peta']); ?></textarea>
                            <small class="form-text text-muted">
                              <i class="fas fa-info-circle"></i> Paste kode iframe lengkap atau hanya URL-nya.
                            </small>
                          </div>

                          <div class="form-group">
                            <label>Keterangan Letak Geografis <span class="text-danger">*</span></label>
                            <textarea name="keterangan" class="form-control" rows="8" required><?= htmlspecialchars($l['keterangan']); ?></textarea>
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

              <?php endwhile; else: ?>
                <tr>
                  <td colspan="10" class="text-center">Belum ada data listing peta.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>

        </div>
      </div>

    </div>
  </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahListingModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Listing Peta</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">

          <div class="form-group">
            <label>Judul Peta <span class="text-danger">*</span></label>
            <input name="judul" type="text" class="form-control" required placeholder="Contoh: Peta Desa Pancaroba">
          </div>

          <div class="form-group">
            <label>Link Embed Google Maps <span class="text-danger">*</span></label>
            <textarea name="link_peta" class="form-control" rows="3" required placeholder="Paste iframe atau URL embed di sini..."></textarea>
            <small class="form-text text-muted">
              <i class="fas fa-info-circle"></i> Bisa paste <code>&lt;iframe src="..."&gt;</code> atau hanya URL embed.
            </small>
          </div>

          <div class="form-group">
            <label>Keterangan Letak Geografis <span class="text-danger">*</span></label>
            <textarea name="keterangan" class="form-control" rows="8" required></textarea>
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

<!-- JS: jQuery, Bootstrap, SweetAlert2, DataTables -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10/dist/sweetalert2.all.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<!-- INISIALISASI DATATABLES: ini yang bikin show/search tidak ikut geser -->
<script>
$(document).ready(function () {
  if ($('#basic-datatables').length && !$.fn.DataTable.isDataTable('#basic-datatables')) {
    $('#basic-datatables').DataTable({
      scrollX: true,
      autoWidth: false
    });
  }
});
</script>

<!-- SWEETALERT NOTIFIKASI -->
<?php if (isset($_SESSION['pesan'])) { ?>
<script>
<?php if ($_SESSION['pesan'] == "simpan") { ?>
  Swal.fire({ icon:'success', title:'Berhasil', text:'Listing peta berhasil ditambahkan!', confirmButtonText:'OK' })
    .then(()=>{ window.location='?page=listing_peta'; });
<?php } elseif ($_SESSION['pesan'] == "update") { ?>
  Swal.fire({ icon:'success', title:'Berhasil', text:'Data listing berhasil diperbarui!', confirmButtonText:'OK' })
    .then(()=>{ window.location='?page=listing_peta'; });
<?php } elseif ($_SESSION['pesan'] == "hapus") { ?>
  Swal.fire({ icon:'success', title:'Berhasil', text:'Data listing berhasil dihapus!', confirmButtonText:'OK' })
    .then(()=>{ window.location='?page=listing_peta'; });
<?php } else { ?>
  Swal.fire({
    icon:'error',
    title:'Gagal',
    html:'Terjadi kesalahan!<?php if(isset($_SESSION['error_detail'])) echo "<br><small>".addslashes($_SESSION['error_detail'])."</small>"; ?>',
    confirmButtonText:'OK'
  }).then(()=>{ window.location='?page=listing_peta'; });
<?php } ?>
</script>
<?php 
  unset($_SESSION['pesan']);
  unset($_SESSION['error_detail']); 
} ?>

<!-- SCRIPT ACTION -->
<script>
function hapusData(id){
  Swal.fire({
    title: 'Yakin hapus data ini?',
    text: "Data listing yang dihapus tidak bisa dikembalikan!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Ya, hapus!',
    cancelButtonText: 'Batal'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location='?page=listing_peta&hapus='+id;
    }
  });
}

// Ceklis semua
document.getElementById('checkAll').addEventListener('change', function(){
  let checkboxes = document.querySelectorAll('input[name="pilih[]"]');
  for (let checkbox of checkboxes) checkbox.checked = this.checked;
  updateSelectedCount();
});

// Update count saat checkbox item diklik
document.querySelectorAll('.checkbox-item').forEach(function(checkbox) {
  checkbox.addEventListener('change', updateSelectedCount);
});

function updateSelectedCount() {
  let count = document.querySelectorAll('input[name="pilih[]"]:checked').length;
  document.getElementById('selectedCount').textContent = count;

  let btnHapus = document.getElementById('deleteSelected');
  btnHapus.style.display = (count > 0) ? 'inline-block' : 'none';
}

// HAPUS MASSAL
document.getElementById('deleteSelected').addEventListener('click', function() {
  let selected = [];
  document.querySelectorAll('input[name="pilih[]"]:checked').forEach(function(checkbox) {
    selected.push(checkbox.value);
  });

  if (selected.length === 0) {
    Swal.fire({ icon: 'warning', title: 'Oops', text: 'Tidak ada data yang dipilih!' });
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
      let formData = new FormData();
      formData.append('delete_selected', 'true');
      selected.forEach(function(id) { formData.append('ids[]', id); });

      fetch('?page=listing_peta', { method: 'POST', body: formData })
        .then(response => response.text())
        .then(data => {
          Swal.fire({ icon: 'success', title: 'Berhasil!', text: selected.length + ' listing berhasil dihapus.' })
            .then(() => location.reload());
        })
        .catch(() => {
          Swal.fire({ icon: 'error', title: 'Gagal!', text: 'Terjadi kesalahan saat menghapus data.' });
        });
    }
  });
});

// TOGGLE STATUS
document.querySelectorAll('.toggle-status').forEach(function(button) {
  button.addEventListener('click', function() {
    let id = this.getAttribute('data-id');
    let status = this.getAttribute('data-status');

    let formData = new FormData();
    formData.append('toggle_status', 'true');
    formData.append('id', id);
    formData.append('status', status);

    fetch('?page=listing_peta', { method: 'POST', body: formData })
      .then(response => response.text())
      .then(newStatus => {
        if (newStatus === 'aktif' || newStatus === 'nonaktif') {
          Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Status berhasil diubah menjadi ' + newStatus,
            timer: 1200,
            showConfirmButton: false
          }).then(() => location.reload());
        }
      });
  });
});
</script>

</body>
</html>
