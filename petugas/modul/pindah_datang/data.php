<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

use PhpOffice\PhpSpreadsheet\IOFactory;
include '../config/db.php'; // koneksi database

// Folder upload
$uploadDir = "../uploads/mutasipenduduk/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}


// ================= HAPUS MASSAL =================
if (isset($_POST['delete_selected']) && !empty($_POST['ids'])) {
    $ids = $_POST['ids']; // array ID
    foreach ($ids as $id) {
        $id = mysqli_real_escape_string($conn, $id);

        // hapus file lampiran jika ada
        $cek = mysqli_query($conn, "SELECT lampiran FROM pindah_datang WHERE id='$id'");
        if ($row = mysqli_fetch_assoc($cek)) {
            $fileLampiran = $uploadDir . $row['lampiran'];
            if (!empty($row['lampiran']) && file_exists($fileLampiran)) {
                unlink($fileLampiran);
            }
        }

        // hapus barisnya
        mysqli_query($conn, "DELETE FROM pindah_datang WHERE id='$id'");
    }
    echo "ok"; // agar ajax dapat respon
    exit;
}


// ================= TAMBAH DATA =================
if (isset($_POST['simpan'])) {
    $dusun          = $_POST['dusun'];
    $awal_lk        = $_POST['awal_lk'] ?: null;
    $awal_pr        = $_POST['awal_pr'] ?: null;
    $lahir_lk       = $_POST['lahir_lk'] ?: null;
    $lahir_pr       = $_POST['lahir_pr'] ?: null;
    $meninggal_lk   = $_POST['meninggal_lk'] ?: null;
    $meninggal_pr   = $_POST['meninggal_pr'] ?: null;
    $pindah_lk      = $_POST['pindah_lk'] ?: null;
    $pindah_pr      = $_POST['pindah_pr'] ?: null;
    $datang_lk      = $_POST['datang_lk'] ?: null;
    $datang_pr      = $_POST['datang_pr'] ?: null;
    $akhir_lk       = $_POST['akhir_lk'] ?: null;
    $akhir_pr       = $_POST['akhir_pr'] ?: null;
    $kepala_rt_lk   = $_POST['kepala_rt_lk'] ?: null;
    $kepala_rt_pr   = $_POST['kepala_rt_pr'] ?: null;

    $dibuat_oleh = $_SESSION['admin_nama'] ?? 'Tidak diketahui';

    // Upload file lampiran
    $lampiran = null;
    if (!empty($_FILES['lampiran']['name'])) {
        $ext = pathinfo($_FILES['lampiran']['name'], PATHINFO_EXTENSION);
        $lampiran = "lampiran_" . time() . "." . $ext;
        move_uploaded_file($_FILES['lampiran']['tmp_name'], $uploadDir . $lampiran);
    }

    $sql = "INSERT INTO pindah_datang 
    (dusun, awal_lk, awal_pr, lahir_lk, lahir_pr, meninggal_lk, meninggal_pr, pindah_lk, pindah_pr, datang_lk, datang_pr, akhir_lk, akhir_pr, kepala_rt_lk, kepala_rt_pr, lampiran, dibuat_oleh, created_at, updated_at)
    VALUES
    (
        '$dusun',
        ".($awal_lk === null ? "NULL" : "'$awal_lk'").",
        ".($awal_pr === null ? "NULL" : "'$awal_pr'").",
        ".($lahir_lk === null ? "NULL" : "'$lahir_lk'").",
        ".($lahir_pr === null ? "NULL" : "'$lahir_pr'").",
        ".($meninggal_lk === null ? "NULL" : "'$meninggal_lk'").",
        ".($meninggal_pr === null ? "NULL" : "'$meninggal_pr'").",
        ".($pindah_lk === null ? "NULL" : "'$pindah_lk'").",
        ".($pindah_pr === null ? "NULL" : "'$pindah_pr'").",
        ".($datang_lk === null ? "NULL" : "'$datang_lk'").",
        ".($datang_pr === null ? "NULL" : "'$datang_pr'").",
        ".($akhir_lk === null ? "NULL" : "'$akhir_lk'").",
        ".($akhir_pr === null ? "NULL" : "'$akhir_pr'").",
        ".($kepala_rt_lk === null ? "NULL" : "'$kepala_rt_lk'").",
        ".($kepala_rt_pr === null ? "NULL" : "'$kepala_rt_pr'").",
        ".($lampiran ? "'$lampiran'" : "NULL").",
        '$dibuat_oleh', NOW(), NOW()
    )";

    mysqli_query($conn, $sql);
    echo "<script>
        Swal.fire({ icon:'success', title:'Berhasil', text:'Data berhasil disimpan!' })
        .then(() => { window.location='?page=pindah_datang'; });
    </script>";
}


