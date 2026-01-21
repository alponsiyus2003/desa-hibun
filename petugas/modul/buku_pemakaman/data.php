<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../config/db.php'; // koneksi database

// Lokasi folder upload di filesystem
$uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/uploads/lampiran/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// ================= HAPUS MASSAL =================
if (isset($_POST['delete_selected']) && !empty($_POST['ids'])) {
    $ids = $_POST['ids']; // array ID
    foreach ($ids as $id) {
        $id = mysqli_real_escape_string($conn, $id);
        
        // Hapus file lampiran jika ada
        $qLampiran = mysqli_query($conn, "SELECT lampiran FROM buku_pemakaman WHERE id='$id'");
        $dLampiran = mysqli_fetch_assoc($qLampiran);
        if ($dLampiran && $dLampiran['lampiran'] && file_exists($uploadDir . $dLampiran['lampiran'])) {
            unlink($uploadDir . $dLampiran['lampiran']);
        }
        
        mysqli_query($conn, "DELETE FROM buku_pemakaman WHERE id='$id'");
    }
    echo "ok"; // agar ajax dapat respon
    exit;
}

// ================= TAMBAH DATA =================
if (isset($_POST['simpan'])) {
    $nama_tempat_pemakaman = mysqli_real_escape_string($conn, $_POST['nama_tempat_pemakaman']);
    $bulan = mysqli_real_escape_string($conn, $_POST['bulan']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $nik = mysqli_real_escape_string($conn, $_POST['nik']);
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $tempat_tanggal_meninggal = mysqli_real_escape_string($conn, $_POST['tempat_tanggal_meninggal']);
    $tanggal_pemakaman = mysqli_real_escape_string($conn, $_POST['tanggal_pemakaman']);
    $nama_pelapor = mysqli_real_escape_string($conn, $_POST['nama_pelapor']);
    $nik_pelapor = mysqli_real_escape_string($conn, $_POST['nik_pelapor']);
    $kontak_pelapor = mysqli_real_escape_string($conn, $_POST['kontak_pelapor']);

    // Ambil nama admin langsung dari session
    $dibuat_oleh = isset($_SESSION['admin_nama']) ? $_SESSION['admin_nama'] : 'Tidak diketahui';

    // Upload lampiran
    $lampiran = '';
    if (!empty($_FILES['lampiran']['name'])) {
        $lampiran = time() . '_' . basename($_FILES['lampiran']['name']);
        move_uploaded_file($_FILES['lampiran']['tmp_name'], $uploadDir . $lampiran);
    }

    // Simpan data
    $sql = "INSERT INTO buku_pemakaman 
    (nama_tempat_pemakaman, bulan, alamat, nik, nama_lengkap, tempat_tanggal_meninggal, tanggal_pemakaman, nama_pelapor, nik_pelapor, kontak_pelapor, dibuat_oleh, lampiran, dibuat_pada) 
    VALUES 
    ('$nama_tempat_pemakaman', '$bulan', '$alamat', '$nik', '$nama_lengkap', '$tempat_tanggal_meninggal', '$tanggal_pemakaman', '$nama_pelapor', '$nik_pelapor', '$kontak_pelapor', '$dibuat_oleh', '$lampiran', NOW())";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
            window.onload = function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Data berhasil disimpan!',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location='?page=buku-pemakaman';
                });
            }
        </script>";
    }
}

