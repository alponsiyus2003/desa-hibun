<?php
include '../config/db.php';

// ==================== HAPUS MASSAL ====================
if (isset($_POST['delete_selected']) && !empty($_POST['ids'])) {
    $ids = $_POST['ids']; // array ID
    foreach ($ids as $id) {
        $id = mysqli_real_escape_string($conn, $id);

        // hapus file gambar jika ada
        $cek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM berita WHERE id='$id'"));
        if ($cek['image'] && file_exists('../uploads/berita/'.$cek['image'])) {
            unlink('../uploads/berita/'.$cek['image']);
        }

        mysqli_query($conn, "DELETE FROM berita WHERE id='$id'");
    }
    echo "ok"; // agar ajax dapat respon
    exit;
}

// ==================== SIMPAN DATA ====================
if (isset($_POST['save'])) {
  $nama = $_POST['nama'];
  $slug = $_POST['slug'];
  $deskripsi = $_POST['deskripsi'];
  $dibuat_oleh = $_SESSION['admin_nama'] ?? 'Tidak diketahui';

  // Handle image upload
  $image = '';
  if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {
    $file_name = $_FILES['image']['name'];
    $file_tmp = $_FILES['image']['tmp_name'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $allowed_ext = array('jpg', 'jpeg', 'png', 'gif');

    if (in_array($file_ext, $allowed_ext)) {
      $image = uniqid('img_', true) . '.' . $file_ext;
      move_uploaded_file($file_tmp, '../uploads/berita/' . $image);
    }
  }

  $query = "INSERT INTO berita (nama, slug, image, deskripsi, dibuat_oleh, created_at) 
            VALUES ('$nama', '$slug', '$image', '$deskripsi', '$dibuat_oleh', NOW())";
  $result = mysqli_query($conn, $query);

  if ($result) {
    echo "<script>
            Swal.fire('Berhasil!', 'Berita berhasil ditambahkan.', 'success')
              .then(() => window.location='?page=berita');
          </script>";
  }
}

// ==================== UPDATE DATA ====================
if (isset($_POST['update'])) {
  $id = $_POST['id'];
  $nama = $_POST['nama'];
  $slug = $_POST['slug'];
  $deskripsi = $_POST['deskripsi'];

  // Jika upload gambar baru
  $image_sql = '';
  if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {
    $file_name = $_FILES['image']['name'];
    $file_tmp = $_FILES['image']['tmp_name'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $allowed_ext = array('jpg', 'jpeg', 'png', 'gif');

    if (in_array($file_ext, $allowed_ext)) {
      $image = uniqid('img_', true) . '.' . $file_ext;
      move_uploaded_file($file_tmp, '../uploads/berita/' . $image);
      $image_sql = ", image='$image'";
    }
  }

  $query = "UPDATE berita SET 
              nama='$nama',
              slug='$slug',
              deskripsi='$deskripsi'
              $image_sql,
              update_pada=NOW()
            WHERE id='$id'";
  $result = mysqli_query($conn, $query);

  if ($result) {
    echo "<script>
            Swal.fire('Berhasil!', 'Berita berhasil diperbarui.', 'success')
              .then(() => window.location='?page=berita');
          </script>";
  }
}

// ==================== HAPUS DATA ====================
if (isset($_POST['delete'])) {
  $id = $_POST['id'];

  // hapus gambar
  $q = mysqli_query($conn, "SELECT image FROM berita WHERE id='$id'");
  $row = mysqli_fetch_assoc($q);
  if ($row['image']) {
    $path = '../uploads/berita/' . $row['image'];
    if (file_exists($path)) unlink($path);
  }

  mysqli_query($conn, "DELETE FROM berita WHERE id='$id'");
  echo "<script>
          Swal.fire('Dihapus!', 'Berita berhasil dihapus.', 'success')
            .then(() => window.location='?page=berita');
        </script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10/dist/sweetalert2.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10/dist/sweetalert2.all.min.js"></script>

  <!-- jQuery & Bootstrap JS agar modal bisa jalan -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  
  <style>
    /* DataTables scrollX: supaya scroll halus */
    .dataTables_scrollBody {
      -webkit-overflow-scrolling: touch;
    }
  </style>
</head>

<body>
  <div class="page-inner">
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <!-- Header Card -->
          <div class="card-header d-flex justify-content-between align-items-center table-bordered">
            <h3 class="h4 mb-0"><i class="fas fa-newspaper mr-2"></i> Data Berita</h3>
            <div>
              <button class="btn btn-danger btn-sm" id="deleteSelected" style="display:none;">
                <i class="fa fa-trash"></i> Hapus Terpilih 
                <span id="selectedCount" class="badge badge-light ml-1">0</span>
              </button>
              <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#tambahBeritaModal">
                <i class="fa fa-plus"></i> Tambah Berita
              </button>
            </div>
          </div>

          <!-- Body -->
          <div class="card-body table-bordered">
            <!-- HAPUS div table-responsive agar Show/Search tidak ikut geser -->
            <table id="basic-datatables" class="table table-bordered" style="width:100%">
              <thead>
                <tr class="text-center text-white" style="background-color: #00114AFF;">
                  <th><input type="checkbox" id="select_all"></th>
                  <th>No</th>
                  <th>Judul</th>
                  <th>Slug</th>
                  <th>Gambar</th>
                  <th>Deskripsi</th>
                  <th>Dibuat Oleh</th>
                  <th>Dibuat Pada</th>
                  <th>Update Pada</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $no = 1;
                $berita = mysqli_query($conn, "SELECT * FROM berita ORDER BY created_at DESC");
                foreach ($berita as $b) { ?>
                  <tr>
                    <td class="text-center"><input type="checkbox" class="checkbox-item" value="<?= $b['id']; ?>"></td>
                    <td class="text-center"><?= $no++; ?></td>
                    <td><?= htmlspecialchars($b['nama']); ?></td>
                    <td><?= htmlspecialchars($b['slug']); ?></td>
                    <td class="text-center">
                      <?php if ($b['image']) : ?>
                        <img src="../uploads/berita/<?= $b['image']; ?>" width="80" class="img-thumbnail">
                      <?php else : ?>
                        <span class="text-muted">No Image</span>
                      <?php endif; ?>
                    </td>
                    <td><?= substr(htmlspecialchars($b['deskripsi']), 0, 80) . '...'; ?></td>
                    <td><?= htmlspecialchars($b['dibuat_oleh']); ?></td>
                    <td><?= date('d-m-Y H:i', strtotime($b['created_at'])); ?></td>
                    <td><?= $b['update_pada'] ? date('d-m-Y H:i', strtotime($b['update_pada'])) : '-'; ?></td>
                    <td class="text-center text-nowrap">
                      <button class="btn btn-warning btn-sm mr-1" data-toggle="modal" data-target="#editBeritaModal<?= $b['id'] ?>">
                        <i class="fas fa-edit"></i>
                      </button>
                      <button class="btn btn-danger btn-sm" onclick="confirmDelete(<?= $b['id'] ?>)">
                        <i class="fas fa-trash"></i>
                      </button>
                    </td>
                  </tr>

                  <!-- Modal Edit -->
                  <div class="modal fade" id="editBeritaModal<?= $b['id'] ?>" tabindex="-1" role="dialog">
                    <div class="modal-dialog modal-lg">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title">Edit Berita</h5>
                          <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                          <form action="?page=berita" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?= $b['id'] ?>">
                            <div class="form-group">
                              <label>Judul <span class="text-danger">*</span></label>
                              <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($b['nama']) ?>" required>
                            </div>
                            <div class="form-group">
                              <label>Slug <span class="text-danger">*</span></label>
                              <input type="text" name="slug" class="form-control" value="<?= htmlspecialchars($b['slug']) ?>" required>
                            </div>
                            <div class="form-group">
                              <label>Deskripsi</label>
                              <textarea name="deskripsi" class="form-control" rows="4"><?= htmlspecialchars($b['deskripsi']) ?></textarea>
                            </div>
                            <div class="form-group">
                              <label>Ganti Gambar (Opsional)</label>
                              <?php if ($b['image']) : ?>
                                <div class="mb-2">
                                  <img src="../uploads/berita/<?= $b['image']; ?>" width="150" class="img-thumbnail">
                                  <p class="text-muted small mt-1">Gambar saat ini</p>
                                </div>
                              <?php endif; ?>
                              <input type="file" name="image" class="form-control-file" accept="image/*">
                              <small class="form-text text-muted">Format: JPG, JPEG, PNG, GIF</small>
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                              <button type="submit" name="update" class="btn btn-primary">Update</button>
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
      </div>
    </div>
  </div>

  <!-- Modal Tambah -->
  <div class="modal fade" id="tambahBeritaModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Berita</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <form action="?page=berita" method="post" enctype="multipart/form-data">
            <div class="form-group">
              <label>Judul <span class="text-danger">*</span></label>
              <input type="text" name="nama" id="nama" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Slug <span class="text-danger">*</span></label>
              <input type="text" name="slug" id="slug" class="form-control" required>
              <small class="form-text text-muted">Slug akan otomatis dibuat dari judul</small>
            </div>
            <div class="form-group">
              <label>Deskripsi <span class="text-danger">*</span></label>
              <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
            </div>
            <div class="form-group">
              <label>Gambar</label>
              <input type="file" name="image" class="form-control-file" accept="image/*">
              <small class="form-text text-muted">Format: JPG, JPEG, PNG, GIF (Opsional)</small>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
              <button type="submit" name="save" class="btn btn-success">Simpan</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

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

    // ================== CONFIRM DELETE ==================
    function confirmDelete(id) {
      Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Berita yang dihapus tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          const form = document.createElement('form');
          form.method = 'POST';
          form.action = '?page=berita';

          const idInput = document.createElement('input');
          idInput.type = 'hidden';
          idInput.name = 'id';
          idInput.value = id;

          const deleteInput = document.createElement('input');
          deleteInput.type = 'hidden';
          deleteInput.name = 'delete';

          form.appendChild(idInput);
          form.appendChild(deleteInput);
          document.body.appendChild(form);
          form.submit();
        }
      })
    }

    // Auto generate slug dari judul
    document.getElementById('nama').addEventListener('input', function() {
      const title = this.value;
      const slug = title.toLowerCase()
        .replace(/[^\w ]+/g, '')
        .replace(/ +/g, '-');
      document.getElementById('slug').value = slug;
    });

    // Pilih semua checkbox
    $('#select_all').click(function() {
      $('.checkbox-item').prop('checked', this.checked);
      updateSelectedCount();
    });

    // Update count saat checkbox item diklik
    $(document).on('change', '.checkbox-item', function() {
      updateSelectedCount();
      
      // Update status select_all
      let totalCheckbox = $('.checkbox-item').length;
      let checkedCheckbox = $('.checkbox-item:checked').length;
      $('#select_all').prop('checked', totalCheckbox === checkedCheckbox);
    });

    // Fungsi update counter
    function updateSelectedCount() {
      let count = $('.checkbox-item:checked').length;
      $('#selectedCount').text(count);
      
      if (count > 0) {
        $('#deleteSelected').show();
      } else {
        $('#deleteSelected').hide();
      }
    }

    // Hapus massal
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
        text: 'Anda yakin ingin menghapus ' + selected.length + ' berita ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          $.post('?page=berita', {delete_selected: true, ids: selected}, function(resp) {
            Swal.fire({
              icon: 'success',
              title: 'Berhasil!',
              text: selected.length + ' berita berhasil dihapus.'
            }).then(() => {
              location.reload();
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
</body>
</html>