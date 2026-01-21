<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config/db.php';

// Debug: Periksa dan buat folder jika belum ada
$upload_dir = "../assets/img/struktur/";
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// === TAMBAH DATA ===
if (isset($_POST['save'])) {
  $nama    = mysqli_real_escape_string($conn, $_POST['nama']);
  $jabatan = mysqli_real_escape_string($conn, $_POST['jabatan']);
  $dibuat_oleh = mysqli_real_escape_string($conn, $_SESSION['admin_nama'] ?? 'Admin');

  $foto = '';
  if (!empty($_FILES['foto']['name'])) {
    $file_name = $_FILES['foto']['name'];
    $file_tmp  = $_FILES['foto']['tmp_name'];
    $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','gif'];
    if (in_array($ext, $allowed)) {
      $foto = uniqid('anggota_', true) . '.' . $ext;
      move_uploaded_file($file_tmp, "../assets/img/struktur/" . $foto);
    }
  }

  $q = "INSERT INTO struktur_anggota (nama, jabatan, foto, dibuat_oleh, dibuat_pada, updated_at)
        VALUES ('$nama','$jabatan','$foto','$dibuat_oleh', NOW(), NOW())";
  $result = mysqli_query($conn, $q);

  $_SESSION['pesan'] = $result ? "simpan" : "gagal";
  echo "<script>window.location='?page=strukturanggota';</script>";
  exit;
}

// === EDIT DATA ===
if (isset($_POST['update'])) {
  $id      = intval($_POST['id_strukturanggota']);
  $nama    = mysqli_real_escape_string($conn, $_POST['nama']);
  $jabatan = mysqli_real_escape_string($conn, $_POST['jabatan']);

  $foto = mysqli_real_escape_string($conn, $_POST['old_foto']);

  if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $file_name = $_FILES['foto']['name'];
    $file_tmp  = $_FILES['foto']['tmp_name'];
    $file_size = $_FILES['foto']['size'];
    $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','gif'];

    if (in_array($ext, $allowed) && $file_size <= 5242880) {
      if ($foto && file_exists("../assets/img/struktur/".$foto)) {
        unlink("../assets/img/struktur/".$foto);
      }

      $foto = uniqid('anggota_', true) . '.' . $ext;

      if (!move_uploaded_file($file_tmp, "../assets/img/struktur/" . $foto)) {
        $_SESSION['pesan'] = "gagal_upload";
        echo "<script>window.location='?page=strukturanggota';</script>";
        exit;
      }
    } else {
      $_SESSION['pesan'] = "format_salah";
      echo "<script>window.location='?page=strukturanggota';</script>";
      exit;
    }
  }

  $q = "UPDATE struktur_anggota
        SET nama='$nama', jabatan='$jabatan', foto='$foto', updated_at=NOW()
        WHERE id_strukturanggota='$id'";
  $result = mysqli_query($conn, $q);

  $_SESSION['pesan'] = $result ? "update" : "gagal";
  echo "<script>window.location='?page=strukturanggota';</script>";
  exit;
}

// === HAPUS DATA SATUAN ===
if (isset($_GET['hapus'])) {
  $id = intval($_GET['hapus']);
  $res = mysqli_query($conn, "SELECT foto FROM struktur_anggota WHERE id_strukturanggota='$id'");
  $row = mysqli_fetch_assoc($res);
  if ($row && $row['foto'] && file_exists('../assets/img/struktur/'.$row['foto'])) {
    unlink('../assets/img/struktur/'.$row['foto']);
  }
  $result = mysqli_query($conn, "DELETE FROM struktur_anggota WHERE id_strukturanggota='$id'");

  $_SESSION['pesan'] = $result ? "hapus" : "gagal";
  echo "<script>window.location='?page=strukturanggota';</script>";
  exit;
}

// === HAPUS TERPILIH ===
if (isset($_POST['delete_selected']) && !empty($_POST['ids'])) {
    $ids = $_POST['ids'];
    foreach ($ids as $id) {
        $id = intval($id);

        $res = mysqli_query($conn, "SELECT foto FROM struktur_anggota WHERE id_strukturanggota='$id'");
        $row = mysqli_fetch_assoc($res);
        if ($row && $row['foto'] && file_exists('../assets/img/struktur/'.$row['foto'])) {
            unlink('../assets/img/struktur/'.$row['foto']);
        }

        mysqli_query($conn, "DELETE FROM struktur_anggota WHERE id_strukturanggota=$id");
    }
    echo "ok";
    exit;
}
?>

<style>
  .anggota-header{
    display:flex;
    align-items:center;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:10px;
  }
  .anggota-header h3{ margin:0; }
  .anggota-actions{
    margin-left:auto;
    display:flex;
    gap:8px;
    flex-wrap:wrap;
    justify-content:flex-end;
  }
