<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../config/db.php';

// ==================== SIMPAN DATA ====================
if (isset($_POST['save'])) {
  $tahun = mysqli_real_escape_string($conn, $_POST['tahun']);
  $pendapatan = floatval($_POST['pendapatan']);
  $pembiayaan = floatval($_POST['pembiayaan']);
  $dana_desa = floatval($_POST['dana_desa']);
  $alokasi_dana_desa = floatval($_POST['alokasi_dana_desa']);
  $bhprd = floatval($_POST['bhprd']);
  $total_pendapatan = $pendapatan + $pembiayaan;
  $total_belanja = $dana_desa + $alokasi_dana_desa + $bhprd;

  $dibuat_oleh = mysqli_real_escape_string($conn, $_SESSION['admin_nama'] ?? 'Admin');

  $lampiran = '';
  if (!empty($_FILES['file_lampiran']['name'])) {
    $file_name = $_FILES['file_lampiran']['name'];
    $file_tmp = $_FILES['file_lampiran']['tmp_name'];
    $lampiran = time() . '_' . basename($file_name);

    if (!is_dir('../uploads/apbdesa/')) {
      mkdir('../uploads/apbdesa/', 0777, true);
    }
    move_uploaded_file($file_tmp, '../uploads/apbdesa/' . $lampiran);
  }

  $query = "INSERT INTO apbdesa
    (tahun, pendapatan, pembiayaan, total_pendapatan, dana_desa, alokasi_dana_desa, bhprd, total_belanja, lampiran, dibuat_oleh, dibuat_pada, update_pada)
    VALUES
    ('$tahun', $pendapatan, $pembiayaan, $total_pendapatan, $dana_desa, $alokasi_dana_desa, $bhprd, $total_belanja, ".($lampiran ? "'$lampiran'" : "NULL").", '$dibuat_oleh', NOW(), NOW())";

  $result = mysqli_query($conn, $query);

  if ($result) {
    echo "<script>
      Swal.fire({icon:'success',title:'Berhasil!',text:'Data berhasil disimpan.'})
      .then(()=>{window.location='?page=apbdesa';});
    </script>";
  } else {
    echo "<script>
      Swal.fire({icon:'error',title:'Gagal!',text:'Error: ".mysqli_error($conn)."'});
    </script>";
  }
}

// ==================== UPDATE DATA ====================
if (isset($_POST['update'])) {
  $id = mysqli_real_escape_string($conn, $_POST['id_apbdesa']);
  $tahun = mysqli_real_escape_string($conn, $_POST['tahun']);
  $pendapatan = floatval($_POST['pendapatan']);
  $pembiayaan = floatval($_POST['pembiayaan']);
  $dana_desa = floatval($_POST['dana_desa']);
  $alokasi_dana_desa = floatval($_POST['alokasi_dana_desa']);
  $bhprd = floatval($_POST['bhprd']);
  $total_pendapatan = $pendapatan + $pembiayaan;
  $total_belanja = $dana_desa + $alokasi_dana_desa + $bhprd;

  $lampiran_sql = "";
  if (!empty($_FILES['file_lampiran']['name'])) {
    $get_old = mysqli_query($conn, "SELECT lampiran FROM apbdesa WHERE id_apbdesa='$id'");
    $old_data = mysqli_fetch_assoc($get_old);
    if ($old_data && !empty($old_data['lampiran'])) {
      @unlink('../uploads/apbdesa/' . $old_data['lampiran']);
    }

    $file_name = $_FILES['file_lampiran']['name'];
    $file_tmp = $_FILES['file_lampiran']['tmp_name'];
    $lampiran = time() . '_' . basename($file_name);

    if (!is_dir('../uploads/apbdesa/')) {
      mkdir('../uploads/apbdesa/', 0777, true);
    }
    move_uploaded_file($file_tmp, '../uploads/apbdesa/' . $lampiran);
    $lampiran_sql = ", lampiran='$lampiran'";
  }

  $query = "UPDATE apbdesa SET
    tahun='$tahun',
    pendapatan=$pendapatan,
    pembiayaan=$pembiayaan,
    total_pendapatan=$total_pendapatan,
    dana_desa=$dana_desa,
    alokasi_dana_desa=$alokasi_dana_desa,
    bhprd=$bhprd,
    total_belanja=$total_belanja
    $lampiran_sql,
    update_pada=NOW()
    WHERE id_apbdesa='$id'";

  $result = mysqli_query($conn, $query);

  if ($result) {
    echo "<script>
      Swal.fire({icon:'success',title:'Berhasil!',text:'Data berhasil diupdate.'})
      .then(()=>{window.location='?page=apbdesa';});
    </script>";
  } else {
    echo "<script>
      Swal.fire({icon:'error',title:'Gagal!',text:'Error: ".mysqli_error($conn)."'});
    </script>";
  }
}