// ================= UPDATE DATA =================
if (isset($_POST['update'])) {
    $id            = $_POST['id'];
    $dusun         = $_POST['dusun'];
    $awal_lk       = $_POST['awal_lk'] ?: null;
    $awal_pr       = $_POST['awal_pr'] ?: null;
    $lahir_lk      = $_POST['lahir_lk'] ?: null;
    $lahir_pr      = $_POST['lahir_pr'] ?: null;
    $meninggal_lk  = $_POST['meninggal_lk'] ?: null;
    $meninggal_pr  = $_POST['meninggal_pr'] ?: null;
    $pindah_lk     = $_POST['pindah_lk'] ?: null;
    $pindah_pr     = $_POST['pindah_pr'] ?: null;
    $datang_lk     = $_POST['datang_lk'] ?: null;
    $datang_pr     = $_POST['datang_pr'] ?: null;
    $akhir_lk      = $_POST['akhir_lk'] ?: null;
    $akhir_pr      = $_POST['akhir_pr'] ?: null;
    $kepala_rt_lk  = $_POST['kepala_rt_lk'] ?: null;
    $kepala_rt_pr  = $_POST['kepala_rt_pr'] ?: null;

    // cek file baru
    $lampiran_sql = "";
    if (!empty($_FILES['lampiran']['name'])) {
        // hapus file lama
        $cek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT lampiran FROM pindah_datang WHERE id='$id'"));
        if (!empty($cek['lampiran']) && file_exists($uploadDir . $cek['lampiran'])) {
            unlink($uploadDir . $cek['lampiran']);
        }
        $ext = pathinfo($_FILES['lampiran']['name'], PATHINFO_EXTENSION);
        $lampiran = "lampiran_" . time() . "." . $ext;
        move_uploaded_file($_FILES['lampiran']['tmp_name'], $uploadDir . $lampiran);
        $lampiran_sql = ", lampiran='$lampiran'";
    }

    $sql = "UPDATE pindah_datang SET 
        dusun='$dusun',
        awal_lk=".($awal_lk === null ? "NULL" : "'$awal_lk'").",
        awal_pr=".($awal_pr === null ? "NULL" : "'$awal_pr'").",
        lahir_lk=".($lahir_lk === null ? "NULL" : "'$lahir_lk'").",
        lahir_pr=".($lahir_pr === null ? "NULL" : "'$lahir_pr'").",
        meninggal_lk=".($meninggal_lk === null ? "NULL" : "'$meninggal_lk'").",
        meninggal_pr=".($meninggal_pr === null ? "NULL" : "'$meninggal_pr'").",
        pindah_lk=".($pindah_lk === null ? "NULL" : "'$pindah_lk'").",
        pindah_pr=".($pindah_pr === null ? "NULL" : "'$pindah_pr'").",
        datang_lk=".($datang_lk === null ? "NULL" : "'$datang_lk'").",
        datang_pr=".($datang_pr === null ? "NULL" : "'$datang_pr'").",
        akhir_lk=".($akhir_lk === null ? "NULL" : "'$akhir_lk'").",
        akhir_pr=".($akhir_pr === null ? "NULL" : "'$akhir_pr'").",
        kepala_rt_lk=".($kepala_rt_lk === null ? "NULL" : "'$kepala_rt_lk'").",
        kepala_rt_pr=".($kepala_rt_pr === null ? "NULL" : "'$kepala_rt_pr'")."
        $lampiran_sql,
        updated_at=NOW()
        WHERE id='$id'";

    mysqli_query($conn, $sql);
    echo "<script>
        Swal.fire({ icon:'success', title:'Berhasil', text:'Data berhasil diupdate!' })
        .then(() => { window.location='?page=pindah_datang'; });
    </script>";
}


