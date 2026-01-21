<?php
include '../config/db.php';
$folder = 'uploads/mutasipenduduk/';

if (isset($_POST['simpan'])) {
  $desa = $_POST['desa'];
  $tahun = $_POST['tahun'];
  $etnik = $_POST['etnik'];
  $laki = $_POST['laki_laki'];
  $perempuan = $_POST['perempuan'];
  $created_at = date('Y-m-d H:i:s');

  $lampiran = $_FILES['lampiran']['name'];
  $tmp = $_FILES['lampiran']['tmp_name'];
  $upload = $folder . $lampiran;
  move_uploaded_file($tmp, $upload);

  $query = mysqli_query($conn, "INSERT INTO penduduk_etnik (desa, tahun, etnik, laki_laki, perempuan, lampiran, created_at) VALUES ('$desa', '$tahun', '$etnik', '$laki', '$perempuan', '$lampiran', '$created_at')");

  echo "<script>
    Swal.fire({
      title: 'Sukses!',
      text: 'Data berhasil disimpan.',
      icon: 'success',
      confirmButtonText: 'OK'
    }).then(() => {
      // Reset form input jika berhasil disimpan
      document.querySelector('form').reset();
      window.location.href = 'dashboard.php?page=etnik';
    });
  </script>";
}

if (isset($_POST['delete_id'])) {
  $id = $_POST['delete_id'];
  $get = mysqli_query($conn, "SELECT lampiran FROM penduduk_etnik WHERE id='$id'");
  $data = mysqli_fetch_assoc($get);
  if ($data && file_exists($folder . $data['lampiran'])) {
    unlink($folder . $data['lampiran']);
  }
  mysqli_query($conn, "DELETE FROM penduduk_etnik WHERE id='$id'");
  echo "<script>
    Swal.fire({
      title: 'Dihapus!',
      text: 'Data berhasil dihapus.',
      icon: 'success',
      confirmButtonText: 'OK'
    }).then(() => {
        window.location.href = 'dashboard.php?page=etnik';
    });
  </script>";
}
?>




<!DOCTYPE html>
<html>
<head>
  <title>Data Etnik</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div class="container mt-4">
  <div class="d-flex justify-content-between mb-2">
    <h4>Data Etnik</h4>
    <button class="btn btn-primary" onclick="showFormModal()">+ Tambah Data</button>
  </div>

  <table class="table table-bordered table-sm">
    <thead class="thead-light">
      <tr>
        <th>ID</th>
        <th>Tahun</th>
        <th>Desa</th>
        <th>Etnik</th>
        <th>Laki-laki</th>
        <th>Perempuan</th>
        <th>Lampiran</th>
        <th>Created</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $sql = mysqli_query($conn, "SELECT * FROM penduduk_etnik ORDER BY id DESC");
      $totalLaki = 0;
      $totalPerempuan = 0;
      while ($row = mysqli_fetch_assoc($sql)) {
        $totalLaki += $row['laki_laki'];
        $totalPerempuan += $row['perempuan'];
      ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= $row['tahun'] ?></td>
          <td><?= $row['desa'] ?></td>
          <td><?= $row['etnik'] ?></td>
          <td><?= $row['laki_laki'] ?></td>
          <td><?= $row['perempuan'] ?></td>
          <td>
            <?php if ($row['lampiran']) { ?>
              <a href="<?= $folder . $row['lampiran'] ?>" target="_blank">Lihat</a>
            <?php } ?>
          </td>
          <td><?= $row['created_at'] ?></td>
          <td>
            <button class="btn btn-danger btn-sm" onclick="hapusEtnik(<?= $row['id'] ?>)">Hapus</button>
          </td>
        </tr>
      <?php } ?>
    </tbody>
    <tfoot>
      <tr>
        <th colspan="4">TOTAL</th>
        <th><?= $totalLaki ?></th>
        <th><?= $totalPerempuan ?></th>
        <th colspan="3"><strong><?= $totalLaki + $totalPerempuan ?> Orang</strong></th>
      </tr>
    </tfoot>
  </table>

  <form method="POST" id="formDeleteEtnik">
    <input type="hidden" name="delete_id" id="delete_id">
  </form>
</div>

<!-- Modal Form Tambah -->
<div class="modal" tabindex="-1" role="dialog" id="formModal">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form method="POST" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Data Etnik</h5>
          <button type="button" class="close" onclick="hideFormModal()">&times;</button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Nama Desa</label>
            <input type="text" name="desa" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Tahun</label>
            <input type="number" name="tahun" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Etnik</label>
            <input type="text" name="etnik" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Laki-laki</label>
            <input type="number" name="laki_laki" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Perempuan</label>
            <input type="number" name="perempuan" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Lampiran</label>
            <input type="file" name="lampiran" class="form-control-file" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
          <button type="button" class="btn btn-secondary" onclick="hideFormModal()">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
 function showFormModal() {
  document.querySelector('#formModal form').reset(); // Kosongkan input form
  document.getElementById('formModal').classList.add('show');
  document.getElementById('formModal').setAttribute('style', 'display: block; background: rgba(0,0,0,0.5);');
}


  function hideFormModal() {
    document.getElementById('formModal').classList.remove('show');
    document.getElementById('formModal').style.display = 'none';
  }

  function hapusEtnik(id) {
    Swal.fire({
      title: 'Yakin hapus data ini?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Ya, hapus!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        document.getElementById('delete_id').value = id;
        document.getElementById('formDeleteEtnik').submit();
      }
    });
  }
</script>
</body>
</html>
