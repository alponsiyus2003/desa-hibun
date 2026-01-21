<?php
include '../config/db.php';
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}

// ==================== HAPUS MASSAL ====================
if (isset($_POST['delete_selected']) && !empty($_POST['ids'])) {
    $ids = $_POST['ids']; // array ID
    foreach ($ids as $id) {
        $id = mysqli_real_escape_string($conn, $id);

        // hapus file gambar jika ada
        $cek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT foto FROM galeri WHERE id_galeri='$id'"));
        if (!empty($cek['foto']) && file_exists('../uploads/galeri/'.$cek['foto'])) {
            unlink('../uploads/galeri/'.$cek['foto']);
        }

        mysqli_query($conn, "DELETE FROM galeri WHERE id_galeri='$id'");
    }
    echo "ok";
    exit;
}

// ==================== SIMPAN DATA ====================
if (isset($_POST['save'])) {
  $judul = mysqli_real_escape_string($conn, $_POST['judul']);
  $dibuat_oleh = $_SESSION['admin_nama'] ?? 'Tidak diketahui';

  $foto = $_FILES['foto']['name'];
  $tmp  = $_FILES['foto']['tmp_name'];
  $folder = "../uploads/galeri/";

  if (!file_exists($folder)) {
    mkdir($folder, 0777, true);
  }

  $ext = strtolower(pathinfo($foto, PATHINFO_EXTENSION));
  $allowed_ext = array('jpg', 'jpeg', 'png', 'gif', 'webp');

  if (in_array($ext, $allowed_ext)) {
    $foto_baru = uniqid('galeri_', true) . '.' . $ext;
    $path = $folder . $foto_baru;

    if (move_uploaded_file($tmp, $path)) {
      mysqli_query($conn, "INSERT INTO galeri (judul, foto, dibuat_oleh, created_at) VALUES ('$judul', '$foto_baru', '$dibuat_oleh', NOW())");
      echo "<script>
        Swal.fire({ title: 'Berhasil!', text: 'Foto berhasil ditambahkan.', icon: 'success' })
        .then(() => { window.location = '?page=galeri'; });
      </script>";
    } else {
      echo "<script>
        Swal.fire({ title: 'Gagal!', text: 'Gagal upload gambar.', icon: 'error' });
      </script>";
    }
  } else {
    echo "<script>
      Swal.fire({ title: 'Gagal!', text: 'Format file tidak valid!', icon: 'error' });
    </script>";
  }
}

// ==================== UPDATE DATA ====================
if (isset($_POST['update'])) {
  $id    = mysqli_real_escape_string($conn, $_POST['id_galeri']);
  $judul = mysqli_real_escape_string($conn, $_POST['judul']);

  $foto_sql = '';
  if (isset($_FILES['foto']) && $_FILES['foto']['name'] != '') {
    $file_name = $_FILES['foto']['name'];
    $file_tmp  = $_FILES['foto']['tmp_name'];
    $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $allowed_ext = array('jpg', 'jpeg', 'png', 'gif', 'webp');

    if (in_array($file_ext, $allowed_ext)) {
      // Hapus gambar lama
      $q = mysqli_query($conn, "SELECT foto FROM galeri WHERE id_galeri='$id'");
      $row = mysqli_fetch_assoc($q);
      if (!empty($row['foto'])) {
        $old_path = '../uploads/galeri/' . $row['foto'];
        if (file_exists($old_path)) unlink($old_path);
      }

      $foto = uniqid('galeri_', true) . '.' . $file_ext;
      move_uploaded_file($file_tmp, '../uploads/galeri/' . $foto);
      $foto_sql = ", foto='$foto'";
    }
  }

  $query = "UPDATE galeri SET 
              judul='$judul'
              $foto_sql,
              updated_at=NOW()
            WHERE id_galeri='$id'";
  $result = mysqli_query($conn, $query);

  if ($result) {
    echo "<script>
            Swal.fire('Berhasil!', 'Galeri berhasil diperbarui.', 'success')
              .then(() => window.location='?page=galeri');
          </script>";
  } else {
    echo "<script>
            Swal.fire('Gagal!', 'Gagal memperbarui galeri.', 'error');
          </script>";
  }
}