// ================= UPDATE DATA =================
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama_tempat_pemakaman = mysqli_real_escape_string($conn, $_POST['nama_tempat_pemakaman']);
    $bulan = mysqli_real_escape_string($conn, $_POST['bulan']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $nik = mysqli_real_escape_string($conn, $_POST['nik']);
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $tempat_tanggal_meninggal = mysqli_real_escape_string($conn, $_POST['tempat_tanggal_meninggal']);
    $tanggal_pemakaman = mysqli_real_escape_string($conn, $_POST['tanggal_pemakaman']);
    $nama_pelapor = mysqli_real_escape_string($conn, $_POST['nama_pelapor']);
    $nik_pelapor = mysqli_real_escape_string($conn, $_POST['nik_pelapor']);
    $kontak_pelapor = mysqli_real_escape_string($conn, $_POST['kontak_pelapor']);

    // Cek upload lampiran baru
    $lampiran_lama = $_POST['lampiran_lama'];
    $lampiran = $lampiran_lama;
    
    if (!empty($_FILES['lampiran']['name'])) {
        // Hapus file lama jika ada
        if ($lampiran_lama && file_exists($uploadDir . $lampiran_lama)) {
            unlink($uploadDir . $lampiran_lama);
        }
        // Upload file baru
        $lampiran = time() . '_' . basename($_FILES['lampiran']['name']);
        move_uploaded_file($_FILES['lampiran']['tmp_name'], $uploadDir . $lampiran);
    }

    $sql = "UPDATE buku_pemakaman SET
        nama_tempat_pemakaman='$nama_tempat_pemakaman',
        bulan='$bulan',
        alamat='$alamat',
        nik='$nik',
        nama_lengkap='$nama_lengkap',
        tempat_tanggal_meninggal='$tempat_tanggal_meninggal',
        tanggal_pemakaman='$tanggal_pemakaman',
        nama_pelapor='$nama_pelapor',
        nik_pelapor='$nik_pelapor',
        kontak_pelapor='$kontak_pelapor',
        lampiran='$lampiran'
        WHERE id='$id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
            window.onload = function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Data berhasil diupdate!',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location='?page=buku-pemakaman';
                });
            }
        </script>";
    }
}

// ================= HAPUS DATA =================
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    // Ambil data lampiran
    $qLampiran = mysqli_query($conn, "SELECT lampiran FROM buku_pemakaman WHERE id='$id'");
    $dLampiran = mysqli_fetch_assoc($qLampiran);
    if ($dLampiran && $dLampiran['lampiran'] && file_exists($uploadDir . $dLampiran['lampiran'])) {
        unlink($uploadDir . $dLampiran['lampiran']);
    }

    mysqli_query($conn, "DELETE FROM buku_pemakaman WHERE id='$id'");

    echo "<script>
        window.onload = function() {
            Swal.fire({
                icon: 'success',
                title: 'Terhapus',
                text: 'Data berhasil dihapus!',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location='?page=buku-pemakaman';
            });
        }
    </script>";
}
?>

<style>
/* Header Styling */
.bp-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    padding: 15px;
}

.bp-header h3 {
    margin: 0;
    padding-left: 5px;
}

.bp-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    align-items: center;
}

/* Table Controls (Show Entries & Search) - STICKY */
.table-controls-wrapper {
    position: sticky;
    top: 0;
    left: 0;
    background: white;
    z-index: 100;
    padding: 12px 15px;
    border-bottom: 1px solid #dee2e6;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}

.show-entries {
    display: flex;
    align-items: center;
    gap: 8px;
}

.search-box {
    display: flex;
    align-items: center;
    gap: 8px;
}

.search-box input {
    padding: 6px 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    width: 220px;
}

/* Table wrapper untuk scroll */
.table-wrapper {
    overflow-x: auto;
    position: relative;
}

.badge-count {
    background-color: white;
    color: #0e0d0dff;
    font-weight: bold;
    padding: 2px 8px;
    border-radius: 10px;
    margin-left: 5px;
    font-size: 12px;
}

#deleteSelected {
    display: none;
}

/* Desktop */
@media (min-width: 768px) {
    .bp-actions .btn {
        white-space: nowrap;
    }
    
    .btn-text {
        display: inline;
    }
}