// ==================== HAPUS SATUAN ====================
if (isset($_POST['delete'])) {
  $id = mysqli_real_escape_string($conn, $_POST['id_apbdesa']);
  $get = mysqli_query($conn, "SELECT lampiran FROM apbdesa WHERE id_apbdesa='$id'");
  $data = mysqli_fetch_assoc($get);
  if ($data && !empty($data['lampiran'])) {
    @unlink('../uploads/apbdesa/' . $data['lampiran']);
  }

  mysqli_query($conn, "DELETE FROM apbdesa WHERE id_apbdesa='$id'");
  echo "<script>
    Swal.fire({icon:'success',title:'Dihapus!',text:'Data berhasil dihapus.'})
    .then(()=>{window.location='?page=apbdesa';});
  </script>";
}

// ==================== HAPUS MASSAL ====================
if (isset($_POST['delete_selected']) && !empty($_POST['ids'])) {
    $ids = $_POST['ids'];
    foreach ($ids as $id) {
        $id = mysqli_real_escape_string($conn, $id);

        $cek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT lampiran FROM apbdesa WHERE id_apbdesa='$id'"));
        if (!empty($cek['lampiran']) && file_exists('../uploads/apbdesa/'.$cek['lampiran'])) {
            unlink('../uploads/apbdesa/'.$cek['lampiran']);
        }

        mysqli_query($conn, "DELETE FROM apbdesa WHERE id_apbdesa='$id'");
    }
    echo "ok";
    exit;
}
?>

<style>
  .apb-header{
    display:flex;
    align-items:center;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:10px;
  }
  .apb-header h4{ margin:0; font-weight:600; }
  .apb-actions{
    margin-left:auto;
    display:flex;
    gap:8px;
    flex-wrap:wrap;
    justify-content:flex-end;
  }
  .table td, .table th { font-size: 13px; vertical-align: middle; }

  /* DataTables scrollX: supaya scroll halus */
  .dataTables_scrollBody{
    -webkit-overflow-scrolling: touch;
  }
</style>