</style>

<div class="page-inner">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">

        <!-- Header Card (REVISI POSISI) -->
        <div class="card-header table-bordered">
          <div class="anggota-header">
            <h3 class="h4 mb-0"><i class="fas fa-users mr-2"></i> Struktur Anggota</h3>

            <div class="anggota-actions">
              <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#tambahStrukturModal">
                <i class="fa fa-plus"></i> Tambah Anggota
              </button>

              <button type="button" class="btn btn-danger btn-sm" id="deleteSelected" style="display:none;">
                <i class="fa fa-trash"></i> Hapus Terpilih (<span id="selectedCount">0</span>)
              </button>
            </div>
          </div>
        </div>

        <!-- Body -->
        <div class="card-body table-bordered">
          <div class="table-responsive">
            <table id="basic-datatables" class="table table-bordered" style="width:100%">
              <thead>
                <tr class="text-center text-white" style="background-color: #00114AFF;">
                  <th><input type="checkbox" id="checkAll"></th>
                  <th>No</th>
                  <th>Nama</th>
                  <th>Jabatan</th>
                  <th>Foto</th>
                  <th>Dibuat Oleh</th>
                  <th>Dibuat Pada</th>
                  <th>Diupdate Pada</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $no = 1;
                $list = mysqli_query($conn, "SELECT * FROM struktur_anggota ORDER BY id_strukturanggota ASC");
                if ($list && mysqli_num_rows($list) > 0):
                  while ($l = mysqli_fetch_assoc($list)): ?>
                  <tr>
                    <td class="text-center"><input type="checkbox" name="pilih[]" class="checkbox-item" value="<?= $l['id_strukturanggota'] ?>"></td>
                    <td class="text-center"><?= $no++; ?></td>
                    <td><?= htmlspecialchars($l['nama']); ?></td>
                    <td><?= htmlspecialchars($l['jabatan']); ?></td>
                    <td class="text-center">
                      <?php if ($l['foto'] && file_exists("../assets/img/struktur/".$l['foto'])): ?>
                        <img src="../assets/img/struktur/<?= $l['foto']; ?>" class="img-thumbnail" width="80" alt="Foto <?= htmlspecialchars($l['nama']); ?>">
                      <?php elseif ($l['foto']): ?>
                        <span class="text-warning" title="File tidak ditemukan: <?= $l['foto']; ?>">⚠️ File hilang</span>
                      <?php else: ?>
                        <span class="text-muted">No Image</span>
                      <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($l['dibuat_oleh']); ?></td>
                    <td><?= date('d-m-Y H:i', strtotime($l['dibuat_pada'])); ?></td>
                    <td><?= date('d-m-Y H:i', strtotime($l['updated_at'])); ?></td>
                    <td class="text-center text-nowrap">
                      <button type="button" class="btn btn-warning btn-sm mr-1" data-toggle="modal" data-target="#editStrukturModal<?= $l['id_strukturanggota']; ?>">
                        <i class="fas fa-edit"></i>
                      </button>
                      <button type="button" class="btn btn-danger btn-sm" onclick="hapusData(<?= $l['id_strukturanggota']; ?>)">
                        <i class="fas fa-trash"></i>
                      </button>
                    </td>
                  </tr>

                  <!-- Modal Edit -->
                  <div class="modal fade" id="editStrukturModal<?= $l['id_strukturanggota']; ?>" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                      <div class="modal-content">
                        <form method="POST" enctype="multipart/form-data" id="formEdit<?= $l['id_strukturanggota']; ?>">
                          <div class="modal-header">
                            <h5 class="modal-title">Edit Anggota</h5>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                          </div>
                          <div class="modal-body">
                            <input type="hidden" name="id_strukturanggota" value="<?= $l['id_strukturanggota']; ?>">
                            <input type="hidden" name="old_foto" value="<?= $l['foto']; ?>">

                            <div class="form-group">
                              <label>Nama <span class="text-danger">*</span></label>
                              <input name="nama" type="text" class="form-control" value="<?= htmlspecialchars($l['nama']); ?>" required>
                            </div>
                            <div class="form-group">
                              <label>Jabatan <span class="text-danger">*</span></label>
                              <input name="jabatan" type="text" class="form-control" value="<?= htmlspecialchars($l['jabatan']); ?>" required>
                            </div>
                            <div class="form-group">
                              <label>Foto (Kosongkan jika tidak diganti)</label>
                              <?php if ($l['foto'] && file_exists("../assets/img/struktur/".$l['foto'])): ?>
                                <div class="mb-2">
                                  <img src="../assets/img/struktur/<?= $l['foto']; ?>" class="img-thumbnail" width="150" alt="Preview" id="previewImg<?= $l['id_strukturanggota']; ?>">
                                  <p class="text-muted small mt-1">Foto saat ini: <?= $l['foto']; ?></p>
                                </div>
                              <?php elseif ($l['foto']): ?>
                                <div class="alert alert-warning small mb-2">
                                  File foto tidak ditemukan: <?= $l['foto']; ?>
                                </div>
                              <?php endif; ?>
                              <input name="foto" type="file" class="form-control-file" accept="image/*" onchange="previewImage(this, <?= $l['id_strukturanggota']; ?>)">
                              <small class="form-text text-muted">Format: JPG, JPEG, PNG, GIF (Max 5MB)</small>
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
                  <tr><td colspan="9" class="text-center">Belum ada data anggota struktur.</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahStrukturModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Anggota Struktur</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Nama <span class="text-danger">*</span></label>
            <input name="nama" type="text" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Jabatan <span class="text-danger">*</span></label>
            <input name="jabatan" type="text" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Foto</label>
            <input name="foto" type="file" class="form-control-file" accept="image/*">
            <small class="form-text text-muted">Format: JPG, JPEG, PNG, GIF (Opsional)</small>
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

