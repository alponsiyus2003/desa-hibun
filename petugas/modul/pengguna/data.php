<?php
include '../config/db.php';

// Simpan pengguna
if (isset($_POST['save'])) {
  $nama = $_POST['nama'];
  $jenis_kelamin = $_POST['jenis_kelamin'];
  $jabatan = $_POST['jabatan'];
  $username = $_POST['username'];
  $password = sha1($_POST['password']);
  $aktif = $_POST['aktif'];

  $query = "INSERT INTO tb_admin (nama_lengkap, jenis_kelamin, jabatan, username, password, aktif)
            VALUES ('$nama','$jenis_kelamin','$jabatan','$username','$password','$aktif')";
  mysqli_query($conn, $query);
}

// Hapus pengguna (single)
if (isset($_POST['delete'])) {
  $id = $_POST['id_admin'];
  mysqli_query($conn, "DELETE FROM tb_admin WHERE id_admin='$id'");
}

// Hapus massal
if (isset($_POST['delete_selected']) && !empty($_POST['ids'])) {
  $ids = $_POST['ids'];
  foreach ($ids as $id) {
    $id = mysqli_real_escape_string($conn, $id);
    mysqli_query($conn, "DELETE FROM tb_admin WHERE id_admin='$id'");
  }
  echo "ok";
  exit;
}
?>

<style>
#deleteSelectedAdmin{
  display:none;
  transition: all .2s ease;
}
.badge-count{
  background:#fff;
  color:#111;
  font-weight:bold;
  padding:3px 10px;
  border-radius:12px;
  margin-left:6px;
  font-size:13px;
}

/* header sejajar seperti struktur anggota */
.user-header{
  display:flex;
  align-items:center;
  justify-content:space-between;
  flex-wrap:wrap;
  gap:10px;
}
.user-header h4{
  margin:0;
  font-weight:600;
}
.user-actions{
  margin-left:auto;
  display:flex;
  gap:8px;
  flex-wrap:wrap;
  justify-content:flex-end;
}

/* ===== HANYA MOBILE: show entries di atas, search di bawah ===== */
@media (max-width: 767.98px){
  div.dataTables_wrapper div.dataTables_length,
  div.dataTables_wrapper div.dataTables_filter{
    float:none !important;
    text-align:left !important;
    width:100% !important;
  }
  div.dataTables_wrapper div.dataTables_filter{
    margin-top:8px;
  }
  div.dataTables_wrapper div.dataTables_filter input{
    width:100% !important;
    margin-left:0 !important;
  }
}
</style>

