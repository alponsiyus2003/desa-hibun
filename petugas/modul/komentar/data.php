<?php 
include '../config/db.php';

if (session_status() == PHP_SESSION_NONE) {
  session_start();
}

// ==================== HAPUS MASSAL ====================
if (isset($_POST['delete_selected']) && !empty($_POST['ids'])) {
    $ids = $_POST['ids']; // array ID
    foreach ($ids as $id) {
        $id = mysqli_real_escape_string($conn, $id);
        mysqli_query($conn, "DELETE FROM komentar WHERE id='$id'");
    }
    echo "ok";
    exit;
}

// ==================== HAPUS SINGLE ====================
if (isset($_POST['delete'])) {
  $id = mysqli_real_escape_string($conn, $_POST['id']);
  $query = "DELETE FROM komentar WHERE id='$id'";
  $result = mysqli_query($conn, $query);
  
  if ($result) {
    echo "<script>
      Swal.fire({ title: 'Berhasil!', text: 'Komentar dihapus.', icon: 'success' })
      .then(() => { window.location = '?page=komentar'; });
    </script>";
  } else {
    echo "<script>
      Swal.fire({ title: 'Gagal!', text: 'Komentar gagal dihapus.', icon: 'error' });
    </script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10/dist/sweetalert2.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

  <style>
    /* ===== Header mirip Pengguna/Struktur ===== */
    .page-headbar{
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:10px;
      flex-wrap:wrap;
      margin: 8px 0 12px 0;
    }
    .page-headbar .page-title{
      margin:0;
      font-weight:600;
      font-size:18px;
    }
    .page-actions{
      display:flex;
      gap:8px;
      align-items:center;
      justify-content:flex-end;
      flex-wrap:wrap;
      margin-left:auto;
    }
    #deleteSelected{ display:none; }

    /* DataTables scroll halus (tabel saja yang geser) */
    .dataTables_scrollBody{
      -webkit-overflow-scrolling: touch;
    }

    /* Desktop: pastikan kontrol datatable tidak ikut ketutup */
    @media (min-width: 768px) {
      .dataTables_wrapper .dataTables_length,
      .dataTables_wrapper .dataTables_filter {
        position: relative;
        z-index: 10;
      }
    }

    /* ===== Mobile: rapikan jarak judul dari header ===== */
    @media (max-width: 767.98px){
      .page-inner{
        padding-top: 35px; /* jangan terlalu jauh, jangan terlalu dekat */
      }
      .page-headbar{
        flex-wrap:nowrap;
      }
      .page-headbar .page-title{
        font-size:16px;
        white-space:nowrap;
      }
      .page-actions .btn{
        padding: 6px 10px;
        font-size: 12px;
        white-space: nowrap;
      }
    }

    /* Mobile: Show/Search full width rapih */
    @media (max-width: 575.98px) {
      div.dataTables_wrapper div.dataTables_length,
      div.dataTables_wrapper div.dataTables_filter {
        float: none !important;
        text-align: left !important;
        width: 100% !important;
      }
      div.dataTables_wrapper div.dataTables_filter { margin-top: 8px; }
      div.dataTables_wrapper div.dataTables_filter input {
        width: 100% !important;
        margin-left: 0 !important;
      }
      div.dataTables_wrapper div.dataTables_length select{
        width: 100% !important;
      }
    }
  </style>
</head>

<body>
  <div class="page-inner p-4">

    <!-- Header: Judul kiri, tombol kanan (mirip pengguna/struktur) -->
    <div class="page-headbar">
      <h4 class="page-title"><i class="fas fa-comments mr-2"></i> Komentar Berita</h4>

      <div class="page-actions">
        <button class="btn btn-danger btn-sm" id="deleteSelected">
          <i class="fas fa-trash mr-1"></i>
          Hapus Terpilih (<span id="selectedCount">0</span>)
        </button>
      </div>
    </div>

    <!-- Body -->
    <div class="card">
      <div class="card-body table-bordered">

        <!-- PENTING: HAPUS table-responsive agar Show/Search tidak ikut geser -->
        <table id="basic-datatables" class="table table-bordered" style="width:100%">
          <thead>
            <tr class="text-center text-white" style="background-color: #00114AFF;">
              <th style="width:30px;"><input type="checkbox" id="select_all"></th>
              <th style="width:60px;">No</th>
              <th>Nama</th>
              <th>Komentar</th>
              <th>Lokasi</th>
              <th style="width:90px;">ID Berita</th>
              <th style="width:150px;">Tanggal</th>
              <th style="width:90px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            $komentar = mysqli_query($conn, "SELECT * FROM komentar ORDER BY created_at DESC");
            foreach ($komentar as $k) { ?>
              <tr>
                <td class="text-center"><input type="checkbox" class="checkbox-item" value="<?= $k['id']; ?>"></td>
                <td class="text-center"><?= $no++; ?>.</td>
                <td><?= htmlspecialchars($k['nama']); ?></td>
                <td><?= nl2br(htmlspecialchars($k['isi'])); ?></td>
                <td><?= htmlspecialchars($k['lokasi']); ?></td>
                <td class="text-center"><?= htmlspecialchars($k['berita_id']); ?></td>
                <td><?= date('d-m-Y H:i', strtotime($k['created_at'])); ?></td>
                <td class="text-center text-nowrap">
                  <a href="#" class="btn btn-danger btn-sm" onclick="confirmDelete(<?= $k['id'] ?>)">
                    <i class="fas fa-trash-alt"></i>
                  </a>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>

      </div>
    </div>
  </div>

  <!-- JS: URUTAN WAJIB -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

  <script>
    // Init DataTables: scrollX agar yang geser hanya tabel (Show/Search tidak ikut geser)
    $(document).ready(function() {
      if ($('#basic-datatables').length && !$.fn.DataTable.isDataTable('#basic-datatables')) {
        $('#basic-datatables').DataTable({
          scrollX: true,
          autoWidth: false,
          columnDefs: [
            { targets: [0, 7], orderable: false }
          ]
        });
      }
    });

    // Hapus single
    function confirmDelete(id) {
      Swal.fire({
        title: 'Hapus komentar ini?',
        text: "Tindakan ini tidak dapat dibatalkan.",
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
          form.action = '?page=komentar';

          const idInput = document.createElement('input');
          idInput.type = 'hidden';
          idInput.name = 'id';
          idInput.value = id;

          const deleteInput = document.createElement('input');
          deleteInput.type = 'hidden';
          deleteInput.name = 'delete';
          deleteInput.value = '1';

          form.appendChild(idInput);
          form.appendChild(deleteInput);
          document.body.appendChild(form);
          form.submit();
        }
      })
    }

    // Pilih semua
    $(document).on('change', '#select_all', function() {
      $('.checkbox-item').prop('checked', this.checked);
      updateSelectedCount();
    });

    // Checkbox item
    $(document).on('change', '.checkbox-item', function() {
      updateSelectedCount();

      if (!this.checked) $('#select_all').prop('checked', false);
      if ($('.checkbox-item:checked').length === $('.checkbox-item').length) $('#select_all').prop('checked', true);
    });

    // Update counter + show/hide tombol
    function updateSelectedCount() {
      let count = $('.checkbox-item:checked').length;
      $('#selectedCount').text(count);

      if (count > 0) $('#deleteSelected').show();
      else $('#deleteSelected').hide();
    }

    // Hapus massal
    $(document).on('click', '#deleteSelected', function() {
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
        text: 'Anda yakin ingin menghapus ' + selected.length + ' komentar ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          $.post('?page=komentar', {delete_selected: true, ids: selected}, function(resp) {
            Swal.fire({
              icon: 'success',
              title: 'Berhasil!',
              text: selected.length + ' komentar berhasil dihapus.'
            }).then(() => location.reload());
          });
        }
      });
    });
  </script>
</body>
</html>
