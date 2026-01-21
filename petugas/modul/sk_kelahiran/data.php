<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config/db.php';

// ===== PROSES TAMBAH =====
if (isset($_POST['save'])) {
  $nomor         = mysqli_real_escape_string($conn, $_POST['nomor']);
  $nama_kades    = mysqli_real_escape_string($conn, $_POST['nama_kades']);
  $nama_anak     = mysqli_real_escape_string($conn, $_POST['nama_anak']);
  $anak_ke       = mysqli_real_escape_string($conn, $_POST['anak_ke']);
  $gender        = mysqli_real_escape_string($conn, $_POST['gender']);
  $kabupaten     = mysqli_real_escape_string($conn, $_POST['kabupaten']);
  $tgl_lahir     = mysqli_real_escape_string($conn, $_POST['tgl_lahir']);
  $alamat_anak   = mysqli_real_escape_string($conn, $_POST['alamat_anak']);
  $penolong      = mysqli_real_escape_string($conn, $_POST['penolong']);
  $alamat_penolong = mysqli_real_escape_string($conn, $_POST['alamat_penolong']);
  $nik_ibu       = mysqli_real_escape_string($conn, $_POST['nik_ibu']);
  $nama_ibu      = mysqli_real_escape_string($conn, $_POST['nama_ibu']);
  $t_lahir_ibu   = mysqli_real_escape_string($conn, $_POST['t_lahir_ibu']);
  $alamat_ibu    = mysqli_real_escape_string($conn, $_POST['alamat_ibu']);
  $nik_ayah      = mysqli_real_escape_string($conn, $_POST['nik_ayah']);
  $nama_ayah     = mysqli_real_escape_string($conn, $_POST['nama_ayah']);
  $t_lahir_ayah  = mysqli_real_escape_string($conn, $_POST['t_lahir_ayah']);
  $alamat_ayah   = mysqli_real_escape_string($conn, $_POST['alamat_ayah']);
  $tanggal_surat = mysqli_real_escape_string($conn, $_POST['tanggal_surat']);

  $sql = "INSERT INTO sk_kelahiran
    (nomor,nama_kades,nama_anak,anak_ke,gender,kabupaten,tgl_lahir,alamat_anak,penolong,alamat_penolong,
    nik_ibu,nama_ibu,t_lahir_ibu,alamat_ibu,nik_ayah,nama_ayah,t_lahir_ayah,alamat_ayah,tanggal_surat)
    VALUES
    ('$nomor','$nama_kades','$nama_anak','$anak_ke','$gender','$kabupaten','$tgl_lahir','$alamat_anak','$penolong','$alamat_penolong',
     '$nik_ibu','$nama_ibu','$t_lahir_ibu','$alamat_ibu','$nik_ayah','$nama_ayah','$t_lahir_ayah','$alamat_ayah','$tanggal_surat')";
  if (!mysqli_query($conn, $sql)) {
    die("Gagal simpan: ".mysqli_error($conn));
  }
  echo "<script>
    Swal.fire('Berhasil!','Data kelahiran ditambahkan.','success')
      .then(()=>window.location='?page=sk-kelahiran');
  </script>";
}