<div class="page-inner p-3">
  <div class="card">
    <div class="card-header table-bordered">
      <div class="apb-header">
        <h4><i class="fas fa-chart-bar mr-2"></i> Data APBDesa</h4>

        <div class="apb-actions">
          <button class="btn btn-danger btn-sm" id="deleteSelected" style="display:none;">
            <i class="fas fa-trash"></i> Hapus Terpilih (<span id="selectedCount">0</span>)
          </button>

          <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#tambahModal">
            <i class="fa fa-plus"></i> Tambah APBDesa
          </button>
        </div>
      </div>
    </div>

    <div class="card-body table-bordered">
      <!-- JANGAN pakai table-responsive, biar Show/Search tidak ikut geser -->
      <table id="apbdesa-datatables" class="table table-bordered table-striped table-hover" style="width:100%">
        <thead class="text-center text-white" style="background-color:#00114AFF;">
          <tr>
            <th><input type="checkbox" id="select_all"></th>
            <th>No</th>
            <th>Tahun</th>
            <th>Pendapatan</th>
            <th>Pembiayaan</th>
            <th>Total Pendapatan</th>
            <th>Dana Desa</th>
            <th>Alokasi Dana Desa</th>
            <th>BHPRD</th>
            <th>Total Belanja</th>
            <th>Lampiran</th>
            <th>Dibuat Oleh</th>
            <th>Dibuat Pada</th>
            <th>Update Terakhir</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          $query = mysqli_query($conn, "SELECT * FROM apbdesa ORDER BY tahun DESC");
          while ($row = mysqli_fetch_assoc($query)) {
            $lamp = htmlspecialchars($row['lampiran'] ?? '');
            echo "<tr class='text-center'>
              <td><input type='checkbox' class='checkbox-item' value='{$row['id_apbdesa']}'></td>
              <td>{$no}</td>
              <td>{$row['tahun']}</td>
              <td class='text-right'>".number_format($row['pendapatan'],2,',','.')."</td>
              <td class='text-right'>".number_format($row['pembiayaan'],2,',','.')."</td>
              <td class='text-right'><b>".number_format($row['total_pendapatan'],2,',','.')."</b></td>
              <td class='text-right'>".number_format($row['dana_desa'],2,',','.')."</td>
              <td class='text-right'>".number_format($row['alokasi_dana_desa'],2,',','.')."</td>
              <td class='text-right'>".number_format($row['bhprd'],2,',','.')."</td>
              <td class='text-right'><b>".number_format($row['total_belanja'],2,',','.')."</b></td>
              <td>";
                if (!empty($row['lampiran'])) {
                  echo "<a href='../uploads/apbdesa/{$row['lampiran']}' target='_blank' class='btn btn-sm btn-info'>
                    <i class='fa fa-eye'></i></a>";
                } else { echo "-"; }
            echo "</td>
              <td>".htmlspecialchars($row['dibuat_oleh'] ?? '-')."</td>
              <td>".(!empty($row['dibuat_pada']) ? date('d-m-Y H:i', strtotime($row['dibuat_pada'])) : '-')."</td>
              <td>".(!empty($row['update_pada']) ? date('d-m-Y H:i', strtotime($row['update_pada'])) : '-')."</td>
              <td class='text-nowrap'>
                <button class='btn btn-sm btn-warning' onclick='editData({$row['id_apbdesa']}, \"{$row['tahun']}\", {$row['pendapatan']}, {$row['pembiayaan']}, {$row['dana_desa']}, {$row['alokasi_dana_desa']}, {$row['bhprd']}, \"{$lamp}\")'><i class='fas fa-edit'></i></button>
                <button class='btn btn-sm btn-danger' onclick='confirmDelete({$row['id_apbdesa']})'><i class='fas fa-trash'></i></button>
              </td>
            </tr>";
            $no++;
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST" enctype="multipart/form-data">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title"><i class="fa fa-plus"></i> Tambah Data APBDesa</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Tahun <span class="text-danger">*</span></label>
            <input type="number" name="tahun" class="form-control" required>
          </div>

          <div class="row">
            <div class="col-md-6">
              <h6 class="text-primary"><b>Pendapatan</b></h6>
              <div class="form-group">
                <label>Pendapatan</label>
                <input type="number" id="pendapatan" name="pendapatan" class="form-control" step="0.01" value="0">
              </div>
              <div class="form-group">
                <label>Pembiayaan</label>
                <input type="number" id="pembiayaan" name="pembiayaan" class="form-control" step="0.01" value="0">
              </div>
              <div class="form-group">
                <label><b>Total Pendapatan</b></label>
                <input type="text" id="total_pendapatan_display" class="form-control bg-light" readonly>
              </div>
            </div>

            <div class="col-md-6">
              <h6 class="text-danger"><b>Belanja</b></h6>
              <div class="form-group">
                <label>Dana Desa</label>
                <input type="number" id="dana_desa" name="dana_desa" class="form-control" step="0.01" value="0">
              </div>
              <div class="form-group">
                <label>Alokasi Dana Desa</label>
                <input type="number" id="alokasi_dana_desa" name="alokasi_dana_desa" class="form-control" step="0.01" value="0">
              </div>
              <div class="form-group">
                <label>BHPRD</label>
                <input type="number" id="bhprd" name="bhprd" class="form-control" step="0.01" value="0">
              </div>
              <div class="form-group">
                <label><b>Total Belanja</b></label>
                <input type="text" id="total_belanja_display" class="form-control bg-light" readonly>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label>Lampiran (PDF/Excel/Word)</label>
            <input type="file" name="file_lampiran" class="form-control-file">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" name="save" class="btn btn-success"><i class="fa fa-save"></i> Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST" enctype="multipart/form-data">
        <div class="modal-header bg-warning text-white">
          <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Data APBDesa</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id_apbdesa" id="edit_id">

          <div class="form-group">
            <label>Tahun <span class="text-danger">*</span></label>
            <input type="number" name="tahun" id="edit_tahun" class="form-control" required>
          </div>

          <div class="row">
            <div class="col-md-6">
              <h6 class="text-primary"><b>Pendapatan</b></h6>
              <div class="form-group">
                <label>Pendapatan</label>
                <input type="number" id="edit_pendapatan" name="pendapatan" class="form-control" step="0.01">
              </div>
              <div class="form-group">
                <label>Pembiayaan</label>
                <input type="number" id="edit_pembiayaan" name="pembiayaan" class="form-control" step="0.01">
              </div>
              <div class="form-group">
                <label><b>Total Pendapatan</b></label>
                <input type="text" id="edit_total_pendapatan_display" class="form-control bg-light" readonly>
              </div>
            </div>

            <div class="col-md-6">
              <h6 class="text-danger"><b>Belanja</b></h6>
              <div class="form-group">
                <label>Dana Desa</label>
                <input type="number" id="edit_dana_desa" name="dana_desa" class="form-control" step="0.01">
              </div>
              <div class="form-group">
                <label>Alokasi Dana Desa</label>
                <input type="number" id="edit_alokasi_dana_desa" name="alokasi_dana_desa" class="form-control" step="0.01">
              </div>
              <div class="form-group">
                <label>BHPRD</label>
                <input type="number" id="edit_bhprd" name="bhprd" class="form-control" step="0.01">
              </div>
              <div class="form-group">
                <label><b>Total Belanja</b></label>
                <input type="text" id="edit_total_belanja_display" class="form-control bg-light" readonly>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label>Ganti Lampiran (opsional)</label>
            <input type="file" name="file_lampiran" class="form-control-file">
            <small class="text-muted" id="edit_lampiran_info"></small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" name="update" class="btn btn-warning"><i class="fa fa-save"></i> Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Form Hidden Delete -->
<form id="deleteForm" method="POST" style="display:none;">
  <input type="hidden" name="id_apbdesa" id="delete_id">
  <input type="hidden" name="delete" value="1">
</form>

<script>
$(document).ready(function() {
  // INIT DATATABLES KHUSUS APBDesa: scrollX supaya kontrol (Show/Search) tidak ikut geser
  if ($('#apbdesa-datatables').length && !$.fn.DataTable.isDataTable('#apbdesa-datatables')) {
    $('#apbdesa-datatables').DataTable({
      scrollX: true,
      autoWidth: false
    });
  }
});

// ================== Checkbox Bulk Action ==================
$('#select_all').on('click', function(){
  $('.checkbox-item').prop('checked', this.checked);
  updateSelectedCount();
});

$(document).on('change', '.checkbox-item', function(){
  updateSelectedCount();
  if(!this.checked) $('#select_all').prop('checked', false);
  if($('.checkbox-item:checked').length === $('.checkbox-item').length){
    $('#select_all').prop('checked', true);
  }
});

function updateSelectedCount(){
  let count = $('.checkbox-item:checked').length;
  $('#selectedCount').text(count);
  if(count > 0){
    $('#deleteSelected').show();
  } else {
    $('#deleteSelected').hide();
  }
}

$('#deleteSelected').click(function(){
  let selected = [];
  $('.checkbox-item:checked').each(function(){
    selected.push($(this).val());
  });

  if(selected.length === 0) return;

  Swal.fire({
    title: 'Hapus data terpilih?',
    text: 'Data yang dipilih akan dihapus permanen!',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Ya, hapus!',
    cancelButtonText: 'Batal'
  }).then((result)=>{
    if(result.isConfirmed){
      $.post('?page=apbdesa', {delete_selected: true, ids: selected}, function(resp){
        if(resp === 'ok'){
          Swal.fire('Berhasil!','Data terpilih dihapus.','success')
          .then(()=>location.reload());
        }
      });
    }
  });
});

// ================== Edit Data ==================
function editData(id, tahun, pendapatan, pembiayaan, dana_desa, alokasi_dana_desa, bhprd, lampiran){
  $('#edit_id').val(id);
  $('#edit_tahun').val(tahun);
  $('#edit_pendapatan').val(pendapatan);
  $('#edit_pembiayaan').val(pembiayaan);
  $('#edit_dana_desa').val(dana_desa);
  $('#edit_alokasi_dana_desa').val(alokasi_dana_desa);
  $('#edit_bhprd').val(bhprd);

  if(lampiran){
    $('#edit_lampiran_info').html('<i class="fa fa-file"></i> File saat ini: ' + lampiran);
  } else {
    $('#edit_lampiran_info').html('');
  }

  hitungTotalEdit();
  $('#editModal').modal('show');
}

// ================== Confirm Delete ==================
function confirmDelete(id){
  Swal.fire({
    title: 'Yakin hapus data ini?',
    text: 'Data yang dihapus tidak dapat dikembalikan!',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Ya, hapus!',
    cancelButtonText: 'Batal'
  }).then((result)=>{
    if(result.isConfirmed){
      $('#delete_id').val(id);
      $('#deleteForm').submit();
    }
  });
}

// ================== Hitung Total ==================
function hitungTotal() {
  const get = id => parseFloat(document.getElementById(id)?.value) || 0;
  const total_pendapatan = get('pendapatan') + get('pembiayaan');
  const total_belanja = get('dana_desa') + get('alokasi_dana_desa') + get('bhprd');
  document.getElementById('total_pendapatan_display').value = total_pendapatan.toLocaleString('id-ID', {minimumFractionDigits: 2});
  document.getElementById('total_belanja_display').value = total_belanja.toLocaleString('id-ID', {minimumFractionDigits: 2});
}

function hitungTotalEdit() {
  const get = id => parseFloat(document.getElementById('edit_' + id)?.value) || 0;
  const total_pendapatan = get('pendapatan') + get('pembiayaan');
  const total_belanja = get('dana_desa') + get('alokasi_dana_desa') + get('bhprd');
  document.getElementById('edit_total_pendapatan_display').value = total_pendapatan.toLocaleString('id-ID', {minimumFractionDigits: 2});
  document.getElementById('edit_total_belanja_display').value = total_belanja.toLocaleString('id-ID', {minimumFractionDigits: 2});
}

['pendapatan', 'pembiayaan', 'dana_desa', 'alokasi_dana_desa', 'bhprd'].forEach(id => {
  const elem = document.getElementById(id);
  if(elem) elem.addEventListener('input', hitungTotal);

  const editElem = document.getElementById('edit_' + id);
  if(editElem) editElem.addEventListener('input', hitungTotalEdit);
});

$('#tambahModal').on('shown.bs.modal', hitungTotal);
</script>