// ==================== HAPUS DATA ====================
if (isset($_POST['delete'])) {
  $id = mysqli_real_escape_string($conn, $_POST['id_galeri']);

  $q = mysqli_query($conn, "SELECT foto FROM galeri WHERE id_galeri='$id'");
  $row = mysqli_fetch_assoc($q);

  if (!empty($row['foto'])) {
    $path = '../uploads/galeri/' . $row['foto'];
    if (file_exists($path)) unlink($path);
  }

  $result = mysqli_query($conn, "DELETE FROM galeri WHERE id_galeri='$id'");

  if ($result) {
    echo "<script>
      Swal.fire({ title: 'Berhasil!', text: 'Data galeri dihapus.', icon: 'success' })
      .then(() => { window.location = '?page=galeri'; });
    </script>";
  } else {
    echo "<script>
      Swal.fire({ title: 'Gagal!', text: 'Gagal menghapus data.', icon: 'error' });
    </script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Galeri Admin</title>

  <!-- CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.6.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10/dist/sweetalert2.min.css">

  <!-- DataTables -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

  <style>
    /* Header bar seperti pengguna/struktur */
    .page-headbar{
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:10px;
      flex-wrap:wrap;
      margin-bottom:12px;
    }
    .page-headbar .page-title{
      margin:0;
      font-weight:600;
    }
    .page-actions{
      display:flex;
      gap:8px;
      align-items:center;
      justify-content:flex-end;
      flex-wrap:wrap;
      margin-left:auto;
    }
    #deleteSelected { display:none; }

    /* DataTables scroll halus */
    .dataTables_scrollBody{
      -webkit-overflow-scrolling: touch;
    }

    /* Mobile: rapikan judul & tombol sejajar */
    @media (max-width: 767.98px){
      .page-inner{ padding-top:35px; }
      .page-headbar{ flex-wrap:nowrap; }
      .page-title{ font-size:16px; }
      .page-actions .btn{ padding:.25rem .5rem; font-size:12px; }
    }

    /* Mobile: rapikan Show & Search jadi full width */
    @media (max-width: 575.98px) {
      div.dataTables_wrapper div.dataTables_length,
      div.dataTables_wrapper div.dataTables_filter {
        float: none !important;
        text-align: left !important;
        width: 100% !important;
      }
      div.dataTables_wrapper div.dataTables_filter { margin-top: 8px; }
      div.dataTables_wrapper div.dataTables_filter input {
        width: 100% !important;
        margin-left: 0 !important;
      }
      div.dataTables_wrapper div.dataTables_length select {
        width: 100% !important;
      }
    }

    /* Thumbnail foto */
    .thumb{
      width:90px;
      height:auto;
      border-radius:4px;
    }
  </style>
</head>

<body>
<div class="page-inner p-4">

  <!-- HEADER (Judul kiri, tombol kanan) -->
  <div class="page-headbar">
    <h4 class="page-title"><i class="fas fa-image mr-2"></i> Galeri</h4>

    <div class="page-actions">
      <button class="btn btn-danger btn-sm" id="deleteSelected">
        <i class="fas fa-trash mr-1"></i>
        Hapus Terpilih (<span id="selectedCount">0</span>)
      </button>

      <a href="#" class="btn btn-info btn-sm" data-toggle="modal" data-target="#tambahGaleriModal">
        <i class="fas fa-plus-circle mr-1"></i> Tambah Galeri
      </a>
    </div>
  </div>

  <div class="card">
    <div class="card-body table-bordered">

      <!-- PENTING: HAPUS table-responsive, biar DataTables yang handle scroll -->
      <table id="basic-datatables" class="table table-bordered" style="width:100%">
        <thead>
          <tr class="text-center text-white" style="background-color:#00114AFF;">
            <th style="width:30px;"><input type="checkbox" id="select_all"></th>
            <th style="width:60px;">No</th>
            <th style="width:120px;">Foto</th>
            <th>Judul</th>
            <th>Dibuat Oleh</th>
            <th style="width:150px;">Dibuat Pada</th>
            <th style="width:150px;">Diupdate Pada</th>
            <th style="width:120px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $galeri = mysqli_query($conn, "SELECT * FROM galeri ORDER BY id_galeri ASC");
          $no = 1;
          while ($g = mysqli_fetch_assoc($galeri)) { ?>
            <tr class="text-center">
              <td><input type="checkbox" class="checkbox-item" value="<?= $g['id_galeri']; ?>"></td>
              <td><?= $no++; ?>.</td>
              <td>
                <?php if (!empty($g['foto'])) { ?>
                  <img src="../uploads/galeri/<?= htmlspecialchars($g['foto']) ?>" class="img-thumbnail thumb" alt="foto">
                <?php } else { echo "-"; } ?>
              </td>
              <td class="text-left"><?= htmlspecialchars($g['judul']); ?></td>
              <td><?= htmlspecialchars($g['dibuat_oleh'] ?? '-'); ?></td>
              <td><?= !empty($g['created_at']) ? date('d-m-Y H:i', strtotime($g['created_at'])) : '-'; ?></td>
              <td><?= !empty($g['updated_at']) ? date('d-m-Y H:i', strtotime($g['updated_at'])) : '-'; ?></td>
              <td>
                <div class="d-flex justify-content-center" style="gap:6px;">
                  <a href="#" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editGaleriModal<?= $g['id_galeri'] ?>">
                    <i class="fas fa-edit"></i>
                  </a>
                  <a href="#" class="btn btn-danger btn-sm" onclick="confirmDelete(<?= $g['id_galeri'] ?>)">
                    <i class="fas fa-trash-alt"></i>
                  </a>
                </div>
              </td>
            </tr>

            <!-- Modal Edit Galeri -->
            <div class="modal fade" id="editGaleriModal<?= $g['id_galeri'] ?>" tabindex="-1" role="dialog">
              <div class="modal-dialog modal-lg">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-2"></i> Edit Galeri</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                  </div>
                  <div class="modal-body">
                    <form action="?page=galeri" method="post" enctype="multipart/form-data">
                      <input type="hidden" name="id_galeri" value="<?= $g['id_galeri'] ?>">

                      <div class="form-group">
                        <label>Judul Foto</label>
                        <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($g['judul']) ?>" required>
                      </div>

                      <div class="form-group">
                        <label>Foto Saat Ini</label><br>
                        <img src="../uploads/galeri/<?= htmlspecialchars($g['foto']) ?>" width="150" class="img-thumbnail mb-2">
                      </div>

                      <div class="form-group">
                        <label>Ganti Foto (Opsional)</label>
                        <input type="file" name="foto" class="form-control-file" accept="image/*">
                        <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti foto</small>
                      </div>

                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        <button name="update" type="submit" class="btn btn-primary">
                          <i class="fas fa-save mr-1"></i> Update
                        </button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>

          <?php } ?>
        </tbody>
      </table>

    </div>
  </div>

  <!-- Modal Tambah Galeri -->
  <div class="modal fade" id="tambahGaleriModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title font-weight-bold"><i class="fas fa-image mr-2"></i> Tambah Galeri</h5>
          <button class="close" type="button" data-dismiss="modal"><span>&times;</span></button>
        </div>
        <form action="?page=galeri" method="post" enctype="multipart/form-data">
          <div class="modal-body">
            <div class="form-group">
              <label>Judul Foto</label>
              <input type="text" name="judul" class="form-control" placeholder="Judul Foto" required>
            </div>
            <div class="form-group">
              <label>Pilih Foto</label>
              <input type="file" name="foto" class="form-control-file" accept="image/*" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            <button name="save" type="submit" class="btn btn-success">
              <i class="far fa-save mr-1"></i> Simpan
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

</div>

<!-- JS (URUTAN WAJIB) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
  // Init DataTables: scrollX agar tabel yg geser, show/search tetap di tempat
  $(document).ready(function () {
    if ($('#basic-datatables').length && !$.fn.DataTable.isDataTable('#basic-datatables')) {
      $('#basic-datatables').DataTable({
        scrollX: true,
        autoWidth: false
      });
    }
  });

  function confirmDelete(id) {
    Swal.fire({
      title: 'Yakin ingin hapus foto ini?',
      text: "Data dan file gambar akan dihapus permanen!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya, hapus!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '?page=galeri';

        const idInput = document.createElement('input');
        idInput.type = 'hidden';
        idInput.name = 'id_galeri';
        idInput.value = id;

        const deleteInput = document.createElement('input');
        deleteInput.type = 'hidden';
        deleteInput.name = 'delete';
        deleteInput.value = '1';

        form.appendChild(idInput);
        form.appendChild(deleteInput);
        document.body.appendChild(form);
        form.submit();
      }
    });
  }

  // Pilih semua checkbox
  $(document).on('change', '#select_all', function () {
    $('.checkbox-item').prop('checked', this.checked);
    updateSelectedCount();
  });

  // Checkbox item
  $(document).on('change', '.checkbox-item', function () {
    updateSelectedCount();

    if (!this.checked) $('#select_all').prop('checked', false);
    if ($('.checkbox-item:checked').length === $('.checkbox-item').length) $('#select_all').prop('checked', true);
  });

  // Update counter & show/hide tombol hapus
  function updateSelectedCount() {
    let count = $('.checkbox-item:checked').length;
    $('#selectedCount').text(count);
    if (count > 0) $('#deleteSelected').show();
    else $('#deleteSelected').hide();
  }

  // Hapus massal
  $(document).on('click', '#deleteSelected', function () {
    let selected = [];
    $('.checkbox-item:checked').each(function () {
      selected.push($(this).val());
    });

    if (selected.length === 0) {
      Swal.fire({ icon: 'warning', title: 'Oops', text: 'Tidak ada data yang dipilih!' });
      return;
    }

    Swal.fire({
      title: 'Anda yakin?',
      text: 'Anda yakin ingin menghapus ' + selected.length + ' foto ini?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya, hapus!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        $.post('?page=galeri', { delete_selected: true, ids: selected }, function (resp) {
          Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: selected.length + ' foto berhasil dihapus.'
          }).then(() => location.reload());
        });
      }
    });
  });
</script>

</body>
</html>