// ================= HAPUS DATA =================
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $cek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT lampiran FROM pindah_datang WHERE id='$id'"));
    if (!empty($cek['lampiran']) && file_exists($uploadDir . $cek['lampiran'])) {
        unlink($uploadDir . $cek['lampiran']);
    }
    mysqli_query($conn, "DELETE FROM pindah_datang WHERE id='$id'");
    echo "<script>
        Swal.fire({ icon:'success', title:'Terhapus', text:'Data berhasil dihapus!' })
        .then(() => { window.location='?page=pindah_datang'; });
    </script>";
}
?>

<style>
/* ===== Header (judul + tombol) ===== */
.pd-header{
  display:flex;
  justify-content:space-between;
  align-items:center;
  flex-wrap:wrap;
  gap:.6rem;
  width:100%;
}

.pd-title{
  display:flex;
  align-items:center;
  gap:.5rem;
  min-width:0;
  padding-left: 8px; /* tidak mepet tepi */
}

.pd-title h3{
  margin:0;
  font-size:1.25rem;
  line-height:1.2;
  white-space:normal;
}

.pd-actions{
  display:flex;
  flex-wrap:wrap;
  justify-content:flex-end;
  gap:.5rem;
}

.pd-actions .btn{ white-space:nowrap; }

/* ===== Table Controls (Show entries & Search) ===== */
.table-controls-wrapper{
  position: sticky;
  top: 0;
  left: 0;
  background: #fff;
  z-index: 10;
  padding: 12px 12px;
  border-bottom: 1px solid #dee2e6;
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 10px;
}

.show-entries{
  display:flex;
  align-items:center;
  gap:8px;
}

.search-box{
  display:flex;
  align-items:center;
  gap:8px;
}

.search-box input{
  padding: 6px 10px;
  border: 1px solid #ddd;
  border-radius: 4px;
  width: 220px;
}

/* ===== Hanya tabel yang boleh geser ===== */
.table-wrapper{
  overflow-x:auto;
  position:relative;
}

/* ===== Mobile ===== */
@media (max-width: 767px){
  .pd-header{
    flex-direction:column;
    align-items:stretch;
  }

  .pd-title{
    width:100%;
    justify-content:flex-start;
    text-align:left;
    padding-left: 10px; /* mobile lebih pas */
  }

  .pd-actions{
    justify-content:space-between;
  }

  /* tombol jadi 2 kolom */
  .pd-actions .btn{
    flex: 1 1 calc(50% - .5rem);
    min-width: 0;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:6px;
  }

  /* hapus terpilih full width */
  #deleteSelected{
    flex: 1 1 100% !important;
  }

  /* controls jadi rapi */
  .table-controls-wrapper{
    flex-direction: column;
    align-items: stretch;
    padding: 10px 12px;
  }
  .show-entries, .search-box{
    width: 100%;
    justify-content: space-between;
  }
  .search-box input{
    width: 100%;
    flex: 1;
  }
}
</style>

