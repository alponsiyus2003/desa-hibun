<?php
include '../config/db.php';
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}

// ==================== HAPUS GAMBAR GALERI ====================
if (isset($_POST['delete_image'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $image_name = mysqli_real_escape_string($conn, $_POST['image_name']);
    
    $query = mysqli_query($conn, "SELECT galeri_kegiatan FROM profil_desa WHERE id='$id'");
    $row = mysqli_fetch_assoc($query);
    
    if ($row['galeri_kegiatan']) {
        $galeri = json_decode($row['galeri_kegiatan'], true);
        
        if (file_exists('../uploads/galeri/'.$image_name)) {
            unlink('../uploads/galeri/'.$image_name);
        }
        
        $galeri = array_values(array_filter($galeri, function($item) use ($image_name) {
            return $item !== $image_name;
        }));
        
        $new_galeri = json_encode($galeri);
        mysqli_query($conn, "UPDATE profil_desa SET galeri_kegiatan='$new_galeri' WHERE id='$id'");
    }
    
    echo "ok";
    exit;
}

// ==================== HAPUS TERPILIH ====================
if (isset($_POST['delete_selected'])) {
    $ids = $_POST['selected_ids'];
    
    foreach ($ids as $id) {
        $id = mysqli_real_escape_string($conn, $id);
        
        $query = mysqli_query($conn, "SELECT galeri_kegiatan FROM profil_desa WHERE id='$id'");
        $row = mysqli_fetch_assoc($query);
        
        if ($row['galeri_kegiatan']) {
            $galeri = json_decode($row['galeri_kegiatan'], true);
            foreach ($galeri as $file) {
                if (file_exists('../uploads/galeri/'.$file)) {
                    unlink('../uploads/galeri/'.$file);
                }
            }
        }
        
        mysqli_query($conn, "DELETE FROM profil_desa WHERE id='$id'");
    }
    
    echo "<script>
            Swal.fire('Berhasil!', 'Data terpilih berhasil dihapus.', 'success')
              .then(() => window.location='?page=profil_desa');
          </script>";
    exit;
}

// ==================== SIMPAN DATA ====================
if (isset($_POST['save'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $sejarah_desa = mysqli_real_escape_string($conn, $_POST['sejarah_desa']);
    $visi = mysqli_real_escape_string($conn, $_POST['visi']);
    $misi = mysqli_real_escape_string($conn, $_POST['misi']);
    $dibuat_oleh = $_SESSION['admin_id'] ?? 1;

    $galeri_array = [];
    if (isset($_FILES['galeri']) && !empty($_FILES['galeri']['name'][0])) {
        if (!file_exists('../uploads/galeri/')) {
            mkdir('../uploads/galeri/', 0777, true);
        }
        
        $total_files = count($_FILES['galeri']['name']);
        
        for ($i = 0; $i < $total_files; $i++) {
            if ($_FILES['galeri']['error'][$i] == 0) {
                $file_name = $_FILES['galeri']['name'][$i];
                $file_tmp = $_FILES['galeri']['tmp_name'][$i];
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                $allowed_ext = array('jpg', 'jpeg', 'png', 'gif', 'webp');

                if (in_array($file_ext, $allowed_ext)) {
                    $new_name = 'galeri_' . time() . '_' . uniqid() . '.' . $file_ext;
                    move_uploaded_file($file_tmp, '../uploads/galeri/' . $new_name);
                    $galeri_array[] = $new_name;
                }
            }
        }
    }
    
    $galeri_json = json_encode($galeri_array);

    $query = "INSERT INTO profil_desa (judul, sejarah_desa, visi, misi, galeri_kegiatan, dibuat_oleh, dibuat_pada) 
              VALUES ('$judul', '$sejarah_desa', '$visi', '$misi', '$galeri_json', '$dibuat_oleh', NOW())";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>
                Swal.fire('Berhasil!', 'Profil desa berhasil ditambahkan.', 'success')
                  .then(() => window.location='?page=profil_desa');
              </script>";
    } else {
        echo "<script>
                Swal.fire('Gagal!', 'Terjadi kesalahan saat menyimpan profil desa.', 'error');
              </script>";
    }
}

// ==================== UPDATE DATA ====================
if (isset($_POST['update'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $sejarah_desa = mysqli_real_escape_string($conn, $_POST['sejarah_desa']);
    $visi = mysqli_real_escape_string($conn, $_POST['visi']);
    $misi = mysqli_real_escape_string($conn, $_POST['misi']);

    $existing = mysqli_fetch_assoc(mysqli_query($conn, "SELECT galeri_kegiatan FROM profil_desa WHERE id='$id'"));
    $galeri_array = $existing['galeri_kegiatan'] ? json_decode($existing['galeri_kegiatan'], true) : [];

    if (isset($_FILES['galeri']) && !empty($_FILES['galeri']['name'][0])) {
        if (!file_exists('../uploads/galeri/')) {
            mkdir('../uploads/galeri/', 0777, true);
        }
        
        $total_files = count($_FILES['galeri']['name']);
        
        for ($i = 0; $i < $total_files; $i++) {
            if ($_FILES['galeri']['error'][$i] == 0) {
                $file_name = $_FILES['galeri']['name'][$i];
                $file_tmp = $_FILES['galeri']['tmp_name'][$i];
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                $allowed_ext = array('jpg', 'jpeg', 'png', 'gif', 'webp');

                if (in_array($file_ext, $allowed_ext)) {
                    $new_name = 'galeri_' . time() . '_' . uniqid() . '.' . $file_ext;
                    move_uploaded_file($file_tmp, '../uploads/galeri/' . $new_name);
                    $galeri_array[] = $new_name;
                }
            }
        }
    }
    
    $galeri_json = json_encode($galeri_array);

    $query = "UPDATE profil_desa SET 
                judul='$judul',
                sejarah_desa='$sejarah_desa',
                visi='$visi',
                misi='$misi',
                galeri_kegiatan='$galeri_json',
                diperbarui_pada=NOW()
              WHERE id='$id'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>
                Swal.fire('Berhasil!', 'Profil desa berhasil diperbarui.', 'success')
                  .then(() => window.location='?page=profil_desa');
              </script>";
    }
}

// ==================== HAPUS DATA ====================
if (isset($_POST['delete'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);

    $query = mysqli_query($conn, "SELECT galeri_kegiatan FROM profil_desa WHERE id='$id'");
    $row = mysqli_fetch_assoc($query);
    
    if ($row['galeri_kegiatan']) {
        $galeri = json_decode($row['galeri_kegiatan'], true);
        foreach ($galeri as $file) {
            if (file_exists('../uploads/galeri/'.$file)) {
                unlink('../uploads/galeri/'.$file);
            }
        }
    }

    mysqli_query($conn, "DELETE FROM profil_desa WHERE id='$id'");
    echo "<script>
            Swal.fire('Dihapus!', 'Profil desa berhasil dihapus.', 'success')
              .then(() => window.location='?page=profil_desa');
          </script>";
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
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  
  <style>
    .profil-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 10px;
    }
    .profil-header h4 {
      margin: 0;
      font-weight: 600;
    }
    .profil-actions {
      margin-left: auto;
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
      justify-content: flex-end;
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
    #deleteSelectedBtn {
      display: none;
      transition: all .2s ease;
    }
    .galeri-thumb {
      width: 100px;
      height: 100px;
      object-fit: cover;
      border-radius: 5px;
      margin: 5px;
      cursor: pointer;
      transition: transform 0.2s;
    }
    .galeri-thumb:hover {
      transform: scale(1.05);
    }
    .galeri-container {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
    }
    .galeri-item {
      position: relative;
      display: inline-block;
    }
    .galeri-item .btn-delete {
      position: absolute;
      top: 5px;
      right: 5px;
      padding: 2px 6px;
      font-size: 12px;
      z-index: 1;
    }
    .btn-show-more {
      cursor: pointer;
      color: #007bff;
      text-decoration: underline;
      font-size: 14px;
      margin-top: 5px;
      display: inline-block;
    }
    .btn-show-more:hover {
      color: #0056b3;
    }
    .dataTables_scrollBody { 
      -webkit-overflow-scrolling: touch; 
    }
    @media (min-width: 768px) {
      .dataTables_wrapper .dataTables_length,
      .dataTables_wrapper .dataTables_filter {
        position: relative;
        z-index: 10;
      }
    }
   @media (max-width: 767.98px) {
  .page-inner { 
    padding-top: 35px; 
  }

  /* Header seperti menu pengguna: judul kiri, tombol kanan sejajar */
  .profil-header{
    flex-wrap: nowrap;
    gap: 8px;
  }

  .profil-header h4{
    font-size: 15px;
    white-space: nowrap;
    margin: 0;
  }

  .profil-actions{
    width: auto;            /* penting: jangan full */
    flex-wrap: nowrap;      /* penting: jangan turun */
    margin-left: auto;
    gap: 6px;
  }

  /* tombol tidak full width, biar sejajar */
  .profil-actions a.btn,
  .profil-actions button.btn{
    width: auto !important;
    padding: 6px 10px;
    font-size: 12px;
    white-space: nowrap;
  }

  /* rapikan datatables input di mobile */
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
      <div class="card-header table-bordered">
        <div class="profil-header">
          <h4 class="mb-0"><i class="fas fa-home mr-2"></i> Profil Desa</h4>
          <div class="profil-actions">
            <button id="deleteSelectedBtn" class="btn btn-danger btn-sm">
              <i class="fas fa-trash"></i> Hapus Terpilih
              <span class="badge-count" id="selectedCount">0</span>
            </button>
            <a href="#" class="btn btn-info btn-sm" data-toggle="modal" data-target="#tambahProfilModal">
              <i class="fas fa-plus mr-1"></i> Tambah Profil Desa
            </a>
          </div>
        </div>
      </div>

      <div class="card-body table-bordered">
        <table id="basic-datatables" class="table table-bordered" style="width:100%">
          <thead>
            <tr class="text-center text-white" style="background-color: #00114AFF;">
              <th width="30"><input type="checkbox" id="checkAll"></th>
              <th>No</th>
              <th>Judul</th>
              <th>Sejarah Desa</th>
              <th>Visi</th>
              <th>Misi</th>
              <th>Galeri Kegiatan</th>
              <th>Dibuat Oleh</th>
              <th>Dibuat Pada</th>
              <th>Diperbarui Pada</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            $profil = mysqli_query($conn, "SELECT * FROM profil_desa ORDER BY dibuat_pada DESC");
            while ($p = mysqli_fetch_assoc($profil)) { 
              $admin_query = mysqli_query($conn, "SELECT nama FROM admin WHERE id='".$p['dibuat_oleh']."'");
              $admin = mysqli_fetch_assoc($admin_query);
              $admin_name = $admin['nama'] ?? 'Admin';
              $galeri = $p['galeri_kegiatan'] ? json_decode($p['galeri_kegiatan'], true) : [];
            ?>
              <tr>
                <td class="text-center">
                  <input type="checkbox" class="checkbox-item" value="<?= $p['id'] ?>">
                </td>
                <td class="text-center"><?= $no++; ?>.</td>
                <td><?= htmlspecialchars($p['judul']); ?></td>
                <td><?= substr($p['sejarah_desa'], 0, 100) . '...'; ?></td>
                <td><?= substr($p['visi'], 0, 100) . '...'; ?></td>
                <td><?= substr($p['misi'], 0, 100) . '...'; ?></td>
                <td>
                  <div class="galeri-container">
                    <?php 
                    $count = 0;
                    foreach ($galeri as $img) { 
                      if ($count < 3) {
                    ?>
                      <img src="../uploads/galeri/<?= $img; ?>" class="galeri-thumb" alt="Galeri" onclick="showImageModal('<?= $img; ?>')">
                    <?php 
                      $count++;
                      }
                    } 
                    if (count($galeri) > 3) {
                      echo '<a href="#" class="btn-show-more" onclick="showAllImages(' . $p['id'] . ', event)">Lihat ' . (count($galeri) - 3) . ' foto lagi</a>';
                    }
                    ?>
                  </div>
                </td>
                <td><?= $admin_name; ?></td>
                <td><?= date('d-m-Y H:i', strtotime($p['dibuat_pada'])); ?></td>
                <td><?= $p['diperbarui_pada'] ? date('d-m-Y H:i', strtotime($p['diperbarui_pada'])) : '-'; ?></td>
                <td class="text-center">
                  <div class="d-flex justify-content-center">
                    <a href="#" class="btn btn-warning btn-sm mr-2" data-toggle="modal" data-target="#editProfilModal<?= $p['id'] ?>">
                      <i class="fas fa-edit"></i>
                    </a>
                    <a class="btn btn-danger btn-sm" href="#" onclick="confirmDelete(<?= $p['id'] ?>)">
                      <i class="fas fa-trash"></i>
                    </a>
                  </div>
                </td>
              </tr>

              <div class="modal fade" id="editProfilModal<?= $p['id'] ?>" tabindex="-1" role="dialog">
                <div class="modal-dialog modal-xl">
                  <div class="modal-content">
                    <div class="modal-header" style="background-color: #00114AFF; color: white;">
                      <h5 class="modal-title"><i class="fas fa-edit mr-2"></i> Edit Profil Desa</h5>
                      <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                      <form action="?page=profil_desa" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                        <div class="form-group">
                          <label><i class="fas fa-heading mr-1"></i> Judul <span class="text-danger">*</span></label>
                          <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($p['judul']) ?>" required>
                        </div>
                        <div class="form-group">
                          <label><i class="fas fa-history mr-1"></i> Sejarah Desa <span class="text-danger">*</span></label>
                          <textarea name="sejarah_desa" class="form-control" rows="5" required><?= htmlspecialchars($p['sejarah_desa']) ?></textarea>
                        </div>
                        <div class="form-group">
                          <label><i class="fas fa-eye mr-1"></i> Visi <span class="text-danger">*</span></label>
                          <textarea name="visi" class="form-control" rows="3" required><?= htmlspecialchars($p['visi']) ?></textarea>
                        </div>
                        <div class="form-group">
                          <label><i class="fas fa-bullseye mr-1"></i> Misi <span class="text-danger">*</span></label>
                          <textarea name="misi" class="form-control" rows="5" required><?= htmlspecialchars($p['misi']) ?></textarea>
                          <small class="text-muted">Pisahkan setiap misi dengan baris baru</small>
                        </div>
                        <div class="form-group">
                          <label><i class="fas fa-images mr-1"></i> Galeri Kegiatan Saat Ini</label>
                          <div class="galeri-container border p-3 rounded">
                            <?php foreach ($galeri as $img) { ?>
                              <div class="galeri-item">
                                <img src="../uploads/galeri/<?= $img; ?>" class="galeri-thumb" alt="Galeri">
                                <button type="button" class="btn btn-danger btn-sm btn-delete" onclick="deleteImage(<?= $p['id'] ?>, '<?= $img ?>')">
                                  <i class="fas fa-times"></i>
                                </button>
                              </div>
                            <?php } ?>
                          </div>
                        </div>
                        <div class="form-group">
                          <label><i class="fas fa-upload mr-1"></i> Tambah Gambar Galeri Baru</label>
                          <input type="file" name="galeri[]" class="form-control-file" accept="image/*" multiple>
                          <small class="text-muted">Bisa pilih beberapa gambar sekaligus (Ctrl+Click)</small>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times mr-1"></i> Batal
                          </button>
                          <button type="submit" name="update" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Update Profil
                          </button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              </div>

              <div class="modal fade" id="allImagesModal<?= $p['id'] ?>" tabindex="-1" role="dialog">
                <div class="modal-dialog modal-lg">
                  <div class="modal-content">
                    <div class="modal-header" style="background-color: #00114AFF; color: white;">
                      <h5 class="modal-title"><i class="fas fa-images mr-2"></i> Semua Galeri Kegiatan</h5>
                      <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                      <div class="galeri-container">
                        <?php foreach ($galeri as $img) { ?>
                          <img src="../uploads/galeri/<?= $img; ?>" class="galeri-thumb" alt="Galeri" onclick="showImageModal('<?= $img; ?>')">
                        <?php } ?>
                      </div>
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

  <div class="modal fade" id="tambahProfilModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header" style="background-color: #00114AFF; color: white;">
          <h5 class="modal-title"><i class="fas fa-plus-circle mr-2"></i> Tambah Profil Desa</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <form action="?page=profil_desa" method="post" enctype="multipart/form-data">
            <div class="form-group">
              <label><i class="fas fa-heading mr-1"></i> Judul <span class="text-danger">*</span></label>
              <input type="text" name="judul" class="form-control" placeholder="Contoh: Profil Desa Pancaroba" required>
            </div>
            <div class="form-group">
              <label><i class="fas fa-history mr-1"></i> Sejarah Desa <span class="text-danger">*</span></label>
              <textarea name="sejarah_desa" class="form-control" rows="5" placeholder="Masukkan sejarah desa..." required></textarea>
            </div>
            <div class="form-group">
              <label><i class="fas fa-eye mr-1"></i> Visi <span class="text-danger">*</span></label>
              <textarea name="visi" class="form-control" rows="3" placeholder="Masukkan visi desa..." required></textarea>
            </div>
            <div class="form-group">
              <label><i class="fas fa-bullseye mr-1"></i> Misi <span class="text-danger">*</span></label>
              <textarea name="misi" class="form-control" rows="5" placeholder="• Misi 1&#10;• Misi 2&#10;• Misi 3" required></textarea>
              <small class="text-muted">Pisahkan setiap misi dengan baris baru</small>
            </div>
            <div class="form-group">
              <label><i class="fas fa-images mr-1"></i> Galeri Kegiatan Desa</label>
              <input type="file" name="galeri[]" class="form-control-file" accept="image/*" multiple id="galeriInput">
              <small class="text-muted">Bisa pilih beberapa gambar sekaligus (Ctrl+Click) | Format: JPG, PNG, GIF, WEBP</small>
            </div>
            <div class="form-group">
              <div id="previewContainer" style="display:none;">
                <label>Preview Galeri:</label>
                <div id="imagePreviewContainer" class="galeri-container border p-3 rounded"></div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">
                <i class="fas fa-times mr-1"></i> Batal
              </button>
              <button type="submit" name="save" class="btn btn-success">
                <i class="fas fa-save mr-1"></i> Simpan Profil
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="imageModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-body p-0">
          <button type="button" class="close position-absolute" style="right: 10px; top: 10px; z-index: 1; color: white; text-shadow: 0 0 5px black;" data-dismiss="modal">&times;</button>
          <img id="modalImage" src="" style="width: 100%; height: auto;">
        </div>
      </div>
    </div>
  </div>

  <script>
    $(document).ready(function() {
      if ($('#basic-datatables').length && !$.fn.DataTable.isDataTable('#basic-datatables')) {
        $('#basic-datatables').DataTable({
          scrollX: true,
          autoWidth: false,
          columnDefs: [
            { targets: [0, 10], orderable: false }
          ]
        });
      }
    });

    document.getElementById('galeriInput').addEventListener('change', function(e) {
      const files = e.target.files;
      const previewContainer = document.getElementById('imagePreviewContainer');
      previewContainer.innerHTML = '';
      
      if (files.length > 0) {
        document.getElementById('previewContainer').style.display = 'block';
        
        for (let i = 0; i < files.length; i++) {
          const file = files[i];
          const reader = new FileReader();
          
          reader.onload = function(e) {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.className = 'galeri-thumb';
            previewContainer.appendChild(img);
          }
          
          reader.readAsDataURL(file);
        }
      } else {
        document.getElementById('previewContainer').style.display = 'none';
      }
    });

    function deleteImage(id, imageName) {
      Swal.fire({
        title: 'Hapus Gambar?',
        text: "Gambar yang dihapus tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          $.post('?page=profil_desa', {delete_image: true, id: id, image_name: imageName}, function(resp) {
            Swal.fire({
              icon: 'success',
              title: 'Berhasil!',
              text: 'Gambar berhasil dihapus.'
            }).then(() => {
              location.reload();
            });
          });
        }
      });
    }

    function confirmDelete(id) {
      Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Profil desa dan semua galerinya akan dihapus!",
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
          form.action = '?page=profil_desa';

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

    function showImageModal(imageName) {
      document.getElementById('modalImage').src = '../uploads/galeri/' + imageName;
      $('#imageModal').modal('show');
    }

    function showAllImages(id, event) {
      event.preventDefault();
      $('#allImagesModal' + id).modal('show');
    }

    $(document).ready(function() {
      $('#checkAll').click(function() {
        $('.checkbox-item').prop('checked', this.checked);
        updateDeleteButton();
      });

      $(document).on('change', '.checkbox-item', function() {
        updateDeleteButton();
        let total = $('.checkbox-item').length;
        let checked = $('.checkbox-item:checked').length;
        $('#checkAll').prop('checked', total === checked);
      });

      function updateDeleteButton() {
        const checked = $('.checkbox-item:checked').length;
        if (checked > 0) {
          $('#deleteSelectedBtn').show();
          $('#selectedCount').text(checked);
        } else {
          $('#deleteSelectedBtn').hide();
          $('#selectedCount').text('0');
        }
      }
    });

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
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          const form = document.createElement('form');
          form.method = 'POST';
          form.action = '?page=profil_desa';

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

    $('#deleteSelectedBtn').on('click', function() {
      deleteSelected();
    });
  </script>
</body>
</html>