// ===== PROSES HAPUS =====
if (isset($_POST['delete'])) {
  $id = $_POST['id_surat'];
  mysqli_query($conn, "DELETE FROM sk_kelahiran WHERE id='$id'");
  echo "<script>
    Swal.fire('Terhapus!','Data telah dihapus.','success')
      .then(()=>window.location='?page=sk-kelahiran');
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
  <title>Surat Keterangan Kelahiran</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10/dist/sweetalert2.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10/dist/sweetalert2.all.min.js"></script>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<div class="page-inner p-3">
  <div class="page-header">
    <h4 class="page-title"><i class="fas fa-baby mr-2"></i> Surat Keterangan Kelahiran</h4>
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
            <th>Nomor</th>
            <th>Nama Anak</th>
            <th>Tgl Lahir</th>
            <th>Nama Kades</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no=1;
          $q = mysqli_query($conn,"SELECT * FROM sk_kelahiran ORDER BY id DESC");
          while($row = mysqli_fetch_assoc($q)): ?>
          <tr>
            <td class="text-center"><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nomor']) ?></td>
            <td><?= htmlspecialchars($row['nama_anak']) ?></td>
            <td><?= htmlspecialchars($row['tgl_lahir']) ?></td>
            <td><?= htmlspecialchars($row['nama_kades']) ?></td>
            <td class="text-center">
              <a href="dashboard.php?page=sk-kelahiran&act=export&id=<?= $row['id'] ?>" class="btn btn-success btn-sm">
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
  <div class="modal-dialog modal-lg">
    <form method="post" action="?page=sk-kelahiran" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Surat Keterangan Kelahiran</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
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
            <label>Nama Anak</label>
            <input name="nama_anak" class="form-control">
          </div>
          <div class="form-group col-md-3">
            <label>Anak Ke</label>
            <input name="anak_ke" type="number" class="form-control">
          </div>
          <div class="form-group col-md-3">
            <label>Jenis Kelamin</label>
            <select name="gender" class="form-control">
              <option value="Laki-Laki">Laki-Laki</option>
              <option value="Perempuan">Perempuan</option>
            </select>
          </div>
          <div class="form-group col-md-6">
            <label>Kabupaten</label>
            <input name="kabupaten" class="form-control">
          </div>
          <div class="form-group col-md-6">
            <label>Tanggal Lahir</label>
            <input type="date" name="tgl_lahir" class="form-control">
          </div>
          <div class="form-group col-md-12">
            <label>Alamat Anak</label>
            <textarea name="alamat_anak" class="form-control"></textarea>
          </div>
          <div class="form-group col-md-6">
            <label>Penolong Kelahiran</label>
            <select name="penolong" class="form-control">
              <option value="Dukun Bayi">Dukun Bayi</option>
              <option value="Dokter">Dokter</option>
              <option value="Bidan">Bidan</option>
            </select>
          </div>
          <div class="form-group col-md-6">
            <label>Alamat Penolong</label>
            <input name="alamat_penolong" class="form-control">
          </div>
          <div class="form-group col-md-6">
            <label>NIK Ibu</label>
            <input name="nik_ibu" class="form-control">
          </div>
          <div class="form-group col-md-6">
            <label>Nama Ibu</label>
            <input name="nama_ibu" class="form-control">
          </div>
          <div class="form-group col-md-6">
            <label>Tempat Tgl Lahir Ibu</label>
            <input name="t_lahir_ibu" class="form-control">
          </div>
          <div class="form-group col-md-6">
            <label>Alamat Ibu</label>
            <input name="alamat_ibu" class="form-control">
          </div>
          <div class="form-group col-md-6">
            <label>NIK Ayah</label>
            <input name="nik_ayah" class="form-control">
          </div>
          <div class="form-group col-md-6">
            <label>Nama Ayah</label>
            <input name="nama_ayah" class="form-control">
          </div>
          <div class="form-group col-md-6">
            <label>Tempat Tgl Lahir Ayah</label>
            <input name="t_lahir_ayah" class="form-control">
          </div>
          <div class="form-group col-md-6">
            <label>Alamat Ayah</label>
            <input name="alamat_ayah" class="form-control">
          </div>
          <div class="form-group col-md-6">
            <label>Tanggal Surat</label>
            <input type="date" name="tanggal_surat" class="form-control">
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button name="save" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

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
      f.action='?page=sk-kelahiran';
      f.innerHTML=`<input type="hidden" name="id_surat" value="${id}"><input type="hidden" name="delete" value="1">`;
      document.body.appendChild(f);
      f.submit();
    }
  });
}
</script>
</body>
</html>
