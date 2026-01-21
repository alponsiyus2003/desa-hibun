<?php
include '../config/db.php';
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}

// ==================== SIMPAN DATA ====================
if (isset($_POST['save'])) {
    $nama_desa = mysqli_real_escape_string($conn, $_POST['nama_desa']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $link_kecamatan = mysqli_real_escape_string($conn, $_POST['link_kecamatan']);
    $link_kabupaten = mysqli_real_escape_string($conn, $_POST['link_kabupaten']);
    $facebook = mysqli_real_escape_string($conn, $_POST['facebook']);
    $instagram = mysqli_real_escape_string($conn, $_POST['instagram']);
    $twitter = mysqli_real_escape_string($conn, $_POST['twitter']);
    $dibuat_oleh = $_SESSION['admin_id'] ?? 1;

    $logo = '';
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        if (!file_exists('../uploads/footer/')) {
            mkdir('../uploads/footer/', 0777, true);
        }

        $file_name = $_FILES['logo']['name'];
        $file_tmp = $_FILES['logo']['tmp_name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = array('jpg', 'jpeg', 'png', 'gif', 'webp', 'svg');

        if (in_array($file_ext, $allowed_ext)) {
            $logo = 'logo_' . time() . '.' . $file_ext;
            move_uploaded_file($file_tmp, '../uploads/footer/' . $logo);
        }
    }

    $query = "INSERT INTO footer (nama_desa, alamat, telepon, email, logo, link_kecamatan, link_kabupaten, facebook, instagram, twitter, dibuat_oleh, created_at) 
              VALUES ('$nama_desa', '$alamat', '$telepon', '$email', '$logo', '$link_kecamatan', '$link_kabupaten', '$facebook', '$instagram', '$twitter', '$dibuat_oleh', NOW())";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>
                Swal.fire('Berhasil!', 'Footer berhasil ditambahkan.', 'success')
                  .then(() => window.location='?page=footer');
              </script>";
    } else {
        echo "<script>
                Swal.fire('Gagal!', 'Terjadi kesalahan saat menyimpan footer.', 'error');
              </script>";
    }
}

