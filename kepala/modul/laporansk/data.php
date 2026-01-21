<div class="page-inner">
  <div class="page-header">
    <h4 class="page-title"><i class="far fa-file-archive  mr-2"></i> Laporan Surat Keluar</h4>
  </div>
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body table-bordered">
          <div class="row">
            <div class="col-md-3">
              <div class="form-group">
                <label for="startDate">Dari Tanggal</label>
                <input name="startDate" type="date" class="form-control" id="startDate">
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label for="endDate">Sampai Tanggal</label>
                <input name="endDate" type="date" class="form-control" id="endDate">
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label for="filterTujuan">Tujuan</label>
                <select name="filterTujuan" class="form-control" id="filterTujuan">
                  <option value="">Semua</option>
                  <!-- Daftar tujuan yang tersedia -->
                  <?php
                  $tujuan_list = mysqli_query($conn, "SELECT DISTINCT tujuan FROM suratkeluar");
                  while ($tujuan = mysqli_fetch_assoc($tujuan_list)) {
                    echo "<option value='{$tujuan['tujuan']}'>{$tujuan['tujuan']}</option>";
                  }
                  ?>
                </select>
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label for="filterUnit">Unit Pengelolaan</label>
                <select name="filterUnit" class="form-control" id="filterUnit">
                  <option value="">Semua</option>
                  <!-- Daftar unit yang tersedia -->
                  <?php
                  $unit_list = mysqli_query($conn, "SELECT DISTINCT unit_pengelolaan FROM suratkeluar");
                  while ($unit = mysqli_fetch_assoc($unit_list)) {
                    echo "<option value='{$unit['unit_pengelolaan']}'>{$unit['unit_pengelolaan']}</option>";
                  }
                  ?>
                </select>
              </div>
            </div>
          </div>
          <div class="d-grid gap-2 d-md-flex justify-content-md-end mr-2 mt-2">
            <button class="btn btn-success btn-sm mr-4" onclick="filterReports()"><i class="fas fa-check mr-2"></i>Pilih</button>
            <button class="btn btn-primary btn-sm" id="cetakButton" style="display:none;" onclick="cetakLaporan()"><i class="fas fa-print mr-2"></i>Cetak</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="page-inner">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body table-bordered">
          <style>
            #basic-datatables {
              border-collapse: collapse;
              width: 100%;
              border-spacing: 0;
            }

            #basic-datatables th,
            #basic-datatables td {
              border: 1pt solid black;
              padding: 8px;
            }
            
            #reportData tr { /* Default: Hide all rows */
              display: none;
            }
          </style>
          <table id="basic-datatables" class="table table-bordered">
            <thead>
              <tr class="text-center">
                <th style="width: 10px;">No</th>
                <th>Nomor, <br> Tanggal Kirim</th>
                <th>Isi Singkat, <br> File</th>
                <th>Tujuan</th>
                <th>Unit Pengelolaan</th>
              </tr>
            </thead>
            <tbody id="reportData">
              <?php
              $no = 1;
              $suratm = mysqli_query($conn, "SELECT * FROM suratkeluar");
              foreach ($suratm as $g) { ?>
                <tr>
                  <td><?= $no++; ?>.</td>
                  <td style="vertical-align: middle;"><?= $g['no_surat'] ?>, <br> <?= $g['tanggal_kirim']; ?> </td>
                  <?php
                  $path_gambar = 'http://localhost/arsip-desa/petugas/modul/suratkeluar/uploads/' . $g['file'];
                  ?>
                  <td style="vertical-align: middle;">
                    <?= $g['isi_singkat']; ?>
                    <br>
                    <b>FILE :</b>
                    <?php
                    $file_extension = strtolower(pathinfo($g['file'], PATHINFO_EXTENSION));
                    $file_url = $path_gambar;

                    if (in_array($file_extension, ['jpg', 'jpeg', 'png', 'gif'])) {
                      echo '<a href="' . $file_url . '" data-lightbox="image-1" data-title="' . $g['file'] . '">' . $g['file'] . '</a>';
                    } elseif (in_array($file_extension, ['pdf'])) {
                      echo '<a href="' . $file_url . '" target="_blank">' . $g['file'] . ' (PDF)</a>';
                    } elseif (in_array($file_extension, ['doc', 'docx'])) {
                      echo '<a href="' . $file_url . '" target="_blank">' . $g['file'] . ' (Word Document)</a>';
                    } else {
                      echo $g['file'];
                    }
                    ?>
                  </td>
                  <td><?= $g['tujuan']; ?></td>
                  <td><?= $g['unit_pengelolaan']; ?></td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  function filterReports() {
    const startDate = new Date($('#startDate').val());
    const endDate = new Date($('#endDate').val());
    const filterTujuan = $('#filterTujuan').val().toLowerCase();
    const filterUnit = $('#filterUnit').val().toLowerCase();
    const rows = $('#reportData tr');

    let dataFound = false; // Check if any data matches the filter

    rows.each(function() {
      const row = $(this);
      const date = new Date(row.find('td:nth-child(2)').text().split(', ')[1]);
      const tujuan = row.find('td:nth-child(4)').text().toLowerCase();
      const unit = row.find('td:nth-child(5)').text().toLowerCase();

      const dateInRange = (!isNaN(startDate) && !isNaN(endDate)) ? (date >= startDate && date <= endDate) : true;
      const tujuanMatch = filterTujuan ? tujuan.includes(filterTujuan) : true;
      const unitMatch = filterUnit ? unit.includes(filterUnit) : true;

      if (dateInRange && tujuanMatch && unitMatch) {
        row.show();
        dataFound = true;
      } else {
        row.hide();
      }
    });

    if (dataFound) {
      $('#cetakButton').show(); // Show the "Cetak" button if data is found
    } else {
      $('#cetakButton').hide(); // Hide the "Cetak" button if no data is found
      Swal.fire({
        icon: 'error',
        title: 'Data Tidak Ditemukan',
        text: 'Tidak ada data yang sesuai dengan filter yang diterapkan.',
        confirmButtonText: 'OK'
      });
    }
  }

  function cetakLaporan() {
    const startDate = $('#startDate').val();
    const endDate = $('#endDate').val();
    const filterTujuan = $('#filterTujuan').val();
    const filterUnit = $('#filterUnit').val();

    window.location.href = `../petugas/modul/agenda/suratkeluar/cetak.php?startDate=${startDate}&endDate=${endDate}&filterTujuan=${filterTujuan}&filterUnit=${filterUnit}`;
  }
</script>