<!-- Tabel -->
<div class="page-inner">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">

        <!-- Header Card -->
        <div class="card-header table-bordered">
          <div class="pd-header">
            <div class="pd-title">
              <i class="fas fa-users"></i>
              <h3>Data Pindah Datang</h3>
            </div>

            <div class="pd-actions">
              <button class="btn btn-danger btn-sm" id="deleteSelected" style="display:none;">
                <i class="fa fa-trash"></i> Hapus Terpilih
                <span id="countSelected" class="badge badge-light ml-1">0</span>
              </button>

              <a href="?page=pindah_datang&act=export" class="btn btn-success btn-sm">
                <i class="fa fa-download"></i> Export
              </a>

              <button class="btn btn-info btn-sm" data-toggle="modal" data-target="#modalImport">
                <i class="fa fa-upload"></i> Import Excel
              </button>

              <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambah">
                <i class="fa fa-plus"></i> Tambah Data
              </button>
            </div>
          </div>
        </div>

        <!-- Body -->
        <div class="card-body table-bordered p-0">

          <!-- Show entries + Search (tidak ikut geser) -->
          <div class="table-controls-wrapper">
            <div class="show-entries">
              <label class="mb-0">Show
                <select id="entriesPerPage" class="form-control form-control-sm d-inline-block" style="width:auto;">
                  <option value="10" selected>10</option>
                  <option value="25">25</option>
                  <option value="50">50</option>
                  <option value="100">100</option>
                </select>
                entries
              </label>
            </div>

            <div class="search-box">
              <label class="mb-0">Search:</label>
              <input type="text" id="searchInput" placeholder="Cari data...">
            </div>
          </div>

          <!-- Hanya tabel yang geser -->
          <div class="table-wrapper">
            <table id="basic-datatables" class="table table-bordered mb-0" style="width:100%">
              <thead>
                <tr class="text-center text-white" style="background-color:#00114AFF;">
                  <th rowspan="2"><input type="checkbox" id="select_all"></th>
                  <th rowspan="2">No</th>
                  <th rowspan="2">Dusun</th>

                  <th colspan="2">Jumlah Penduduk Awal Tahun</th>
                  <th colspan="2">Lahir</th>
                  <th colspan="2">Meninggal</th>
                  <th colspan="2">Pindah</th>
                  <th colspan="2">Datang</th>
                  <th colspan="2">Jumlah Penduduk Akhir Bulan</th>
                  <th colspan="2">Kepala Rumah Tangga</th>

                  <th rowspan="2">Lampiran</th>
                  <th rowspan="2">Dibuat Oleh</th>
                  <th rowspan="2">Dibuat Pada</th>
                  <th rowspan="2">Update Terakhir</th>
                  <th rowspan="2">Aksi</th>
                </tr>

                <tr class="text-center text-white" style="background-color:#00114AFF;">
                  <th>LK</th><th>PR</th>
                  <th>LK</th><th>PR</th>
                  <th>LK</th><th>PR</th>
                  <th>LK</th><th>PR</th>
                  <th>LK</th><th>PR</th>
                  <th>LK</th><th>PR</th>
                  <th>LK</th><th>PR</th>
                </tr>
              </thead>

              <tbody id="tableBody">
                <?php
                $no = 1;
                $total_awal_lk = 0; $total_awal_pr = 0;
                $total_lahir_lk = 0; $total_lahir_pr = 0;
                $total_meninggal_lk = 0; $total_meninggal_pr = 0;
                $total_pindah_lk = 0; $total_pindah_pr = 0;
                $total_datang_lk = 0; $total_datang_pr = 0;
                $total_akhir_lk = 0; $total_akhir_pr = 0;
                $total_kepala_rt_lk = 0; $total_kepala_rt_pr = 0;

                $q = mysqli_query($conn, "SELECT * FROM pindah_datang ORDER BY id ASC");
                while ($r = mysqli_fetch_assoc($q)) {
                    $total_awal_lk += (int)$r['awal_lk'];
                    $total_awal_pr += (int)$r['awal_pr'];
                    $total_lahir_lk += (int)$r['lahir_lk'];
                    $total_lahir_pr += (int)$r['lahir_pr'];
                    $total_meninggal_lk += (int)$r['meninggal_lk'];
                    $total_meninggal_pr += (int)$r['meninggal_pr'];
                    $total_pindah_lk += (int)$r['pindah_lk'];
                    $total_pindah_pr += (int)$r['pindah_pr'];
                    $total_datang_lk += (int)$r['datang_lk'];
                    $total_datang_pr += (int)$r['datang_pr'];
                    $total_akhir_lk += (int)$r['akhir_lk'];
                    $total_akhir_pr += (int)$r['akhir_pr'];
                    $total_kepala_rt_lk += (int)$r['kepala_rt_lk'];
                    $total_kepala_rt_pr += (int)$r['kepala_rt_pr'];
                ?>
                <tr class="text-center">
                  <td><input type="checkbox" class="checkbox-item" value="<?= (int)$r['id']; ?>"></td>
                  <td><?= $no++; ?></td>
                  <td><?= htmlspecialchars($r['dusun']); ?></td>

                  <td><?= $r['awal_lk']; ?></td>
                  <td><?= $r['awal_pr']; ?></td>
                  <td><?= $r['lahir_lk']; ?></td>
                  <td><?= $r['lahir_pr']; ?></td>
                  <td><?= $r['meninggal_lk']; ?></td>
                  <td><?= $r['meninggal_pr']; ?></td>
                  <td><?= $r['pindah_lk']; ?></td>
                  <td><?= $r['pindah_pr']; ?></td>
                  <td><?= $r['datang_lk']; ?></td>
                  <td><?= $r['datang_pr']; ?></td>
                  <td><?= $r['akhir_lk']; ?></td>
                  <td><?= $r['akhir_pr']; ?></td>
                  <td><?= $r['kepala_rt_lk']; ?></td>
                  <td><?= $r['kepala_rt_pr']; ?></td>

                  <td>
                    <?php if (!empty($r['lampiran'])): ?>
                      <a href="../uploads/mutasipenduduk/<?= htmlspecialchars($r['lampiran']); ?>" target="_blank">Lihat</a>
                    <?php else: ?>
                      -
                    <?php endif; ?>
                  </td>

                  <td><?= htmlspecialchars($r['dibuat_oleh']); ?></td>
                  <td><?= date('d-m-Y H:i', strtotime($r['created_at'])); ?></td>
                  <td><?= date('d-m-Y H:i', strtotime($r['updated_at'])); ?></td>

                  <td class="text-nowrap">
                    <button class="btn btn-warning btn-sm mr-1"
                      data-toggle="modal" data-target="#modalEdit"
                      onclick="editData(
                        <?= (int)$r['id']; ?>,
                        '<?= htmlspecialchars($r['dusun'], ENT_QUOTES); ?>',
                        '<?= $r['awal_lk']; ?>','<?= $r['awal_pr']; ?>',
                        '<?= $r['lahir_lk']; ?>','<?= $r['lahir_pr']; ?>',
                        '<?= $r['meninggal_lk']; ?>','<?= $r['meninggal_pr']; ?>',
                        '<?= $r['pindah_lk']; ?>','<?= $r['pindah_pr']; ?>',
                        '<?= $r['datang_lk']; ?>','<?= $r['datang_pr']; ?>',
                        '<?= $r['akhir_lk']; ?>','<?= $r['akhir_pr']; ?>',
                        '<?= $r['kepala_rt_lk']; ?>','<?= $r['kepala_rt_pr']; ?>',
                        '<?= htmlspecialchars($r['lampiran'], ENT_QUOTES); ?>'
                      )">
                      <i class="fa fa-edit"></i>
                    </button>

                    <button class="btn btn-danger btn-sm" onclick="hapusData(<?= (int)$r['id']; ?>)">
                      <i class="fa fa-trash"></i>
                    </button>
                  </td>
                </tr>
                <?php } ?>

                <!-- Baris JUMLAH -->
                <tr class="text-center text-white" style="background-color:#0f0101ff;">
                  <td colspan="3">JUMLAH</td>
                  <td><?= $total_awal_lk; ?></td>
                  <td><?= $total_awal_pr; ?></td>
                  <td><?= $total_lahir_lk; ?></td>
                  <td><?= $total_lahir_pr; ?></td>
                  <td><?= $total_meninggal_lk; ?></td>
                  <td><?= $total_meninggal_pr; ?></td>
                  <td><?= $total_pindah_lk; ?></td>
                  <td><?= $total_pindah_pr; ?></td>
                  <td><?= $total_datang_lk; ?></td>
                  <td><?= $total_datang_pr; ?></td>
                  <td><?= $total_akhir_lk; ?></td>
                  <td><?= $total_akhir_pr; ?></td>
                  <td><?= $total_kepala_rt_lk; ?></td>
                  <td><?= $total_kepala_rt_pr; ?></td>
                  <td colspan="5"></td>
                </tr>

                <!-- Baris TOTAL Keseluruhan -->
                <tr class="text-center text-white" style="background-color:#0f0101ff;">
                  <td colspan="3">TOTAL</td>
                  <td colspan="2"><?= $total_awal_lk + $total_awal_pr; ?></td>
                  <td colspan="2"><?= $total_lahir_lk + $total_lahir_pr; ?></td>
                  <td colspan="2"><?= $total_meninggal_lk + $total_meninggal_pr; ?></td>
                  <td colspan="2"><?= $total_pindah_lk + $total_pindah_pr; ?></td>
                  <td colspan="2"><?= $total_datang_lk + $total_datang_pr; ?></td>
                  <td colspan="2"><?= $total_akhir_lk + $total_akhir_pr; ?></td>
                  <td colspan="2"><?= $total_kepala_rt_lk + $total_kepala_rt_pr; ?></td>
                  <td colspan="5"></td>
                </tr>

              </tbody>
            </table>
          </div><!-- /table-wrapper -->
        </div><!-- /card-body -->

      </div>
    </div>
  </div>