// ==================== UPDATE DATA ====================
if (isset($_POST['update'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $nama_desa = mysqli_real_escape_string($conn, $_POST['nama_desa']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $link_kecamatan = mysqli_real_escape_string($conn, $_POST['link_kecamatan']);
    $link_kabupaten = mysqli_real_escape_string($conn, $_POST['link_kabupaten']);
    $facebook = mysqli_real_escape_string($conn, $_POST['facebook']);
    $instagram = mysqli_real_escape_string($conn, $_POST['instagram']);
    $twitter = mysqli_real_escape_string($conn, $_POST['twitter']);
    $updated_by = $_SESSION['admin_id'] ?? 1;

    $existing = mysqli_fetch_assoc(mysqli_query($conn, "SELECT logo FROM footer WHERE id='$id'"));
    $logo = $existing['logo'];

    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        if (!file_exists('../uploads/footer/')) {
            mkdir('../uploads/footer/', 0777, true);
        }

        if ($logo && file_exists('../uploads/footer/' . $logo)) {
            unlink('../uploads/footer/' . $logo);
        }

        $file_name = $_FILES['logo']['name'];
        $file_tmp = $_FILES['logo']['tmp_name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = array('jpg', 'jpeg', 'png', 'gif', 'webp', 'svg');

        if (in_array($file_ext, $allowed_ext)) {
            $logo = 'logo_' . time() . '.' . $file_ext;
            move_uploaded_file($file_tmp, '../uploads/footer/' . $logo);
        }
    }

    $query = "UPDATE footer SET 
                nama_desa='$nama_desa',
                alamat='$alamat',
                telepon='$telepon',
                email='$email',
                logo='$logo',
                link_kecamatan='$link_kecamatan',
                link_kabupaten='$link_kabupaten',
                facebook='$facebook',
                instagram='$instagram',
                twitter='$twitter',
                updated_by='$updated_by',
                updated_at=NOW()
              WHERE id='$id'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>
                Swal.fire('Berhasil!', 'Footer berhasil diperbarui.', 'success')
                  .then(() => window.location='?page=footer');
              </script>";
    }
}

// ==================== HAPUS DATA ====================
if (isset($_POST['delete'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);

    $query = mysqli_query($conn, "SELECT logo FROM footer WHERE id='$id'");
    $row = mysqli_fetch_assoc($query);

    if ($row['logo'] && file_exists('../uploads/footer/' . $row['logo'])) {
        unlink('../uploads/footer/' . $row['logo']);
    }

    mysqli_query($conn, "DELETE FROM footer WHERE id='$id'");
    echo "<script>
            Swal.fire('Dihapus!', 'Footer berhasil dihapus.', 'success')
              .then(() => window.location='?page=footer');
          </script>";
}

// ==================== HAPUS TERPILIH ====================
if (isset($_POST['delete_selected'])) {
    $ids = $_POST['selected_ids'];

    foreach ($ids as $id) {
        $id = mysqli_real_escape_string($conn, $id);

        $query = mysqli_query($conn, "SELECT logo FROM footer WHERE id='$id'");
        $row = mysqli_fetch_assoc($query);

        if ($row['logo'] && file_exists('../uploads/footer/' . $row['logo'])) {
            unlink('../uploads/footer/' . $row['logo']);
        }

        mysqli_query($conn, "DELETE FROM footer WHERE id='$id'");
    }

    echo "<script>
            Swal.fire('Berhasil!', 'Data terpilih berhasil dihapus.', 'success')
              .then(() => window.location='?page=footer');
          </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10/dist/sweetalert2.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10/dist/sweetalert2.all.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  
  <!-- DataTables -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

  <style>
    .logo-preview {
      width: 100px;
      height: 100px;
      object-fit: contain;
      border: 1px solid #ddd;
      border-radius: 5px;
      padding: 5px;
      background: #f8f9fa;
    }

    #deleteSelectedBtn { 
      display: none;
      transition: all .2s ease;
    }
    
    .badge-count {
      background: #fff;
      color: #111;
      font-weight: bold;
      padding: 3px 10px;
      border-radius: 12px;
      margin-left: 6px;
      font-size: 13px;
    }

    /* Supaya scrollX halus */
    .dataTables_scrollBody {
      -webkit-overflow-scrolling: touch;
    }

    /* Header sejajar seperti struktur anggota */
    .footer-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 10px;
    }
    .footer-header h4 {
      margin: 0;
      font-weight: 600;
    }
    .footer-actions {
      margin-left: auto;
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
      justify-content: flex-end;
    }

    /* ===== KHUSUS MOBILE: tampilan seperti Daftar Pengguna & Banner ===== */
    @media (max-width: 767.98px) {
      .footer-header h4 {
        font-size: 14px;
      }
      
      .footer-actions .btn {
        font-size: 12px;
        padding: 4px 8px;
      }
      
      .footer-actions .btn i {
        font-size: 11px;
      }

      /* Show entries & Search di mobile */
      div.dataTables_wrapper div.dataTables_length,
      div.dataTables_wrapper div.dataTables_filter {
        float: none !important;
        text-align: left !important;
        width: 100% !important;
      }
      div.dataTables_wrapper div.dataTables_filter {
        margin-top: 8px;
      }
      div.dataTables_wrapper div.dataTables_filter input {
        width: 100% !important;
        margin-left: 0 !important;
      }
    }
  </style>
</head>

<body>
  <div class="page-inner">
    <div class="card">
      <!-- Header Card seperti Banner & Daftar Pengguna -->
      <div class="card-header table-bordered">
        <div class="footer-header">
          <h4><i class="fas fa-align-center mr-2"></i> Pengaturan Footer</h4>

          <div class="footer-actions">
            <button class="btn btn-danger btn-sm" id="deleteSelectedBtn" onclick="deleteSelected()">
              <i class="fa fa-trash"></i> Hapus Terpilih
              <span class="badge-count" id="selectedCount">0</span>
            </button>

            <a href="#" class="btn btn-info btn-sm" data-toggle="modal" data-target="#tambahFooterModal">
              <i class="fas fa-plus mr-1"></i> Tambah Footer
            </a>
          </div>
        </div>
      </div>

      <div class="card-body table-bordered">
        <!-- HAPUS div table-responsive, biar DataTables yang handle scrollX -->
        <table id="basic-datatables" class="table table-bordered" style="width:100%">
          <thead>
            <tr class="text-center text-white" style="background-color: #00114AFF;">
              <th style="width:35px;"><input type="checkbox" id="checkAll"></th>
              <th>No</th>
              <th>Logo</th>
              <th>Nama Desa</th>
              <th>Alamat</th>
              <th>Telepon</th>
              <th>Email</th>
              <th>Link Kecamatan</th>
              <th>Link Kabupaten</th>
              <th>Sosial Media</th>
              <th>Dibuat Oleh</th>
              <th>Dibuat Pada</th>
              <th>Diperbarui Pada</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            $footer = mysqli_query($conn, "SELECT * FROM footer ORDER BY created_at DESC");
            while ($f = mysqli_fetch_assoc($footer)) {
              $admin_query = mysqli_query($conn, "SELECT nama FROM admin WHERE id='".$f['dibuat_oleh']."'");
              $admin = mysqli_fetch_assoc($admin_query);
              $admin_name = $admin['nama'] ?? 'Admin';
            ?>
              <tr>
                <td class="text-center"><input type="checkbox" class="checkbox-item" value="<?= $f['id'] ?>"></td>
                <td class="text-center"><?= $no++; ?>.</td>
                <td class="text-center">
                  <?php if ($f['logo']) { ?>
                    <img src="../uploads/footer/<?= $f['logo']; ?>" class="logo-preview" alt="Logo">
                  <?php } else { ?>
                    <span class="text-muted">Tidak ada logo</span>
                  <?php } ?>
                </td>
                <td><?= htmlspecialchars($f['nama_desa']); ?></td>
                <td><?= htmlspecialchars($f['alamat']); ?></td>
                <td><?= htmlspecialchars($f['telepon']); ?></td>
                <td><?= htmlspecialchars($f['email']); ?></td>
                <td><?= $f['link_kecamatan'] ? '<a href="'.$f['link_kecamatan'].'" target="_blank">Lihat Link</a>' : '-'; ?></td>
                <td><?= $f['link_kabupaten'] ? '<a href="'.$f['link_kabupaten'].'" target="_blank">Lihat Link</a>' : '-'; ?></td>
                <td>
                  <?php if ($f['facebook']) { ?>
                    <a href="<?= $f['facebook'] ?>" target="_blank" class="btn btn-sm btn-primary mr-1"><i class="fab fa-facebook"></i></a>
                  <?php } ?>
                  <?php if ($f['instagram']) { ?>
                    <a href="<?= $f['instagram'] ?>" target="_blank" class="btn btn-sm btn-danger mr-1"><i class="fab fa-instagram"></i></a>
                  <?php } ?>
                  <?php if ($f['twitter']) { ?>
                    <a href="<?= $f['twitter'] ?>" target="_blank" class="btn btn-sm btn-info"><i class="fab fa-twitter"></i></a>
                  <?php } ?>
                </td>
                <td><?= $admin_name; ?></td>
                <td><?= date('d-m-Y H:i', strtotime($f['created_at'])); ?></td>
                <td><?= $f['updated_at'] ? date('d-m-Y H:i', strtotime($f['updated_at'])) : '-'; ?></td>
                <td class="text-center">
                  <div class="d-flex justify-content-center">
                    <a href="#" class="btn btn-warning btn-sm mr-2" data-toggle="modal" data-target="#editFooterModal<?= $f['id'] ?>"><i class="fas fa-edit"></i></a>
                    <a class="btn btn-danger btn-sm" href="#" onclick="confirmDelete(<?= $f['id'] ?>)"><i class="fas fa-trash"></i></a>
                  </div>
                </td>
              </tr>

              <!-- Modal Edit -->
              <div class="modal fade" id="editFooterModal<?= $f['id'] ?>" tabindex="-1" role="dialog">
                <div class="modal-dialog modal-lg">
                  <div class="modal-content">
                    <div class="modal-header" style="background-color: #00114AFF; color: white;">
                      <h5 class="modal-title"><i class="fas fa-edit mr-2"></i> Edit Footer</h5>
                      <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                      <form action="?page=footer" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?= $f['id'] ?>">
                        <div class="row">
                          <div class="col-md-6">
                            <div class="form-group">
                              <label>Nama Desa *</label>
                              <input type="text" name="nama_desa" class="form-control" value="<?= htmlspecialchars($f['nama_desa']) ?>" required>
                            </div>
                          </div>
                          <div class="col-md-6">
                            <div class="form-group">
                              <label>Telepon *</label>
                              <input type="text" name="telepon" class="form-control" value="<?= htmlspecialchars($f['telepon']) ?>" required>
                            </div>
                          </div>
                        </div>

                        <div class="form-group">
                          <label>Alamat *</label>
                          <textarea name="alamat" class="form-control" rows="3" required><?= htmlspecialchars($f['alamat']) ?></textarea>
                        </div>

                        <div class="form-group">
                          <label>Email *</label>
                          <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($f['email']) ?>" required>
                        </div>

                        <div class="form-group">
                          <label>Logo Saat Ini</label><br>
                          <?php if ($f['logo']) { ?>
                            <img src="../uploads/footer/<?= $f['logo']; ?>" class="logo-preview mb-2" alt="Logo">
                          <?php } else { ?>
                            <span class="text-muted">Belum ada logo</span>
                          <?php } ?>
                        </div>

                        <div class="form-group">
                          <label>Upload Logo Baru</label>
                          <input type="file" name="logo" class="form-control-file" accept="image/*">
                        </div>

                        <div class="row">
                          <div class="col-md-6">
                            <div class="form-group">
                              <label>Link Kecamatan</label>
                              <input type="url" name="link_kecamatan" class="form-control" value="<?= htmlspecialchars($f['link_kecamatan']) ?>">
                            </div>
                          </div>
                          <div class="col-md-6">
                            <div class="form-group">
                              <label>Link Kabupaten</label>
                              <input type="url" name="link_kabupaten" class="form-control" value="<?= htmlspecialchars($f['link_kabupaten']) ?>">
                            </div>
                          </div>
                        </div>

                        <hr>
                        <h6>Sosial Media</h6>

                        <div class="form-group">
                          <label>Facebook</label>
                          <input type="url" name="facebook" class="form-control" value="<?= htmlspecialchars($f['facebook']) ?>">
                        </div>

                        <div class="form-group">
                          <label>Instagram</label>
                          <input type="url" name="instagram" class="form-control" value="<?= htmlspecialchars($f['instagram']) ?>">
                        </div>

                        <div class="form-group">
                          <label>Twitter</label>
                          <input type="url" name="twitter" class="form-control" value="<?= htmlspecialchars($f['twitter']) ?>">
                        </div>

                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                          <button type="submit" name="update" class="btn btn-primary">Update Footer</button>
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

  <!-- Modal Tambah -->
  <div class="modal fade" id="tambahFooterModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header" style="background-color: #00114AFF; color: white;">
          <h5 class="modal-title"><i class="fas fa-plus-circle mr-2"></i> Tambah Footer</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <form action="?page=footer" method="post" enctype="multipart/form-data">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label>Nama Desa *</label>
                  <input type="text" name="nama_desa" class="form-control" required>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label>Telepon *</label>
                  <input type="text" name="telepon" class="form-control" required>
                </div>
              </div>
            </div>

            <div class="form-group">
              <label>Alamat *</label>
              <textarea name="alamat" class="form-control" rows="3" required></textarea>
            </div>

            <div class="form-group">
              <label>Email *</label>
              <input type="email" name="email" class="form-control" required>
            </div>

            <div class="form-group">
              <label>Logo Desa</label>
              <input type="file" name="logo" class="form-control-file" accept="image/*" id="logoInput">
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label>Link Kecamatan</label>
                  <input type="url" name="link_kecamatan" class="form-control">
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label>Link Kabupaten</label>
                  <input type="url" name="link_kabupaten" class="form-control">
                </div>
              </div>
            </div>

            <hr>
            <h6>Sosial Media</h6>

            <div class="form-group">
              <label>Facebook</label>
              <input type="url" name="facebook" class="form-control">
            </div>

            <div class="form-group">
              <label>Instagram</label>
              <input type="url" name="instagram" class="form-control">
            </div>

            <div class="form-group">
              <label>Twitter</label>
              <input type="url" name="twitter" class="form-control">
            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
              <button type="submit" name="save" class="btn btn-success">Simpan Footer</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script>
    // ============ INISIALISASI DATATABLES: SHOW & SEARCH TIDAK IKUT GESER ============
    $(document).ready(function() {
      if ($('#basic-datatables').length && !$.fn.DataTable.isDataTable('#basic-datatables')) {
        $('#basic-datatables').DataTable({
          scrollX: true,
          autoWidth: false
        });
      }
    });

    // Hapus data individual
    function confirmDelete(id) {
      Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Footer akan dihapus!",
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
          form.action = '?page=footer';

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
      });
    }

    // Update button hapus terpilih
    function updateDeleteButton() {
      let count = $('.checkbox-item:checked').length;
      if (count > 0) {
        $('#deleteSelectedBtn').show();
        $('#selectedCount').text(count);
      } else {
        $('#deleteSelectedBtn').hide();
        $('#selectedCount').text('0');
        $('#checkAll').prop('checked', false);
      }
    }

    // Checkbox handler
    $(document).ready(function() {
      $('#checkAll').click(function() {
        $('.checkbox-item').prop('checked', this.checked);
        updateDeleteButton();
      });

      $(document).on('change', '.checkbox-item', function() {
        updateDeleteButton();
      });
    });

    // Hapus terpilih
    function deleteSelected() {
      const selected = [];
      $('.checkbox-item:checked').each(function() {
        selected.push($(this).val());
      });

      if (selected.length === 0) {
        Swal.fire('Perhatian!', 'Pilih data yang akan dihapus terlebih dahulu.', 'warning');
        return;
      }

      Swal.fire({
        title: 'Hapus ' + selected.length + ' data?',
        text: "Data yang dihapus tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          const form = document.createElement('form');
          form.method = 'POST';
          form.action = '?page=footer';

          const deleteInput = document.createElement('input');
          deleteInput.type = 'hidden';
          deleteInput.name = 'delete_selected';
          deleteInput.value = '1';
          form.appendChild(deleteInput);

          selected.forEach(function(id) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'selected_ids[]';
            input.value = id;
            form.appendChild(input);
          });

          document.body.appendChild(form);
          form.submit();
        }
      });
    }
  </script>
</body>
</html>