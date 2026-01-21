<?php
include '../config/db.php';

// ==================== HAPUS MASSAL ====================
if (isset($_POST['delete_selected']) && !empty($_POST['ids'])) {
    $ids = $_POST['ids'];
    foreach ($ids as $id) {
        $id = mysqli_real_escape_string($conn, $id);

        // Hapus file gambar
        $cek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT banner_name FROM site_banners WHERE id='$id'"));
        if ($cek['banner_name'] && file_exists('../uploads/banners/'.$cek['banner_name'])) {
            unlink('../uploads/banners/'.$cek['banner_name']);
        }

        mysqli_query($conn, "DELETE FROM site_banners WHERE id='$id'");
    }
    echo "ok";
    exit;
}

// ==================== SIMPAN DATA ====================
if (isset($_POST['save'])) {
    $banner_title = mysqli_real_escape_string($conn, $_POST['banner_title']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $created_by = $_SESSION['admin_id'] ?? 1;

    // Handle image upload
    $banner_name = '';
    $banner_path = '';
    
    if (isset($_FILES['banner']) && $_FILES['banner']['name'] != '') {
        $file_name = $_FILES['banner']['name'];
        $file_tmp = $_FILES['banner']['tmp_name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = array('jpg', 'jpeg', 'png', 'gif', 'webp');

        if (in_array($file_ext, $allowed_ext)) {
            $banner_name = 'banner_' . time() . '_' . uniqid() . '.' . $file_ext;
            $banner_path = 'uploads/banners/' . $banner_name;
            
            // Buat folder jika belum ada
            if (!file_exists('../uploads/banners/')) {
                mkdir('../uploads/banners/', 0777, true);
            }
            
            move_uploaded_file($file_tmp, '../uploads/banners/' . $banner_name);
        } else {
            echo "<script>
                    Swal.fire('Gagal!', 'Format file harus JPG, JPEG, PNG, GIF, atau WEBP', 'error');
                  </script>";
            exit;
        }
    }

    $query = "INSERT INTO site_banners (banner_name, banner_path, banner_title, is_active, created_by, created_at) 
              VALUES ('$banner_name', '$banner_path', '$banner_title', '$is_active', '$created_by', NOW())";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>
                Swal.fire('Berhasil!', 'Banner berhasil ditambahkan.', 'success')
                  .then(() => window.location='?page=banner');
              </script>";
    } else {
        echo "<script>
                Swal.fire('Gagal!', 'Terjadi kesalahan saat menyimpan banner.', 'error');
              </script>";
    }
}

// ==================== UPDATE DATA ====================
if (isset($_POST['update'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $banner_title = mysqli_real_escape_string($conn, $_POST['banner_title']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $updated_by = $_SESSION['admin_id'] ?? 1;

    // Jika upload banner baru
    $image_sql = '';
    if (isset($_FILES['banner']) && $_FILES['banner']['name'] != '') {
        $file_name = $_FILES['banner']['name'];
        $file_tmp = $_FILES['banner']['tmp_name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = array('jpg', 'jpeg', 'png', 'gif', 'webp');

        if (in_array($file_ext, $allowed_ext)) {
            // Hapus banner lama
            $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT banner_name FROM site_banners WHERE id='$id'"));
            if ($old['banner_name'] && file_exists('../uploads/banners/'.$old['banner_name'])) {
                unlink('../uploads/banners/'.$old['banner_name']);
            }

            $banner_name = 'banner_' . time() . '_' . uniqid() . '.' . $file_ext;
            $banner_path = 'uploads/banners/' . $banner_name;
            move_uploaded_file($file_tmp, '../uploads/banners/' . $banner_name);
            
            $image_sql = ", banner_name='$banner_name', banner_path='$banner_path'";
        }
    }

    $query = "UPDATE site_banners SET 
                banner_title='$banner_title',
                is_active='$is_active',
                updated_by='$updated_by',
                updated_at=NOW()
                $image_sql
              WHERE id='$id'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>
                Swal.fire('Berhasil!', 'Banner berhasil diperbarui.', 'success')
                  .then(() => window.location='?page=banner');
              </script>";
    }
}

// ==================== HAPUS DATA ====================
if (isset($_POST['delete'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);

    // Hapus gambar
    $q = mysqli_query($conn, "SELECT banner_name FROM site_banners WHERE id='$id'");
    $row = mysqli_fetch_assoc($q);
    if ($row['banner_name']) {
        $path = '../uploads/banners/' . $row['banner_name'];
        if (file_exists($path)) unlink($path);
    }

    mysqli_query($conn, "DELETE FROM site_banners WHERE id='$id'");
    echo "<script>
            Swal.fire('Dihapus!', 'Banner berhasil dihapus.', 'success')
              .then(() => window.location='?page=banner');
          </script>";
}

// ==================== TOGGLE STATUS AKTIF ====================
if (isset($_POST['toggle_status'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $updated_by = $_SESSION['admin_id'] ?? 1;
    
    // Ambil status saat ini
    $current = mysqli_fetch_assoc(mysqli_query($conn, "SELECT is_active FROM site_banners WHERE id='$id'"));
    $new_status = $current['is_active'] == 1 ? 0 : 1;
    
    mysqli_query($conn, "UPDATE site_banners SET is_active='$new_status', updated_by='$updated_by', updated_at=NOW() WHERE id='$id'");
    
    echo "ok";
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
  
  <style>
    .banner-preview {
      max-width: 100%;
      max-height: 200px;
      object-fit: cover;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .status-badge {
      font-size: 0.85rem;
      padding: 5px 12px;
      border-radius: 20px;
    }

    /* Header sejajar seperti struktur anggota */
    .banner-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 10px;
    }
    .banner-header h4 {
      margin: 0;
      font-weight: 600;
    }
    .banner-actions {
      margin-left: auto;
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
      justify-content: flex-end;
    }

    #deleteSelected {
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

    /* ===== KHUSUS MOBILE: tampilan seperti Daftar Pengguna ===== */
    @media (max-width: 767.98px) {
      .banner-header h4 {
        font-size: 14px;
      }
      
      .banner-actions .btn {
        font-size: 12px;
        padding: 4px 8px;
      }
      
      .banner-actions .btn i {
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
      <!-- Header Card dengan struktur seperti Daftar Pengguna -->
      <div class="card-header table-bordered">
        <div class="banner-header">
          <h4><i class="fas fa-image mr-2"></i> Banner Website</h4>

          <div class="banner-actions">
            <button class="btn btn-danger btn-sm" id="deleteSelected">
              <i class="fa fa-trash"></i> Hapus Terpilih
              <span class="badge-count" id="selectedCount">0</span>
            </button>

            <a href="#" class="btn btn-info btn-sm" data-toggle="modal" data-target="#tambahBannerModal">
              <i class="fas fa-plus mr-1"></i> Tambah Banner
            </a>
          </div>
        </div>
      </div>

      <div class="card-body table-bordered">
        <div class="table-responsive">
          <table id="basic-datatables" class="table table-bordered" style="width:100%">
            <thead>
              <tr class="text-center text-white" style="background-color: #00114AFF;">
                <th style="width:35px;"><input type="checkbox" id="select_all"></th>
                <th>No</th>
                <th>Preview Banner</th>
                <th>Judul/Deskripsi</th>
                <th>Nama File</th>
                <th>Status</th>
                <th>Dibuat Oleh</th>
                <th>Dibuat Pada</th>
                <th>Update Pada</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              $banners = mysqli_query($conn, "SELECT * FROM site_banners ORDER BY created_at ASC");
              while ($b = mysqli_fetch_assoc($banners)) { 
                // Ambil nama admin yang membuat
                $admin_query = mysqli_query($conn, "SELECT nama FROM admin WHERE id='".$b['created_by']."'");
                $admin = mysqli_fetch_assoc($admin_query);
                $admin_name = $admin['nama'] ?? 'Admin';
              ?>
                <tr>
                  <td class="text-center"><input type="checkbox" class="checkbox-item" value="<?= $b['id']; ?>"></td>
                  <td class="text-center"><?= $no++; ?>.</td>
                  <td class="text-center">
                    <?php if ($b['banner_name']) : ?>
                      <img src="../uploads/banners/<?= $b['banner_name']; ?>" class="banner-preview" alt="Banner">
                    <?php else : ?>
                      <span class="text-muted">No Image</span>
                    <?php endif; ?>
                  </td>
                  <td><?= $b['banner_title'] ?: '<span class="text-muted">Tidak ada deskripsi</span>'; ?></td>
                  <td><code><?= $b['banner_name']; ?></code></td>
                  <td class="text-center">
                    <?php if ($b['is_active'] == 1) : ?>
                      <span class="badge badge-success status-badge">Aktif</span>
                    <?php else : ?>
                      <span class="badge badge-secondary status-badge">Tidak Aktif</span>
                    <?php endif; ?>
                  </td>
                  <td><?= $admin_name; ?></td>
                  <td><?= date('d-m-Y H:i', strtotime($b['created_at'])); ?></td>
                  <td><?= $b['updated_at'] ? date('d-m-Y H:i', strtotime($b['updated_at'])) : '-'; ?></td>
                  <td class="text-center">
                    <button class="btn btn-sm btn-<?= $b['is_active'] == 1 ? 'warning' : 'success'; ?>" 
                            onclick="toggleStatus(<?= $b['id']; ?>, <?= $b['is_active']; ?>)">
                      <i class="fas fa-<?= $b['is_active'] == 1 ? 'eye-slash' : 'eye'; ?>"></i>
                    </button>
                    <a href="#" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#editBannerModal<?= $b['id'] ?>">
                      <i class="fas fa-edit"></i>
                    </a>
                    <a class="btn btn-danger btn-sm" href="#" onclick="confirmDelete(<?= $b['id'] ?>)">
                      <i class="fas fa-trash"></i>
                    </a>
                  </td>
                </tr>

                <!-- Modal Edit -->
                <div class="modal fade" id="editBannerModal<?= $b['id'] ?>" tabindex="-1" role="dialog">
                  <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                      <div class="modal-header" style="background-color: #00114AFF; color: white;">
                        <h5 class="modal-title"><i class="fas fa-edit mr-2"></i> Edit Banner</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                      </div>
                      <div class="modal-body">
                        <form action="?page=banner" method="post" enctype="multipart/form-data">
                          <input type="hidden" name="id" value="<?= $b['id'] ?>">
                          
                          <div class="form-group">
                            <label><i class="fas fa-heading mr-1"></i> Judul/Deskripsi Banner</label>
                            <input type="text" name="banner_title" class="form-control" value="<?= $b['banner_title'] ?>" placeholder="Contoh: Banner Utama Website Desa">
                            <small class="text-muted">Opsional - untuk catatan internal saja</small>
                          </div>

                          <div class="form-group">
                            <label><i class="fas fa-image mr-1"></i> Banner Saat Ini</label>
                            <div class="text-center bg-light p-3 rounded">
                              <img src="../uploads/banners/<?= $b['banner_name'] ?>" class="img-fluid" style="max-height: 200px;">
                            </div>
                          </div>

                          <div class="form-group">
                            <label><i class="fas fa-upload mr-1"></i> Ganti Banner Baru</label>
                            <input type="file" name="banner" class="form-control-file" accept="image/*">
                            <small class="text-muted">Format: JPG, PNG, GIF, WEBP | Ukuran maks: 2MB | Rekomendasi: 1920x600px</small>
                          </div>

                          <div class="form-group">
                            <div class="custom-control custom-checkbox">
                              <input type="checkbox" class="custom-control-input" id="is_active_edit<?= $b['id'] ?>" name="is_active" <?= $b['is_active'] == 1 ? 'checked' : '' ?>>
                              <label class="custom-control-label" for="is_active_edit<?= $b['id'] ?>">
                                <i class="fas fa-check-circle mr-1"></i> Banner Aktif (tampil di website)
                              </label>
                            </div>
                          </div>

                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                              <i class="fas fa-times mr-1"></i> Batal
                            </button>
                            <button type="submit" name="update" class="btn btn-primary">
                              <i class="fas fa-save mr-1"></i> Update Banner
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
    </div>
  </div>

  <!-- Modal Tambah -->
  <div class="modal fade" id="tambahBannerModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header" style="background-color: #00114AFF; color: white;">
          <h5 class="modal-title"><i class="fas fa-plus-circle mr-2"></i> Tambah Banner Baru</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <form action="?page=banner" method="post" enctype="multipart/form-data" id="formTambahBanner">
            <div class="form-group">
              <label><i class="fas fa-heading mr-1"></i> Judul/Deskripsi Banner</label>
              <input type="text" name="banner_title" class="form-control" placeholder="Contoh: Banner Utama Website Desa">
              <small class="text-muted">Opsional - untuk catatan internal saja</small>
            </div>

            <div class="form-group">
              <label><i class="fas fa-image mr-1"></i> Upload Banner <span class="text-danger">*</span></label>
              <input type="file" name="banner" class="form-control-file" accept="image/*" required id="bannerInput">
              <small class="text-muted">Format: JPG, PNG, GIF, WEBP | Ukuran maks: 2MB | Rekomendasi: 1920x600px</small>
            </div>

            <div class="form-group">
              <div id="previewContainer" style="display:none;">
                <label>Preview:</label>
                <div class="text-center bg-light p-3 rounded">
                  <img id="imagePreview" src="" class="img-fluid" style="max-height: 200px;">
                </div>
              </div>
            </div>

            <div class="form-group">
              <div class="custom-control custom-checkbox">
                <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" checked>
                <label class="custom-control-label" for="is_active">
                  <i class="fas fa-check-circle mr-1"></i> Banner Aktif (tampil di website)
                </label>
              </div>
            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">
                <i class="fas fa-times mr-1"></i> Batal
              </button>
              <button type="submit" name="save" class="btn btn-success">
                <i class="fas fa-save mr-1"></i> Simpan Banner
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Preview gambar sebelum upload
    document.getElementById('bannerInput').addEventListener('change', function(e) {
      const file = e.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          document.getElementById('imagePreview').src = e.target.result;
          document.getElementById('previewContainer').style.display = 'block';
        }
        reader.readAsDataURL(file);
      }
    });

    // Toggle status aktif/tidak aktif
    function toggleStatus(id, currentStatus) {
      const statusText = currentStatus == 1 ? 'menonaktifkan' : 'mengaktifkan';
      
      Swal.fire({
        title: 'Konfirmasi',
        text: `Apakah Anda yakin ingin ${statusText} banner ini?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, lanjutkan!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          $.post('?page=banner', {toggle_status: true, id: id}, function(resp) {
            Swal.fire({
              icon: 'success',
              title: 'Berhasil!',
              text: 'Status banner berhasil diubah.'
            }).then(() => {
              location.reload();
            });
          });
        }
      });
    }

    // Konfirmasi hapus
    function confirmDelete(id) {
      Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Banner yang dihapus tidak dapat dikembalikan!",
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
          form.action = '?page=banner';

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

    // Update count saat checkbox diklik
    function updateSelectedCount() {
      let count = $('.checkbox-item:checked').length;
      $('#selectedCount').text(count);
      
      if (count > 0) {
        $('#deleteSelected').show();
      } else {
        $('#deleteSelected').hide();
        $('#select_all').prop('checked', false);
      }
    }

    $(document).ready(function() {
      // Pilih semua checkbox
      $('#select_all').click(function() {
        $('.checkbox-item').prop('checked', this.checked);
        updateSelectedCount();
      });

      // Update count saat checkbox item diklik
      $(document).on('change', '.checkbox-item', function() {
        updateSelectedCount();
      });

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
          text: 'Anda yakin ingin menghapus ' + selected.length + ' banner ini?',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          cancelButtonColor: '#6c757d',
          confirmButtonText: 'Ya, hapus!',
          cancelButtonText: 'Batal'
        }).then((result) => {
          if (result.isConfirmed) {
            $.post('?page=banner', {delete_selected: true, ids: selected}, function(resp) {
              Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: selected.length + ' banner berhasil dihapus.'
              }).then(() => {
                location.reload();
              });
            });
          }
        });
      });
    });
  </script>
</body>
</html>