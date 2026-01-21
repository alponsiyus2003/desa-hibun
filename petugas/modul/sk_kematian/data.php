<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config/db.php';

// ===== PROSES TAMBAH =====
if (isset($_POST['save'])) {
  $nomor          = mysqli_real_escape_string($conn, $_POST['nomor']);
  $nama_kades     = mysqli_real_escape_string($conn, $_POST['nama_kades']);
  $nama           = mysqli_real_escape_string($conn, $_POST['nama']);
  $nik            = mysqli_real_escape_string($conn, $_POST['nik']);
  $no_kk          = mysqli_real_escape_string($conn, $_POST['no_kk']);
  $t_lahir        = mysqli_real_escape_string($conn, $_POST['t_lahir']);
  $umur           = intval($_POST['umur']);
  $gender         = mysqli_real_escape_string($conn, $_POST['gender']);
  $agama          = mysqli_real_escape_string($conn, $_POST['agama']);
  $status         = mysqli_real_escape_string($conn, $_POST['status']);
  $pekerjaan      = mysqli_real_escape_string($conn, $_POST['pekerjaan']);
  $alamat         = mysqli_real_escape_string($conn, $_POST['alamat']);
  $die_tanggal    = mysqli_real_escape_string($conn, $_POST['die_tanggal']);
  $die_kecamatan  = mysqli_real_escape_string($conn, $_POST['die_kecamatan']);
  $die_kab_kota   = mysqli_real_escape_string($conn, $_POST['die_kab_kota']);
  $die_provinsi   = mysqli_real_escape_string($conn, $_POST['die_provinsi']);
  $die_sebab      = mysqli_real_escape_string($conn, $_POST['die_sebab']);
  $die_surat_guna = mysqli_real_escape_string($conn, $_POST['die_surat_guna']);
  $tanggal_surat  = mysqli_real_escape_string($conn, $_POST['tanggal_surat']);

  $sql = "INSERT INTO sk_kematian
  (nomor,nama_kades,nama,nik,no_kk,t_lahir,umur,gender,agama,status,pekerjaan,alamat,
   die_tanggal,die_kecamatan,die_kab_kota,die_provinsi,die_sebab,die_surat_guna,tanggal_surat)
  VALUES
  ('$nomor','$nama_kades','$nama','$nik','$no_kk','$t_lahir','$umur','$gender','$agama','$status','$pekerjaan','$alamat',
   '$die_tanggal','$die_kecamatan','$die_kab_kota','$die_provinsi','$die_sebab','$die_surat_guna','$tanggal_surat')";
  if (!mysqli_query($conn,$sql)) {
    die("Gagal simpan: ".mysqli_error($conn));
  }
  echo "<script>
    Swal.fire('Berhasil!','Data SK Kematian ditambahkan.','success')
      .then(()=>window.location='?page=sk-kematian');
  </script>";
}

// ===== PROSES HAPUS =====
if (isset($_POST['delete'])) {
  $id = $_POST['id_surat'];
  mysqli_query($conn,"DELETE FROM sk_kematian WHERE id='$id'");
  echo "<script>
    Swal.fire('Terhapus!','Data SK Kematian dihapus.','success')
      .then(()=>window.location='?page=sk-kematian');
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
  <title>SK Kematian</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10/dist/sweetalert2.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10/dist/sweetalert2.all.min.js"></script>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<div class="page-inner p-3">
  <div class="page-header">
    <h4 class="page-title"><i class="fas fa-cross mr-2"></i> Surat Keterangan Kematian</h4>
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
            <th>Nama</th>
            <th>NIK</th>
            <th>Tgl Meninggal</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no=1;
          $q=mysqli_query($conn,"SELECT * FROM sk_kematian ORDER BY id DESC");
          while($row=mysqli_fetch_assoc($q)): ?>
          <tr>
            <td class="text-center"><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nomor']) ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['nik']) ?></td>
            <td><?= htmlspecialchars($row['die_tanggal']) ?></td>
            <td class="text-center">
              <a href="dashboard.php?page=sk-kematian&act=export&id=<?= $row['id'] ?>" class="btn btn-success btn-sm">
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
    <form method="post" action="?page=sk-kematian" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah SK Kematian</h5>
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
            <label>Nama</label>
            <input name="nama" class="form-control">
          </div>
          <div class="form-group col-md-6">
            <label>NIK</label>
            <input name="nik" class="form-control">
          </div>
          <div class="form-group col-md-6">
            <label>No. KK</label>
            <input name="no_kk" class="form-control">
          </div>
          <div class="form-group col-md-6">
            <label>Tempat Lahir</label>
            <input name="t_lahir" class="form-control">
          </div>
          <div class="form-group col-md-3">
            <label>Umur</label>
            <input name="umur" type="number" class="form-control">
          </div>
          <div class="form-group col-md-3">
            <label>Jenis Kelamin</label>
            <select name="gender" class="form-control">
              <option value="Laki-Laki">Laki-Laki</option>
              <option value="Perempuan">Perempuan</option>
            </select>
          </div>
          <div class="form-group col-md-6">
            <label>Agama</label>
            <input name="agama" class="form-control">
          </div>
          <div class="form-group col-md-6">
            <label>Status</label>
            <input name="status" class="form-control">
          </div>
          <div class="form-group col-md-6">
            <label>Pekerjaan</label>
            <input name="pekerjaan" class="form-control">
          </div>
          <div class="form-group col-md-6">
            <label>Alamat</label>
            <input name="alamat" class="form-control">
          </div>
          <div class="form-group col-md-6">
            <label>Tanggal Meninggal</label>
            <input type="date" name="die_tanggal" class="form-control">
          </div>
          <div class="form-group col-md-6">
            <label>Kecamatan</label>
            <input name="die_kecamatan" class="form-control">
          </div>
          <div class="form-group col-md-6">
            <label>Kab/Kota</label>
            <input name="die_kab_kota" class="form-control">
          </div>
          <div class="form-group col-md-6">
            <label>Provinsi</label>
            <input name="die_provinsi" class="form-control">
          </div>
          <div class="form-group col-md-6">
            <label>Sebab Meninggal</label>
            <input name="die_sebab" class="form-control">
          </div>
          <div class="form-group col-md-6">
            <label>Surat Guna</label>
            <input name="die_surat_guna" class="form-control">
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
      f.action='?page=sk-kematian';
      f.innerHTML=`<input type="hidden" name="id_surat" value="${id}"><input type="hidden" name="delete" value="1">`;
      document.body.appendChild(f);
      f.submit();
    }
  });
}
</script>
</body>
</html>