<div class="page-inner">
  <div class="card">
    <div class="card-header table-bordered">
      <div class="user-header">
        <h4 class="mb-0"><i class="fas fa-users mr-2"></i> Daftar Pengguna</h4>

        <div class="user-actions">
          <button class="btn btn-danger btn-sm" id="deleteSelectedAdmin">
            <i class="fa fa-trash"></i> Hapus Terpilih
            <span class="badge-count" id="badgeCountAdmin">0</span>
          </button>

          <a href="#" class="btn btn-info btn-sm" data-toggle="modal" data-target="#tambahPngModal">
            <i class="fas fa-user-secret mr-1"></i> Tambah Pengguna
          </a>
        </div>
      </div>
    </div>

    <div class="card-body table-bordered">
      <div class="table-responsive">
        <table id="basic-datatables" class="table table-bordered" style="width:100%">
          <thead>
            <tr class="text-center text-white" style="background-color: #00114AFF;">
              <th style="width:35px;"><input type="checkbox" id="select_all_admin"></th>
              <th>No</th>
              <th>Nama Lengkap</th>
              <th>Jenis Kelamin</th>
              <th>Jabatan</th>
              <th>Username</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            $sql = mysqli_query($conn, "SELECT * FROM tb_admin ORDER BY id_admin DESC");
            while ($g = mysqli_fetch_assoc($sql)) {
            ?>
              <tr>
                <td class="text-center">
                  <input type="checkbox" class="checkbox-admin" value="<?= (int)$g['id_admin']; ?>">
                </td>
                <td class="text-center"><?= $no++; ?></td>
                <td><?= htmlspecialchars($g['nama_lengkap']); ?></td>
                <td class="text-center"><?= htmlspecialchars($g['jenis_kelamin']); ?></td>
                <td><?= htmlspecialchars($g['jabatan']); ?></td>
                <td><?= htmlspecialchars($g['username']); ?></td>
                <td class="text-center">
                  <?php if ($g['aktif'] == 'Y') { ?>
                    <span class="badge badge-success">Aktif</span>
                  <?php } else { ?>
                    <span class="badge badge-danger">Nonaktif</span>
                  <?php } ?>
                </td>
                <td class="text-center">
                  <a class="btn btn-danger btn-sm" href="#" onclick="confirmDelete(<?= (int)$g['id_admin'] ?>)">
                    <i class="fas fa-trash"></i>
                  </a>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal Tambah Pengguna -->
<div class="modal fade" id="tambahPngModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form method="POST">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Pengguna</h5>
          <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
        </div>

        <div class="modal-body">
          <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-control" required>
              <option value="">- Pilih -</option>
              <option value="Laki-laki">Laki-Laki</option>
              <option value="Perempuan">Perempuan</option>
            </select>
          </div>

          <div class="form-group">
            <label>Jabatan</label>
            <input type="text" name="jabatan" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Password</label>
            <div class="input-group">
              <input type="password" name="password" id="password" class="form-control" required>
              <div class="input-group-append">
                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">👁️</button>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label>Status</label>
            <select name="aktif" class="form-control" required>
              <option value="Y">Aktif</option>
              <option value="N">Nonaktif</option>
            </select>
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" name="save" class="btn btn-primary">Simpan</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
function togglePassword() {
  var input = document.getElementById("password");
  input.type = input.type === "password" ? "text" : "password";
}

function confirmDelete(id) {
  Swal.fire({
    title: 'Apakah Anda yakin?',
    text: "Data yang dihapus tidak bisa dikembalikan!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Ya, hapus!'
  }).then((result) => {
    if (result.isConfirmed) {
      const form = document.createElement('form');
      form.method = 'POST';
      form.action = '?page=pengguna';

      const input = document.createElement('input');
      input.type = 'hidden';
      input.name = 'id_admin';
      input.value = id;

      const del = document.createElement('input');
      del.type = 'hidden';
      del.name = 'delete';
      del.value = '1';

      form.appendChild(input);
      form.appendChild(del);
      document.body.appendChild(form);
      form.submit();
    }
  })
}

function updateDeleteButtonAdmin() {
  let count = $('.checkbox-admin:checked').length;
  if (count > 0) {
    $('#deleteSelectedAdmin').show();
    $('#badgeCountAdmin').text(count);
  } else {
    $('#deleteSelectedAdmin').hide();
    $('#badgeCountAdmin').text('0');
    $('#select_all_admin').prop('checked', false);
  }
}

$(document).ready(function () {

  // select all
  $('#select_all_admin').on('click', function () {
    $('.checkbox-admin').prop('checked', this.checked);
    updateDeleteButtonAdmin();
  });

  // checkbox item
  $(document).on('change', '.checkbox-admin', function () {
    updateDeleteButtonAdmin();
  });

  // hapus massal
  $('#deleteSelectedAdmin').on('click', function () {
    let selected = [];
    $('.checkbox-admin:checked').each(function () {
      selected.push($(this).val());
    });

    if (selected.length === 0) return;

    Swal.fire({
      title: 'Anda yakin?',
      text: 'Anda akan menghapus ' + selected.length + ' pengguna yang terpilih!',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#6c757d',
      confirmButtonText: 'Ya, hapus!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        $.post('', { delete_selected: true, ids: selected }, function () {
          Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: selected.length + ' pengguna berhasil dihapus!',
            confirmButtonText: 'OK'
          }).then(() => location.reload());
        });
      }
    });
  });

});
</script>
