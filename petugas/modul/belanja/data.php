<?php
include '../config/db.php';
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}

// ==================== HAPUS MASSAL ====================
if (isset($_POST['delete_selected']) && !empty($_POST['ids'])) {
    $ids = $_POST['ids'];
    foreach ($ids as $id) {
        $id = mysqli_real_escape_string($conn, $id);

        $cek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM belanja WHERE id='$id'"));
        if (!empty($cek['image']) && file_exists('../uploads/belanja/'.$cek['image'])) {
            unlink('../uploads/belanja/'.$cek['image']);
        }

        mysqli_query($conn, "DELETE FROM belanja WHERE id='$id'");
    }
    echo "ok";
    exit;
}

// ======== TAMBAH PRODUK ========
if (isset($_POST['save'])) {
  $nama = mysqli_real_escape_string($conn, $_POST['nama']);
  $slug = mysqli_real_escape_string($conn, $_POST['slug']);
  $harga = mysqli_real_escape_string($conn, $_POST['harga']);
  $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
  $lokasi_penjual = mysqli_real_escape_string($conn, $_POST['lokasi_penjual']);
  $ketersediaan_stok = mysqli_real_escape_string($conn, $_POST['ketersediaan_stok']);
  $nama_penjual = mysqli_real_escape_string($conn, $_POST['nama_penjual']);
  $kontak_wa = mysqli_real_escape_string($conn, $_POST['kontak_wa']);
  $dibuat_oleh = $_SESSION['admin_nama'] ?? 'Tidak diketahui';

  $image = '';
  if (isset($_FILES['image']) && $_FILES['image']['name']) {
    $file_name = $_FILES['image']['name'];
    $file_tmp = $_FILES['image']['tmp_name'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
    if (in_array($file_ext, $allowed_ext)) {
      $image = uniqid('img_', true) . '.' . $file_ext;
      move_uploaded_file($file_tmp, '../uploads/belanja/' . $image);
    }
  }

  $query = "INSERT INTO belanja
            (nama, slug, image, harga, deskripsi, lokasi_penjual, ketersediaan_stok, nama_penjual, kontak_wa, dibuat_oleh, created_at)
            VALUES
            ('$nama', '$slug', '$image', '$harga', '$deskripsi', '$lokasi_penjual', '$ketersediaan_stok', '$nama_penjual', '$kontak_wa', '$dibuat_oleh', NOW())";
  $result = mysqli_query($conn, $query);

  if ($result) {
    echo "<script>
      Swal.fire('Berhasil!','Produk belanja berhasil ditambahkan.','success')
      .then(()=>{window.location='?page=belanja'});
    </script>";
  } else {
    echo "<script>
      Swal.fire('Gagal!','Produk belanja gagal ditambahkan.','error');
    </script>";
  }
}

// ======== UPDATE PRODUK ========
if (isset($_POST['update'])) {
  $id = mysqli_real_escape_string($conn, $_POST['id']);
  $nama = mysqli_real_escape_string($conn, $_POST['nama']);
  $slug = mysqli_real_escape_string($conn, $_POST['slug']);
  $harga = mysqli_real_escape_string($conn, $_POST['harga']);
  $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
  $lokasi_penjual = mysqli_real_escape_string($conn, $_POST['lokasi_penjual']);
  $ketersediaan_stok = mysqli_real_escape_string($conn, $_POST['ketersediaan_stok']);
  $nama_penjual = mysqli_real_escape_string($conn, $_POST['nama_penjual']);
  $kontak_wa = mysqli_real_escape_string($conn, $_POST['kontak_wa']);

  $update_image = '';
  if (isset($_FILES['image']) && $_FILES['image']['name']) {
    $file_name = $_FILES['image']['name'];
    $file_tmp = $_FILES['image']['tmp_name'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

    if (in_array($file_ext, $allowed_ext)) {
      $update_image = uniqid('img_', true) . '.' . $file_ext;
      move_uploaded_file($file_tmp, '../uploads/belanja/' . $update_image);

      $get_old = mysqli_query($conn, "SELECT image FROM belanja WHERE id='$id'");
      $old = mysqli_fetch_assoc($get_old);
      if ($old && !empty($old['image']) && file_exists("../uploads/belanja/".$old['image'])) {
        unlink("../uploads/belanja/".$old['image']);
      }
    }
  }

  if ($update_image) {
    $query = "UPDATE belanja SET
                nama='$nama',
                slug='$slug',
                harga='$harga',
                deskripsi='$deskripsi',
                image='$update_image',
                lokasi_penjual='$lokasi_penjual',
                ketersediaan_stok='$ketersediaan_stok',
                nama_penjual='$nama_penjual',
                kontak_wa='$kontak_wa',
                update_pada=NOW()
              WHERE id='$id'";
  } else {
    $query = "UPDATE belanja SET
                nama='$nama',
                slug='$slug',
                harga='$harga',
                deskripsi='$deskripsi',
                lokasi_penjual='$lokasi_penjual',
                ketersediaan_stok='$ketersediaan_stok',
                nama_penjual='$nama_penjual',
                kontak_wa='$kontak_wa',
                update_pada=NOW()
              WHERE id='$id'";
  }

  $result = mysqli_query($conn, $query);

  if ($result) {
    echo "<script>
      Swal.fire('Berhasil!','Produk belanja berhasil diperbarui.','success')
      .then(()=>{window.location='?page=belanja'});
    </script>";
  } else {
    echo "<script>
      Swal.fire('Gagal!','Produk belanja gagal diperbarui.','error');
    </script>";
  }
}

// ======== HAPUS PRODUK ========
if (isset($_POST['delete'])) {
  $id = mysqli_real_escape_string($conn, $_POST['id']);

  $get = mysqli_query($conn, "SELECT image FROM belanja WHERE id='$id'");
  $row = mysqli_fetch_assoc($get);

  if (!empty($row['image']) && file_exists('../uploads/belanja/'.$row['image'])) {
    unlink('../uploads/belanja/'.$row['image']);
  }

  mysqli_query($conn, "DELETE FROM belanja WHERE id='$id'");

  echo "<script>
    Swal.fire('Berhasil!','Produk belanja berhasil dihapus.','success')
    .then(()=>{window.location='?page=belanja'});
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

  <style>
    /* DataTables scrollX: supaya scroll halus dan Show/Search tidak ikut geser */
    .dataTables_scrollBody {
      -webkit-overflow-scrolling: touch;
    }

    /* Header seperti Struktur Anggota */
    .belanja-header{
      display:flex;
      align-items:center;
      justify-content:space-between;
      flex-wrap:wrap;
      gap:10px;
    }
    .belanja-header h4{ margin:0; font-weight:600; }
    .belanja-actions{
      margin-left:auto;
      display:flex;
      gap:8px;
      flex-wrap:wrap;
      justify-content:flex-end;
    }

    /* Styling untuk tabel */
    .table td, .table th {
      font-size: 13px;
      vertical-align: middle;
    }

    /* tombol aksi dalam tabel - horizontal di desktop */
    @media (min-width: 576px) {
      .action-buttons{
        display:flex;
        gap:5px;
        justify-content:center;
        flex-wrap:nowrap;
      }
      .action-buttons .btn{ white-space:nowrap; }
    }

    /* Tambahkan jarak untuk mobile agar tidak mepet ke header */
    @media (max-width: 575.98px) {
      .page-inner {
        padding-top: 15px !important;
      }
      
      .card {
        margin-top: 15px !important;
      }

      .action-buttons {
        display: flex;
        flex-direction: column;
        gap: 5px;
        width: 100%;
      }
      .action-buttons .btn {
        width: 100%;
      }

      .belanja-header h4{ font-size:16px; }
    }

    /* blok info penjual di modal */
    .info-penjual-section{
      background-color:#f8f9fa;
      padding:15px;
      border-radius:8px;
      margin-top:20px;
      border-left:4px solid #00114AFF;
    }
    .info-penjual-section h6{
      color:#00114AFF;
      font-weight:bold;
      margin-bottom:15px;
    }
  </style>
</head>

<body>
  <div class="page-inner p-3">
    <!-- Tambahkan margin top agar tidak mepet ke header -->
    <div class="card" style="margin-top: 20px;">
      <!-- Header Card -->
      <div class="card-header table-bordered">
        <div class="belanja-header">
          <h4><i class="fas fa-shopping-cart mr-2"></i> Produk Belanja</h4>

          <div class="belanja-actions">
            <button class="btn btn-danger btn-sm" id="deleteSelected" style="display:none;">
              <i class="fas fa-trash mr-1"></i> Hapus Terpilih
              <span id="selectedCount" class="badge badge-light">0</span>
            </button>

            <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#tambahBelanjaModal">
              <i class="fas fa-plus mr-1"></i> Tambah Produk
            </button>
          </div>
        </div>
      </div>

      <!-- Body -->
      <div class="card-body table-bordered">
        <!-- HAPUS div table-responsive agar Show/Search tidak ikut geser -->
        <table id="basic-datatables" class="table table-bordered table-striped table-hover" style="width:100%">
          <thead>
            <tr class="text-center text-white" style="background-color:#00114AFF;">
              <th><input type="checkbox" id="select_all"></th>
              <th>No</th>
              <th>Nama Produk</th>
              <th>Gambar</th>
              <th>Harga</th>
              <th>Penjual</th>
              <th>Kontak WA</th>
              <th>Stok</th>
              <th>Dibuat Oleh</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            $produk = mysqli_query($conn, "SELECT * FROM belanja ORDER BY id ASC");
            foreach ($produk as $p) {
              $badge_color = 'success';
              if (($p['ketersediaan_stok'] ?? '') == 'Stok Terbatas') $badge_color = 'warning';
              if (($p['ketersediaan_stok'] ?? '') == 'Pre-Order') $badge_color = 'info';
              if (($p['ketersediaan_stok'] ?? '') == 'Habis') $badge_color = 'danger';
            ?>
              <tr>
                <td class="text-center">
                  <input type="checkbox" class="checkbox-item" value="<?= (int)$p['id']; ?>">
                </td>
                <td class="text-center"><?= $no++; ?>.</td>
                <td><?= htmlspecialchars($p['nama']); ?></td>

                <td class="text-center">
                  <?php if (!empty($p['image'])): ?>
                    <img src="../uploads/belanja/<?= htmlspecialchars($p['image']); ?>" class="img-thumbnail" style="max-width:100px">
                  <?php else: ?>
                    <span class="text-muted">No Image</span>
                  <?php endif; ?>
                </td>

                <td>Rp <?= number_format((float)$p['harga'], 0, ',', '.'); ?></td>
                <td><?= htmlspecialchars($p['nama_penjual'] ?? '-'); ?></td>
                <td><?= htmlspecialchars($p['kontak_wa'] ?? '-'); ?></td>

                <td class="text-center">
                  <span class="badge badge-<?= $badge_color; ?>">
                    <?= htmlspecialchars($p['ketersediaan_stok'] ?? 'Stok Tersedia'); ?>
                  </span>
                </td>

                <td><?= htmlspecialchars($p['dibuat_oleh'] ?? '-'); ?></td>

                <td class="text-center">
                  <div class="action-buttons">
                    <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editBelanjaModal<?= (int)$p['id']; ?>" title="Edit">
                      <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-danger btn-sm" onclick="confirmDelete(<?= (int)$p['id']; ?>)" title="Hapus">
                      <i class="fas fa-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>

              <!-- MODAL EDIT -->
              <div class="modal fade" id="editBelanjaModal<?= (int)$p['id']; ?>" tabindex="-1" role="dialog">
                <div class="modal-dialog modal-lg" role="document">
                  <div class="modal-content">
                    <form method="post" action="?page=belanja" enctype="multipart/form-data">
                      <div class="modal-header">
                        <h5 class="modal-title">Edit Produk - <?= htmlspecialchars($p['nama']); ?></h5>
                        <button class="close" data-dismiss="modal">&times;</button>
                      </div>

                      <div class="modal-body">
                        <input type="hidden" name="id" value="<?= (int)$p['id']; ?>">

                        <h6 class="text-primary"><i class="fas fa-box mr-2"></i>Informasi Produk</h6>
                        <hr>

                        <div class="form-group">
                          <label>Nama Produk</label>
                          <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($p['nama']); ?>" required>
                        </div>

                        <div class="form-group">
                          <label>Slug</label>
                          <input type="text" name="slug" class="form-control" value="<?= htmlspecialchars($p['slug']); ?>" required>
                        </div>

                        <div class="form-group">
                          <label>Harga</label>
                          <input type="number" name="harga" class="form-control" value="<?= htmlspecialchars($p['harga']); ?>" required>
                        </div>

                        <div class="form-group">
                          <label>Gambar Saat Ini</label><br>
                          <?php if (!empty($p['image'])): ?>
                            <img src="../uploads/belanja/<?= htmlspecialchars($p['image']); ?>" style="max-width:150px" class="img-thumbnail mb-2">
                          <?php else: ?>
                            <span class="text-muted">Tidak ada gambar</span>
                          <?php endif; ?>
                        </div>

                        <div class="form-group">
                          <label>Ganti Gambar (Opsional)</label>
                          <input type="file" name="image" class="form-control-file" accept="image/*">
                          <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti gambar</small>
                        </div>

                        <div class="form-group">
                          <label>Deskripsi</label>
                          <textarea name="deskripsi" class="form-control" rows="4"><?= htmlspecialchars($p['deskripsi'] ?? ''); ?></textarea>
                        </div>

                        <div class="info-penjual-section">
                          <h6><i class="fas fa-user-tie mr-2"></i>Informasi Penjual</h6>

                          <div class="form-group">
                            <label>Nama Penjual <span class="text-danger">*</span></label>
                            <input type="text" name="nama_penjual" class="form-control" value="<?= htmlspecialchars($p['nama_penjual'] ?? ''); ?>" required>
                          </div>

                          <div class="form-group">
                            <label>Lokasi Penjual <span class="text-danger">*</span></label>
                            <input type="text" name="lokasi_penjual" class="form-control" value="<?= htmlspecialchars($p['lokasi_penjual'] ?? 'Desa Pancaroba'); ?>" required>
                          </div>

                          <div class="form-group">
                            <label>Ketersediaan Stok <span class="text-danger">*</span></label>
                            <select name="ketersediaan_stok" class="form-control" required>
                              <option value="Stok Tersedia" <?= (($p['ketersediaan_stok'] ?? '')=='Stok Tersedia')?'selected':''; ?>>Stok Tersedia</option>
                              <option value="Stok Terbatas" <?= (($p['ketersediaan_stok'] ?? '')=='Stok Terbatas')?'selected':''; ?>>Stok Terbatas</option>
                              <option value="Pre-Order" <?= (($p['ketersediaan_stok'] ?? '')=='Pre-Order')?'selected':''; ?>>Pre-Order</option>
                              <option value="Habis" <?= (($p['ketersediaan_stok'] ?? '')=='Habis')?'selected':''; ?>>Habis</option>
                            </select>
                          </div>

                          <div class="form-group">
                            <label>Nomor WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" name="kontak_wa" class="form-control" value="<?= htmlspecialchars($p['kontak_wa'] ?? ''); ?>" required>
                            <small class="form-text text-muted">Format: 08xxxxxxxxxx</small>
                          </div>
                        </div>
                      </div>

                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        <button type="submit" name="update" class="btn btn-primary"><i class="far fa-save"></i> Update</button>
                      </div>

                    </form>
                  </div>
                </div>
              </div>
              <!-- END MODAL EDIT -->

            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- MODAL TAMBAH -->
    <div class="modal fade" id="tambahBelanjaModal" tabindex="-1" role="dialog">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <form method="post" action="?page=belanja" enctype="multipart/form-data">
            <div class="modal-header">
              <h5 class="modal-title">Tambah Produk</h5>
              <button class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
              <h6 class="text-primary"><i class="fas fa-box mr-2"></i>Informasi Produk</h6>
              <hr>

              <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="nama" class="form-control" required>
              </div>

              <div class="form-group">
                <label>Slug</label>
                <input type="text" name="slug" class="form-control" required>
              </div>

              <div class="form-group">
                <label>Harga</label>
                <input type="number" name="harga" class="form-control" required>
              </div>

              <div class="form-group">
                <label>Gambar Produk</label>
                <input type="file" name="image" class="form-control-file" accept="image/*">
              </div>

              <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
              </div>

              <div class="info-penjual-section">
                <h6><i class="fas fa-user-tie mr-2"></i>Informasi Penjual</h6>

                <div class="form-group">
                  <label>Nama Penjual <span class="text-danger">*</span></label>
                  <input type="text" name="nama_penjual" class="form-control" required>
                </div>

                <div class="form-group">
                  <label>Lokasi Penjual <span class="text-danger">*</span></label>
                  <input type="text" name="lokasi_penjual" class="form-control" value="Desa Pancaroba" required>
                </div>

                <div class="form-group">
                  <label>Ketersediaan Stok <span class="text-danger">*</span></label>
                  <select name="ketersediaan_stok" class="form-control" required>
                    <option value="Stok Tersedia" selected>Stok Tersedia</option>
                    <option value="Stok Terbatas">Stok Terbatas</option>
                    <option value="Pre-Order">Pre-Order</option>
                    <option value="Habis">Habis</option>
                  </select>
                </div>

                <div class="form-group">
                  <label>Nomor WhatsApp <span class="text-danger">*</span></label>
                  <input type="text" name="kontak_wa" class="form-control" required>
                  <small class="form-text text-muted">Format: 08xxxxxxxxxx</small>
                </div>
              </div>
            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
              <button type="submit" name="save" class="btn btn-success"><i class="far fa-save"></i> Simpan</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <!-- END MODAL TAMBAH -->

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

    // ================== CHECKBOX BULK ACTION ==================
    $('#select_all').on('click', function() {
      $('.checkbox-item').prop('checked', this.checked);
      updateSelectedCount();
    });

    $(document).on('change', '.checkbox-item', function() {
      updateSelectedCount();
      if (!this.checked) $('#select_all').prop('checked', false);
      if ($('.checkbox-item:checked').length === $('.checkbox-item').length) {
        $('#select_all').prop('checked', true);
      }
    });

    function updateSelectedCount() {
      let count = $('.checkbox-item:checked').length;
      $('#selectedCount').text(count);
      if (count > 0) $('#deleteSelected').show();
      else $('#deleteSelected').hide();
    }

    // ================== HAPUS MASSAL ==================
    $('#deleteSelected').click(function() {
      let selected = [];
      $('.checkbox-item:checked').each(function() {
        selected.push($(this).val());
      });

      if (selected.length === 0) {
        Swal.fire({ icon:'warning', title:'Oops', text:'Tidak ada produk yang dipilih!' });
        return;
      }

      Swal.fire({
        title: 'Anda yakin?',
        text: 'Anda yakin ingin menghapus ' + selected.length + ' produk ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          $.post('?page=belanja', {delete_selected: true, ids: selected}, function(resp) {
            if (resp === 'ok') {
              Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: selected.length + ' produk berhasil dihapus.'
              }).then(() => location.reload());
            }
          });
        }
      });
    });

    // ================== HAPUS PRODUK SINGLE ==================
    function confirmDelete(id) {
      Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Produk yang dihapus tidak dapat dikembalikan!",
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
          form.action = '?page=belanja';

          const inputId = document.createElement('input');
          inputId.type = 'hidden';
          inputId.name = 'id';
          inputId.value = id;

          const inputDel = document.createElement('input');
          inputDel.type = 'hidden';
          inputDel.name = 'delete';
          inputDel.value = '1';

          form.appendChild(inputId);
          form.appendChild(inputDel);
          document.body.appendChild(form);
          form.submit();
        }
      });
    }

    // Jalankan saat halaman dimuat
    $(document).ready(function(){
      updateSelectedCount();
    });
  </script>
</body>
</html>