</div>


<!-- Modal Import (UI saja; proses import backend silakan disesuaikan kalau sudah ada) -->
<div class="modal fade" id="modalImport">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title">Import Excel</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Pilih File Excel</label>
            <input type="file" name="excel_file" class="form-control" accept=".xlsx,.xls">
            <small class="text-muted">*Jika kamu sudah punya handler import, tinggal sesuaikan name & action.</small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" name="import_excel" class="btn btn-info">Import</button>
        </div>
      </form>
    </div>
  </div>
</div>


<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Data Mutasi Penduduk</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <div class="form-group"><label>Dusun</label><input type="text" name="dusun" class="form-control" required></div>
          <div class="row">
            <div class="col"><label>Awal LK</label><input type="number" name="awal_lk" class="form-control"></div>
            <div class="col"><label>Awal PR</label><input type="number" name="awal_pr" class="form-control"></div>
          </div>
          <div class="row">
            <div class="col"><label>Lahir LK</label><input type="number" name="lahir_lk" class="form-control"></div>
            <div class="col"><label>Lahir PR</label><input type="number" name="lahir_pr" class="form-control"></div>
          </div>
          <div class="row">
            <div class="col"><label>Meninggal LK</label><input type="number" name="meninggal_lk" class="form-control"></div>
            <div class="col"><label>Meninggal PR</label><input type="number" name="meninggal_pr" class="form-control"></div>
          </div>
          <div class="row">
            <div class="col"><label>Pindah LK</label><input type="number" name="pindah_lk" class="form-control"></div>
            <div class="col"><label>Pindah PR</label><input type="number" name="pindah_pr" class="form-control"></div>
          </div>
          <div class="row">
            <div class="col"><label>Datang LK</label><input type="number" name="datang_lk" class="form-control"></div>
            <div class="col"><label>Datang PR</label><input type="number" name="datang_pr" class="form-control"></div>
          </div>
          <div class="row">
            <div class="col"><label>Akhir LK</label><input type="number" name="akhir_lk" class="form-control"></div>
            <div class="col"><label>Akhir PR</label><input type="number" name="akhir_pr" class="form-control"></div>
          </div>
          <div class="row">
            <div class="col"><label>RT LK</label><input type="number" name="kepala_rt_lk" class="form-control"></div>
            <div class="col"><label>RT PR</label><input type="number" name="kepala_rt_pr" class="form-control"></div>
          </div>
          <div class="form-group">
            <label>Lampiran (opsional)</label>
            <input type="file" name="lampiran" class="form-control">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>


