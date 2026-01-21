<?php 
require_once __DIR__ . '/../../../config/app.php';
require_once ROOT_PATH . '/config/db_pdo.php';
?>

<style>
/* Supaya scroll tabel halus (hanya tabel yang geser) */
.dataTables_scrollBody{
  -webkit-overflow-scrolling: touch;
}
</style>

<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title"><i class="fas fa-users mr-2"></i> Pengaduan</h4>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <!-- Header dengan tombol hapus -->
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="h4 mb-0"><i class="fas fa-comments mr-2"></i> Data Pengaduan</h3>
                    <div>
                        <!-- Tombol hapus terpilih - HIDDEN by default -->
                        <button class="btn btn-danger btn-sm" id="deleteSelected" style="display:none;">
                            <i class="fa fa-trash"></i> Hapus Terpilih (<span id="selectedCount">0</span>)
                        </button>
                    </div>
                </div>

                <!-- Body -->
                <div class="card-body table-bordered">

                    <!-- HAPUS table-responsive agar Show & Search tidak ikut geser -->
                    <table id="basic-datatables" class="table table-bordered" style="width:100%">
                        <thead>
                            <tr class="text-center text-white" style="background-color: #00114AFF;">
                                <th style="width: 30px;"><input type="checkbox" id="select_all"></th>
                                <th style="width: 10px;">No</th>
                                <th>Nama</th>
                                <th>Nomor Telepon</th>
                                <th>RT</th>
                                <th>RW</th>
                                <th>Dusun</th>
                                <th>Kategori</th>
                                <th>Pengaduan</th>
                                <th>Lampiran</th>
                                <th>Komplain Pada</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT id, name, phone, rt, rw, dusun, category, 
                                           complaint_text AS complaint, 
                                           attachment_path,
                                           complaint_time
                                    FROM complaints 
                                    ORDER BY id DESC";

                            $no = 1;

                            try {
                                $stmt = $pdo->prepare($sql);
                                $stmt->execute();

                                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    $uploadDirWeb = 'complaint/';
                                    $attachmentDisplay = !empty($row["attachment_path"])
                                        ? '<a href="/desa-hibun/' . $uploadDirWeb . htmlspecialchars($row["attachment_path"]) . '" target="_blank">Lihat Lampiran</a>'
                                        : 'Tidak Ada';

                                    // Format waktu
                                    $complaintTime = !empty($row["complaint_time"]) 
                                        ? date("d M Y H:i", strtotime($row["complaint_time"])) 
                                        : '-';

                                    echo "<tr class='text-center'>
                                        <td><input type='checkbox' class='checkbox-item' value='" . $row["id"] . "'></td>
                                        <td>" . $no++ . "</td>
                                        <td>" . htmlspecialchars($row["name"]) . "</td>
                                        <td>" . htmlspecialchars($row["phone"]) . "</td>
                                        <td>" . htmlspecialchars($row["rt"]) . "</td>
                                        <td>" . htmlspecialchars($row["rw"]) . "</td>
                                        <td>" . htmlspecialchars($row["dusun"]) . "</td>
                                        <td>" . htmlspecialchars($row["category"]) . "</td>
                                        <td>" . htmlspecialchars(substr($row["complaint"], 0, 50)) . (strlen($row["complaint"]) > 50 ? '...' : '') . "</td>
                                        <td>" . $attachmentDisplay . "</td>
                                        <td>" . $complaintTime . "</td>
                                        <td class='text-center text-nowrap'>
                                            <button type='button' class='btn btn-danger btn-sm' onclick='hapusData(" . $row["id"] . ")'>
                                                <i class='fas fa-trash-alt'></i>
                                            </button>
                                        </td>
                                    </tr>";
                                }
                            } catch (PDOException $e) {
                                error_log("Error fetching data from complaints: " . $e->getMessage());
                                echo "<tr><td colspan='12' class='text-danger'>Terjadi kesalahan: " . htmlspecialchars($e->getMessage()) . "</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// INIT DATATABLES: agar Show & Search tidak ikut geser saat scroll tabel (scrollX)
$(document).ready(function () {
  if ($('#basic-datatables').length && !$.fn.DataTable.isDataTable('#basic-datatables')) {
    $('#basic-datatables').DataTable({
      scrollX: true,
      autoWidth: false
    });
  }
});

// Update counter checkbox terpilih DAN show/hide tombol
function updateSelectedCount() {
    const count = document.querySelectorAll('.checkbox-item:checked').length;
    document.getElementById('selectedCount').textContent = count;

    const btnHapus = document.getElementById('deleteSelected');
    btnHapus.style.display = (count > 0) ? 'inline-block' : 'none';
}

// Pilih semua checkbox
document.getElementById('select_all').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.checkbox-item');
    checkboxes.forEach(checkbox => checkbox.checked = this.checked);
    updateSelectedCount();
});

// Update counter saat checkbox individual diubah
document.querySelectorAll('.checkbox-item').forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        const allCheckboxes = document.querySelectorAll('.checkbox-item');
        const checkedCheckboxes = document.querySelectorAll('.checkbox-item:checked');
        document.getElementById('select_all').checked = allCheckboxes.length === checkedCheckboxes.length;
        updateSelectedCount();
    });
});

// Hapus data terpilih (massal)
document.getElementById('deleteSelected').addEventListener('click', function() {
    const selected = [];
    document.querySelectorAll('.checkbox-item:checked').forEach(checkbox => selected.push(checkbox.value));

    if (selected.length === 0) {
        Swal.fire({ icon: 'warning', title: 'Oops', text: 'Tidak ada data yang dipilih!' });
        return;
    }

    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: selected.length + ' data akan dihapus beserta lampirannya!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('modul/pengaduan/del_multiple.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ ids: selected })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.deleted + ' data berhasil dihapus!',
                    }).then(() => location.reload());
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Gagal menghapus data: ' + (data.error || 'Tidak diketahui')
                    });
                }
            })
            .catch(error => {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan: ' + error.message });
            });
        }
    });
});

// Hapus data single
function hapusData(id) {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: 'Data ini akan dihapus beserta lampirannya!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('modul/pengaduan/del.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ id: id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({ icon: 'success', title: 'Sukses', text: 'Data berhasil dihapus!' })
                      .then(() => window.location.reload());
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal menghapus data: ' + (data.error || 'Tidak diketahui') });
                }
            })
            .catch(error => {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan: ' + error.message });
            });
        }
    });
}
</script>
