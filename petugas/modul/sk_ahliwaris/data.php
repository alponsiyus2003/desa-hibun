<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config/db.php';

// ===== PROSES TAMBAH =====
if (isset($_POST['save'])) {
  $nomor          = mysqli_real_escape_string($conn, $_POST['nomor']);
  $nama_kades     = mysqli_real_escape_string($conn, $_POST['nama_kades']);
  $nama_pemilik   = mysqli_real_escape_string($conn, $_POST['nama_pemilik']);
  $tgl_die        = mysqli_real_escape_string($conn, $_POST['tgl_die']);
  $desa           = mysqli_real_escape_string($conn, $_POST['desa']);
  $kecamatan      = mysqli_real_escape_string($conn, $_POST['kecamatan']);
  $kabupaten      = mysqli_real_escape_string($conn, $_POST['kabupaten']);
  $keperluan_waris= mysqli_real_escape_string($conn, $_POST['keperluan_waris']);
  $tanggal_surat  = mysqli_real_escape_string($conn, $_POST['tanggal_surat']);

  $sql = "INSERT INTO sk_ahliwaris
    (nomor,nama_kades,nama_pemilik,tgl_die,desa,kecamatan,kabupaten,keperluan_waris,tanggal_surat)
    VALUES
    ('$nomor','$nama_kades','$nama_pemilik','$tgl_die','$desa','$kecamatan','$kabupaten','$keperluan_waris','$tanggal_surat')";
  if (!mysqli_query($conn, $sql)) {
    die('Gagal menyimpan data utama: '.mysqli_error($conn));
  }
  $id_surat = mysqli_insert_id($conn);

  // detail
  if (!empty($_POST['nama_waris'])) {
    for ($i=0; $i<count($_POST['nama_waris']); $i++) {
      $nama_waris      = mysqli_real_escape_string($conn, $_POST['nama_waris'][$i]);
      $t_lahir_waris   = mysqli_real_escape_string($conn, $_POST['t_lahir_waris'][$i]);
      $nik_waris       = mysqli_real_escape_string($conn, $_POST['nik_waris'][$i]);
      $pekerjaan_waris = mysqli_real_escape_string($conn, $_POST['pekerjaan_waris'][$i]);
      $alamat_waris    = mysqli_real_escape_string($conn, $_POST['alamat_waris'][$i]);
      if ($nama_waris != '') {
        mysqli_query($conn, "INSERT INTO sk_ahliwaris_detail
          (id_surat,nama_waris,t_lahir_waris,nik_waris,pekerjaan_waris,alamat_waris)
          VALUES
          ('$id_surat','$nama_waris','$t_lahir_waris','$nik_waris','$pekerjaan_waris','$alamat_waris')");
      }
    }
  }

  echo "<script>
    Swal.fire('Berhasil!','Data SK Ahli Waris ditambahkan.','success')
      .then(()=>window.location='?page=sk-ahliwaris');
  </script>";
}

// ===== PROSES HAPUS =====
if (isset($_POST['delete'])) {
  $id = $_POST['id_surat'];
  mysqli_query($conn, "DELETE FROM sk_ahliwaris WHERE id='$id'");
  echo "<script>
    Swal.fire('Terhapus!','Data SK Ahli Waris dihapus.','success')
      .then(()=>window.location='?page=sk-ahliwaris');
  </script>";
}
?>

<style>
/* Mobile (<=575px) */
@media (max-width: 575.98px) {
  .dataTables_wrapper .dataTables_length,
  .dataTables_wrapper .dataTables_filter {
    float: none;
    width: 100%;
    text-align: left;
    margin-bottom: 10px;
  }

  .dataTables_wrapper .dataTables_length label,
  .dataTables_wrapper .dataTables_filter label {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 4px;
    width: 100%;
  }

  .dataTables_wrapper .dataTables_length select,
  .dataTables_wrapper .dataTables_filter input {
    width: 100% !important;
    max-width: 100% !important;
  }

  .dataTables_wrapper .dataTables_filter label {
    align-items: flex-start;
  }

  .dataTables_wrapper .dataTables_filter input {
    width: 100% !important;
    margin-top: 4px;
  }
}

.page-header {
  margin:5px 0 20px 0; /* atas 5px, kanan 0, bawah 20px, kiri 0 */
  padding: 10px 16px;
  
  border-radius: 6px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
}

/* Mobile */
@media (max-width: 575.98px) {
  .page-header {
    margin-top: 50px;   /* lebih turun di HP */
    flex-direction: column;
    align-items: flex-start;
  }
  .page-header .page-title {
    font-size: 16px;
    margin-bottom: 30px;
  }
}
</style>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>SK Ahli Waris</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10/dist/sweetalert2.min.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css">
</head>
<body>
<div class="page-inner p-3">
  <div class="page-header">
    <h4 class="page-title"><i class="fas fa-user-friends mr-2"></i> SK Ahli Waris</h4>
  </div>

  <div class="text-right mb-3">
    <a href="#" class="btn btn-info btn-sm" data-toggle="modal" data-target="#tambahModal">
      <i class="fas fa-plus"></i> Tambah Data
    </a>
  </div>

  <div class="card">
    <div class="card-body table-responsive">
      <table class="table table-bordered">
        <thead>
          <tr class="text-center">
            <th>No</th>
            <th>Nomor Surat</th>
            <th>Nama Pemilik</th>
            <th>Tgl Meninggal</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no=1;
          $q = mysqli_query($conn, "SELECT * FROM sk_ahliwaris ORDER BY id DESC");
          while ($row = mysqli_fetch_assoc($q)): ?>
          <tr>
            <td class="text-center"><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nomor']) ?></td>
            <td><?= htmlspecialchars($row['nama_pemilik']) ?></td>
            <td><?= htmlspecialchars($row['tgl_die']) ?></td>
            <td class="text-center">
              <a href="dashboard.php?page=sk-ahliwaris&act=export&id=<?= $row['id'] ?>" class="btn btn-success btn-sm">
                <i class="fas fa-download"></i>
              </a>
              <a href="#" onclick="hapus(<?= $row['id'] ?>)" class="btn btn-danger btn-sm">
                <i class="fas fa-trash"></i>
              </a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahModal">
  <div class="modal-dialog modal-xl">
    <form method="post" action="?page=sk-ahliwaris" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah SK Ahli Waris</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <h5>Data Utama</h5>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Nomor Surat</label>
            <input name="nomor" class="form-control" required>
          </div>
          <div class="form-group col-md-6">
            <label>Nama Kades</label>
            <input name="nama_kades" class="form-control">
          </div>
          <div class="form-group col-md-6">
            <label>Nama Pemilik</label>
            <input name="nama_pemilik" class="form-control">
          </div>
          <div class="form-group col-md-6">
            <label>Tanggal Meninggal</label>
            <input type="date" name="tgl_die" class="form-control">
          </div>
          <div class="form-group col-md-4">
            <label>Desa</label>
            <input name="desa" class="form-control">
          </div>
          <div class="form-group col-md-4">
            <label>Kecamatan</label>
            <input name="kecamatan" class="form-control">
          </div>
          <div class="form-group col-md-4">
            <label>Kabupaten</label>
            <input name="kabupaten" class="form-control">
          </div>
          <div class="form-group col-md-8">
            <label>Keperluan</label>
            <input name="keperluan_waris" class="form-control">
          </div>
          <div class="form-group col-md-4">
            <label>Tanggal Surat</label>
            <input type="date" name="tanggal_surat" class="form-control">
          </div>
        </div>

        <hr>
        <h5>Daftar Ahli Waris</h5>
        <div id="list-waris">
          <div class="waris-item border p-2 mb-2">
            <div class="form-row">
              <div class="form-group col-md-3">
                <label>Nama</label>
                <input name="nama_waris[]" class="form-control">
              </div>
              <div class="form-group col-md-3">
                <label>Tempat/Tgl Lahir</label>
                <input name="t_lahir_waris[]" class="form-control">
              </div>
              <div class="form-group col-md-2">
                <label>NIK</label>
                <input name="nik_waris[]" class="form-control">
              </div>
              <div class="form-group col-md-2">
                <label>Pekerjaan</label>
                <input name="pekerjaan_waris[]" class="form-control">
              </div>
              <div class="form-group col-md-2">
                <label>Alamat</label>
                <input name="alamat_waris[]" class="form-control">
              </div>
            </div>
          </div>
        </div>
        <button type="button" id="tambahWaris" class="btn btn-sm btn-secondary mt-2">
          <i class="fas fa-plus"></i> Tambah Ahli Waris
        </button>
      </div>
      <div class="modal-footer">
        <button name="save" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10/dist/sweetalert2.all.min.js"></script>
<script>
function hapus(id){
  Swal.fire({
    title:'Hapus?',
    text:'Data akan dihapus permanen!',
    icon:'warning',
    showCancelButton:true,
    confirmButtonText:'Ya, hapus!'
  }).then((res)=>{
    if(res.isConfirmed){
      const f=document.createElement('form');
      f.method='post';
      f.action='?page=sk-ahliwaris';
      f.innerHTML=`<input type="hidden" name="id_surat" value="${id}"><input type="hidden" name="delete" value="1">`;
      document.body.appendChild(f);
      f.submit();
    }
  });
}

// tambah dan hapus baris ahli waris
$(document).ready(function(){
  $('#tambahWaris').on('click', function(){
    let item = `
      <div class="waris-item border p-2 mb-2">
        <div class="form-row">
          <div class="form-group col-md-3">
            <label>Nama</label>
            <input name="nama_waris[]" class="form-control">
          </div>
          <div class="form-group col-md-3">
            <label>Tempat/Tgl Lahir</label>
            <input name="t_lahir_waris[]" class="form-control">
          </div>
          <div class="form-group col-md-2">
            <label>NIK</label>
            <input name="nik_waris[]" class="form-control">
          </div>
          <div class="form-group col-md-2">
            <label>Pekerjaan</label>
            <input name="pekerjaan_waris[]" class="form-control">
          </div>
          <div class="form-group col-md-2">
            <label>Alamat</label>
            <input name="alamat_waris[]" class="form-control">
          </div>
        </div>
        <button type="button" class="btn btn-danger btn-sm hapus-item">
          <i class="fas fa-trash-alt"></i> Hapus
        </button>
      </div>`;
    $('#list-waris').append(item);
  });

  $(document).on('click', '.hapus-item', function(){
    $(this).closest('.waris-item').remove();
  });
});
</script>
</body>
</html>