<!-- Modal Edit -->
<div class="modal fade" id="modalEdit">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title">Edit Data Pindah Datang</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="edit_id">

          <div class="form-group"><label>Dusun</label><input type="text" name="dusun" id="edit_dusun" class="form-control" required></div>

          <div class="row">
            <div class="col"><label>Awal LK</label><input type="number" name="awal_lk" id="edit_awal_lk" class="form-control"></div>
            <div class="col"><label>Awal PR</label><input type="number" name="awal_pr" id="edit_awal_pr" class="form-control"></div>
          </div>

          <div class="row">
            <div class="col"><label>Lahir LK</label><input type="number" name="lahir_lk" id="edit_lahir_lk" class="form-control"></div>
            <div class="col"><label>Lahir PR</label><input type="number" name="lahir_pr" id="edit_lahir_pr" class="form-control"></div>
          </div>

          <div class="row">
            <div class="col"><label>Meninggal LK</label><input type="number" name="meninggal_lk" id="edit_meninggal_lk" class="form-control"></div>
            <div class="col"><label>Meninggal PR</label><input type="number" name="meninggal_pr" id="edit_meninggal_pr" class="form-control"></div>
          </div>

          <div class="row">
            <div class="col"><label>Pindah LK</label><input type="number" name="pindah_lk" id="edit_pindah_lk" class="form-control"></div>
            <div class="col"><label>Pindah PR</label><input type="number" name="pindah_pr" id="edit_pindah_pr" class="form-control"></div>
          </div>

          <div class="row">
            <div class="col"><label>Datang LK</label><input type="number" name="datang_lk" id="edit_datang_lk" class="form-control"></div>
            <div class="col"><label>Datang PR</label><input type="number" name="datang_pr" id="edit_datang_pr" class="form-control"></div>
          </div>

          <div class="row">
            <div class="col"><label>Akhir LK</label><input type="number" name="akhir_lk" id="edit_akhir_lk" class="form-control"></div>
            <div class="col"><label>Akhir PR</label><input type="number" name="akhir_pr" id="edit_akhir_pr" class="form-control"></div>
          </div>

          <div class="row">
            <div class="col"><label>RT LK</label><input type="number" name="kepala_rt_lk" id="edit_kepala_rt_lk" class="form-control"></div>
            <div class="col"><label>RT PR</label><input type="number" name="kepala_rt_pr" id="edit_kepala_rt_pr" class="form-control"></div>
          </div>

          <div class="form-group">
            <label>Lampiran (opsional)</label>
            <div id="current_lampiran" class="mb-2"></div>
            <input type="file" name="lampiran" class="form-control">
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" name="update" class="btn btn-success">Update</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>