/* Mobile */
@media (max-width: 767px) {
    .bp-header {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 12px;
    }
    
    .bp-header h3 {
        width: 100%;
        font-size: 1rem !important;
        text-align: left;
    }
    
    .bp-actions {
        width: 100%;
        justify-content: stretch;
    }
    
    .bp-actions .btn {
        flex: 1 1 calc(50% - 4px);
        min-width: 0;
        font-size: 0.75rem;
        padding: 8px 10px;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
    }
    
    /* Tombol Hapus Terpilih full width */
    #deleteSelected {
        flex: 1 1 100% !important;
        margin-bottom: 4px;
    }
    
    .btn-text {
        display: inline;
    }
    
    .btn i {
        margin-right: 4px;
    }
    
    /* Table Controls Mobile */
    .table-controls-wrapper {
        flex-direction: column;
        align-items: stretch;
        padding: 10px 12px;
    }
    
    .show-entries, .search-box {
        width: 100%;
        justify-content: space-between;
    }
    
    .search-box input {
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
                    <div class="bp-header">
                       <h3 class="h4 mb-0"><i class="fas fa-book mr-2"></i> Data Buku Pemakaman</h3>
                        
                        <div class="bp-actions">
                            <button class="btn btn-danger btn-sm" id="deleteSelected">
                                <i class="fa fa-trash"></i>
                                <span class="btn-text">Hapus Terpilih</span>
                                <span class="badge-count" id="badgeCount">0</span>
                            </button>
                            
                            <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambah">
                                <i class="fa fa-plus"></i>
                                <span class="btn-text">Tambah Data</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Body -->
                <div class="card-body table-bordered p-0">
                    <!-- Table Controls (Show Entries & Search) - STICKY -->
                    <div class="table-controls-wrapper">
                        <div class="show-entries">
                            <label class="mb-0">Show
                                <select id="entriesPerPage" class="form-control form-control-sm d-inline-block" style="width: auto;">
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
                    
                    <!-- Table Wrapper (hanya tabel yang scroll) -->
                    <div class="table-wrapper">
                        <table id="" class="table table-bordered mb-0" style="width:100%">
                            <thead>
                                <tr class="text-center text-white" style="background-color: #00114AFF;">
                                    <th><input type="checkbox" id="select_all"></th>
                                    <th>No</th>
                                    <th>Nama Tempat Pemakaman</th>
                                    <th>Bulan</th>
                                    <th>Alamat</th>
                                    <th>NIK</th>
                                    <th>Nama Lengkap</th>
                                    <th>Tempat, Tanggal Meninggal</th>
                                    <th>Tanggal Pemakaman</th>
                                    <th>Nama Pelapor</th>
                                    <th>NIK Pelapor</th>
                                    <th>Kontak Pelapor</th>
                                    <th>Dibuat Oleh</th>
                                    <th>Dibuat Pada</th>
                                    <th>Lampiran</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tableBody">
                                <?php
                                $no = 1;
                                $q = mysqli_query($conn, "SELECT * FROM buku_pemakaman ORDER BY id DESC");
                                while ($d = mysqli_fetch_assoc($q)) {
                                ?>
                                <tr class="text-center">
                                    <td><input type="checkbox" class="checkbox-item" value="<?= $d['id']; ?>"></td>
                                    <td><?= $no++; ?></td>
                                    <td class="text-left"><?= htmlspecialchars($d['nama_tempat_pemakaman']); ?></td>
                                    <td><?= htmlspecialchars($d['bulan']); ?></td>
                                    <td class="text-left"><?= htmlspecialchars($d['alamat']); ?></td>
                                    <td><?= htmlspecialchars($d['nik']); ?></td>
                                    <td class="text-left"><?= htmlspecialchars($d['nama_lengkap']); ?></td>
                                    <td><?= htmlspecialchars($d['tempat_tanggal_meninggal']); ?></td>
                                    <td><?= date('d-m-Y', strtotime($d['tanggal_pemakaman'])); ?></td>
                                    <td class="text-left"><?= htmlspecialchars($d['nama_pelapor']); ?></td>
                                    <td><?= htmlspecialchars($d['nik_pelapor']); ?></td>
                                    <td><?= htmlspecialchars($d['kontak_pelapor']); ?></td>
                                    <td><?= htmlspecialchars($d['dibuat_oleh']); ?></td>
                                    <td><?= date('d-m-Y H:i', strtotime($d['dibuat_pada'])); ?></td>
                                    <td>
                                        <?php if ($d['lampiran']) { ?>
                                            <a href='/uploads/lampiran/<?= $d['lampiran']; ?>' target='_blank' class="btn btn-info btn-sm">
                                                <i class="fa fa-file"></i> Lihat
                                            </a>
                                        <?php } else { ?>
                                            <span class="text-muted">-</span>
                                        <?php } ?>
                                    </td>
                                    <td class="text-nowrap">
                                        <button class="btn btn-warning btn-sm mr-1" data-toggle="modal" data-target="#modalEdit" 
                                            onclick="editData(
                                                <?= $d['id']; ?>, 
                                                '<?= htmlspecialchars($d['nama_tempat_pemakaman'], ENT_QUOTES); ?>', 
                                                '<?= htmlspecialchars($d['bulan'], ENT_QUOTES); ?>', 
                                                '<?= htmlspecialchars($d['alamat'], ENT_QUOTES); ?>', 
                                                '<?= htmlspecialchars($d['nik'], ENT_QUOTES); ?>', 
                                                '<?= htmlspecialchars($d['nama_lengkap'], ENT_QUOTES); ?>', 
                                                '<?= htmlspecialchars($d['tempat_tanggal_meninggal'], ENT_QUOTES); ?>', 
                                                '<?= $d['tanggal_pemakaman']; ?>', 
                                                '<?= htmlspecialchars($d['nama_pelapor'], ENT_QUOTES); ?>', 
                                                '<?= htmlspecialchars($d['nik_pelapor'], ENT_QUOTES); ?>', 
                                                '<?= htmlspecialchars($d['kontak_pelapor'], ENT_QUOTES); ?>',
                                                '<?= $d['lampiran']; ?>'
                                            )">
                                            <i class="fa fa-edit"></i>
                                        </button>
                                        <button class="btn btn-danger btn-sm" onclick="hapusData(<?= $d['id']; ?>)">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div><!-- /table-wrapper -->
                </div><!-- /card-body -->
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data Buku Pemakaman</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Tempat Pemakaman <span class="text-danger">*</span></label>
                        <input type="text" name="nama_tempat_pemakaman" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Bulan <span class="text-danger">*</span></label>
                        <input type="text" name="bulan" class="form-control" placeholder="Contoh: Januari 2025" required>
                    </div>
                    <div class="form-group">
                        <label>Alamat <span class="text-danger">*</span></label>
                        <input type="text" name="alamat" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>NIK <span class="text-danger">*</span></label>
                                <input type="text" name="nik" class="form-control" maxlength="16" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama_lengkap" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tempat, Tanggal Meninggal <span class="text-danger">*</span></label>
                                <input type="text" name="tempat_tanggal_meninggal" class="form-control" placeholder="Contoh: Jakarta, 15 Januari 2025" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Pemakaman <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_pemakaman" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Nama Pelapor <span class="text-danger">*</span></label>
                        <input type="text" name="nama_pelapor" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>NIK Pelapor <span class="text-danger">*</span></label>
                                <input type="text" name="nik_pelapor" class="form-control" maxlength="16" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama dan No. yang Bisa Dihubungi <span class="text-danger">*</span></label>
                                <input type="text" name="kontak_pelapor" class="form-control" placeholder="Contoh: Ahmad - 08123456789" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Lampiran</label>
                        <input type="file" name="lampiran" class="form-control">
                        <small class="form-text text-muted">Upload file pendukung (opsional)</small>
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
                    <h5 class="modal-title">Edit Data Buku Pemakaman</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <input type="hidden" name="lampiran_lama" id="edit_lampiran_lama">
                    
                    <div class="form-group">
                        <label>Nama Tempat Pemakaman <span class="text-danger">*</span></label>
                        <input type="text" name="nama_tempat_pemakaman" id="edit_nama_tempat_pemakaman" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Bulan <span class="text-danger">*</span></label>
                        <input type="text" name="bulan" id="edit_bulan" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Alamat <span class="text-danger">*</span></label>
                        <input type="text" name="alamat" id="edit_alamat" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>NIK <span class="text-danger">*</span></label>
                                <input type="text" name="nik" id="edit_nik" class="form-control" maxlength="16" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama_lengkap" id="edit_nama_lengkap" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tempat, Tanggal Meninggal <span class="text-danger">*</span></label>
                                <input type="text" name="tempat_tanggal_meninggal" id="edit_tempat_tanggal_meninggal" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Pemakaman <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_pemakaman" id="edit_tanggal_pemakaman" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Nama Pelapor <span class="text-danger">*</span></label>
                        <input type="text" name="nama_pelapor" id="edit_nama_pelapor" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>NIK Pelapor <span class="text-danger">*</span></label>
                                <input type="text" name="nik_pelapor" id="edit_nik_pelapor" class="form-control" maxlength="16" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama dan No. yang Bisa Dihubungi <span class="text-danger">*</span></label>
                                <input type="text" name="kontak_pelapor" id="edit_kontak_pelapor" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Lampiran</label>
                        <input type="file" name="lampiran" class="form-control">
                        <small class="form-text text-muted" id="edit_lampiran_info">File saat ini: <span id="current_file">-</span></small>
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

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
function editData(id, nama_tempat_pemakaman, bulan, alamat, nik, nama_lengkap, tempat_tanggal_meninggal, tanggal_pemakaman, nama_pelapor, nik_pelapor, kontak_pelapor, lampiran) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_nama_tempat_pemakaman').value = nama_tempat_pemakaman;
    document.getElementById('edit_bulan').value = bulan;
    document.getElementById('edit_alamat').value = alamat;
    document.getElementById('edit_nik').value = nik;
    document.getElementById('edit_nama_lengkap').value = nama_lengkap;
    document.getElementById('edit_tempat_tanggal_meninggal').value = tempat_tanggal_meninggal;
    document.getElementById('edit_tanggal_pemakaman').value = tanggal_pemakaman;
    document.getElementById('edit_nama_pelapor').value = nama_pelapor;
    document.getElementById('edit_nik_pelapor').value = nik_pelapor;
    document.getElementById('edit_kontak_pelapor').value = kontak_pelapor;
    document.getElementById('edit_lampiran_lama').value = lampiran;
    document.getElementById('current_file').textContent = lampiran ? lampiran : 'Tidak ada file';
}