<!-- SWEETALERT NOTIF -->
<?php if (isset($_SESSION['pesan'])) { ?>
<script>
<?php if ($_SESSION['pesan'] == "simpan") { ?>
  Swal.fire({icon:'success',title:'Berhasil',text:'Anggota berhasil ditambahkan!',confirmButtonText:'OK'})
  .then(()=>{ window.location='?page=strukturanggota'; });
<?php } elseif ($_SESSION['pesan'] == "update") { ?>
  Swal.fire({icon:'success',title:'Berhasil',text:'Data anggota berhasil diperbarui!',confirmButtonText:'OK'})
  .then(()=>{ window.location='?page=strukturanggota'; });
<?php } elseif ($_SESSION['pesan'] == "hapus") { ?>
  Swal.fire({icon:'success',title:'Berhasil',text:'Data anggota berhasil dihapus!',confirmButtonText:'OK'})
  .then(()=>{ window.location='?page=strukturanggota'; });
<?php } else { ?>
  Swal.fire({icon:'error',title:'Gagal',text:'Terjadi kesalahan!',confirmButtonText:'OK'})
  .then(()=>{ window.location='?page=strukturanggota'; });
<?php } ?>
</script>
<?php unset($_SESSION['pesan']); } ?>

<script>
function previewImage(input, id) {
  if (input.files && input.files[0]) {
    var reader = new FileReader();
    reader.onload = function(e) {
      var img = document.getElementById('previewImg' + id);
      if (img) img.src = e.target.result;
    }
    reader.readAsDataURL(input.files[0]);
  }
}

function hapusData(id){
  Swal.fire({
    title: 'Yakin hapus data ini?',
    text: "Data anggota yang dihapus tidak bisa dikembalikan!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Ya, hapus!',
    cancelButtonText: 'Batal'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location='?page=strukturanggota&hapus='+id;
    }
  });
}

document.getElementById('checkAll').addEventListener('change', function(){
  let checkboxes = document.querySelectorAll('input[name="pilih[]"]');
  for (let checkbox of checkboxes) checkbox.checked = this.checked;
  updateSelectedCount();
});

document.querySelectorAll('.checkbox-item').forEach(function(checkbox) {
  checkbox.addEventListener('change', function() {
    updateSelectedCount();
    let totalCheckbox = document.querySelectorAll('.checkbox-item').length;
    let checkedCheckbox = document.querySelectorAll('.checkbox-item:checked').length;
    document.getElementById('checkAll').checked = (totalCheckbox === checkedCheckbox);
  });
});

function updateSelectedCount() {
  let count = document.querySelectorAll('input[name="pilih[]"]:checked').length;
  document.getElementById('selectedCount').textContent = count;

  let btnHapus = document.getElementById('deleteSelected');
  btnHapus.style.display = (count > 0) ? 'inline-block' : 'none';
}

document.getElementById('deleteSelected').addEventListener('click', function() {
  let selected = [];
  document.querySelectorAll('input[name="pilih[]"]:checked').forEach(function(checkbox) {
    selected.push(checkbox.value);
  });

  if (selected.length === 0) {
    Swal.fire({icon:'warning',title:'Oops',text:'Tidak ada data yang dipilih!'});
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

      fetch('?page=strukturanggota', { method:'POST', body:formData })
      .then(response => response.text())
      .then(data => {
        Swal.fire({icon:'success',title:'Berhasil!',text: selected.length + ' anggota berhasil dihapus.'})
        .then(()=>{ location.reload(); });
      })
      .catch(err => {
        Swal.fire({icon:'error',title:'Gagal!',text:'Terjadi kesalahan saat menghapus data.'});
      });
    }
  });
});

document.addEventListener('DOMContentLoaded', updateSelectedCount);
</script>