<script>
/* ===== Modal Edit isi data ===== */
function editData(
  id, dusun,
  awal_lk, awal_pr,
  lahir_lk, lahir_pr,
  meninggal_lk, meninggal_pr,
  pindah_lk, pindah_pr,
  datang_lk, datang_pr,
  akhir_lk, akhir_pr,
  rt_lk, rt_pr,
  lampiran
){
  $('#edit_id').val(id);
  $('#edit_dusun').val(dusun);

  $('#edit_awal_lk').val(awal_lk);
  $('#edit_awal_pr').val(awal_pr);

  $('#edit_lahir_lk').val(lahir_lk);
  $('#edit_lahir_pr').val(lahir_pr);

  $('#edit_meninggal_lk').val(meninggal_lk);
  $('#edit_meninggal_pr').val(meninggal_pr);

  $('#edit_pindah_lk').val(pindah_lk);
  $('#edit_pindah_pr').val(pindah_pr);

  $('#edit_datang_lk').val(datang_lk);
  $('#edit_datang_pr').val(datang_pr);

  $('#edit_akhir_lk').val(akhir_lk);
  $('#edit_akhir_pr').val(akhir_pr);

  $('#edit_kepala_rt_lk').val(rt_lk);
  $('#edit_kepala_rt_pr').val(rt_pr);

  if (lampiran && lampiran !== '0' && lampiran !== '-') {
    $('#current_lampiran').html(
      '<small>Current: <a target="_blank" href="../uploads/mutasipenduduk/' + lampiran + '">Lihat</a></small>'
    );
  } else {
    $('#current_lampiran').html('');
  }
}