function hapusData(id) {
    Swal.fire({
        title: 'Anda yakin akan menghapus data?',
        text: "Data yang dihapus tidak bisa dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location = '?page=buku-pemakaman&hapus=' + id;
        }
    });
}

// Fungsi untuk update tampilan tombol hapus
function updateDeleteButton() {
    var checkedCount = $('.checkbox-item:checked').length;
    
    if (checkedCount > 0) {
        $('#deleteSelected').show();
        $('#badgeCount').text(checkedCount);
    } else {
        $('#deleteSelected').hide();
    }
}

/* Pilih semua */
$('#select_all').click(function() {
    $('.checkbox-item').prop('checked', this.checked);
    updateDeleteButton();
});

/* Update button saat checkbox item di klik */
$(document).on('click', '.checkbox-item', function() {
    updateDeleteButton();
    
    // Update select_all status
    var totalItems = $('.checkbox-item').length;
    var checkedItems = $('.checkbox-item:checked').length;
    $('#select_all').prop('checked', totalItems === checkedItems);
});

/* Hapus massal */
$('#deleteSelected').click(function() {
    let selected = [];
    $('.checkbox-item:checked').each(function() {
        selected.push($(this).val());
    });
    
    if (selected.length === 0) {
        Swal.fire({
            icon:'warning', 
            title:'Oops', 
            text:'Tidak ada data yang dipilih!',
            confirmButtonText: 'OK'
        });
        return;
    }
    
    Swal.fire({
        title: 'Hapus Data Terpilih?',
        text: 'Anda yakin ingin menghapus ' + selected.length + ' data yang terpilih?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post('', {delete_selected: true, ids: selected}, function(resp) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: selected.length + ' data berhasil dihapus',
                    confirmButtonText: 'OK'
                }).then(() => {
                    location.reload();
                });
            });
        }
    });
});

/* ===== Show entries + Search ===== */
function applyPaging() {
    var perPage = parseInt($('#entriesPerPage').val(), 10);
    var keyword = ($('#searchInput').val() || '').trim().toLowerCase();
    
    var $allRows = $('#tableBody tr');
    
    // reset
    $allRows.hide();
    
    // rows yang match search
    var $matchRows = $allRows.filter(function(){
        return $(this).text().toLowerCase().indexOf(keyword) > -1;
    });
    
    // tampilkan sesuai paging
    $matchRows.slice(0, perPage).show();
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

</body>
</html>