/* ===== Hapus 1 data ===== */
function hapusData(id) {
  Swal.fire({
    title: 'Anda yakin akan menghapus data?',
    text: "Data yang dihapus tidak bisa dikembalikan!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'OK',
    cancelButtonText: 'Batal'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location = '?page=pindah_datang&hapus=' + id;
    }
  });
}

/* ===== Hapus massal UI ===== */
function updateDeleteButton() {
  let selected = [];
  $('.checkbox-item:checked').each(function() {
    selected.push($(this).val());
  });

  if (selected.length > 0) {
    $('#deleteSelected').show();
    $('#countSelected').text(selected.length);
  } else {
    $('#deleteSelected').hide();
    $('#countSelected').text('0');
  }
}

/* Select all */
$('#select_all').on('click', function() {
  $('.checkbox-item').prop('checked', this.checked);
  updateDeleteButton();
});

/* Checkbox individual */
$(document).on('change', '.checkbox-item', function() {
  updateDeleteButton();

  let totalCheckbox = $('.checkbox-item').length;
  let checkedCheckbox = $('.checkbox-item:checked').length;
  $('#select_all').prop('checked', totalCheckbox === checkedCheckbox);
});

/* Hapus massal */
$('#deleteSelected').on('click', function() {
  let selected = [];
  $('.checkbox-item:checked').each(function() {
    selected.push($(this).val());
  });

  if (selected.length === 0) {
    Swal.fire({ icon: 'warning', title: 'Oops', text: 'Tidak ada data yang dipilih!' });
    return;
  }

  Swal.fire({
    title: 'Anda yakin?',
    text: 'Anda akan menghapus ' + selected.length + ' data yang terpilih. Data yang dihapus tidak dapat dikembalikan!',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Ya, hapus ' + selected.length + ' data!',
    cancelButtonText: 'Batal'
  }).then((result) => {
    if (result.isConfirmed) {
      $.post('', { delete_selected: true, ids: selected }, function(resp) {
        Swal.fire({
          icon: 'success',
          title: 'Berhasil!',
          text: selected.length + ' data berhasil dihapus!',
          timer: 1200
        }).then(() => location.reload());
      });
    }
  });
});

/* ===== Show entries + Search (JUMLAH & TOTAL selalu tampil) ===== */
function isFooterRow($tr){
  var firstTd = $tr.find('td:first');
  return !!(firstTd.length && firstTd.attr('colspan'));
}

function applyPaging(){
  var perPage = parseInt($('#entriesPerPage').val(), 10);
  var keyword = ($('#searchInput').val() || '').trim().toLowerCase();

  var $allRows = $('#tableBody tr');
  var $dataRows = $allRows.filter(function(){ return !isFooterRow($(this)); });
  var $footerRows = $allRows.filter(function(){ return isFooterRow($(this)); });

  // reset
  $dataRows.hide();

  // rows yang match search
  var $matchRows = $dataRows.filter(function(){
    return $(this).text().toLowerCase().indexOf(keyword) > -1;
  });

  // tampilkan sesuai paging
  $matchRows.slice(0, perPage).show();

  // footer selalu tampil
  $footerRows.show();
}

$('#searchInput').on('keyup', function() {
  applyPaging();
});

$('#entriesPerPage').on('change', function() {
  applyPaging();
});

$(document).ready(function() {
  updateDeleteButton();
  applyPaging();
});
</script>
