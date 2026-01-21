<div class="page-inner">
  <div class="page-header">
    <h4 class="page-title"><i class="far fa-file-archive mr-2"></i> Laporan Surat Masuk</h4>
  </div>
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body table-bordered">
          <div class="row">
            <!-- Filter Form -->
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
            <div class="col-md-2">
              <div class="form-group">
                <label for="filterInstansi">Instansi Pengirim</label>
                <select name="filterInstansi" class="form-control" id="filterInstansi">
                  <option value="">Semua</option>
                  <?php
                  $instansi_list = mysqli_query($conn, "SELECT DISTINCT instansi_pengiriman FROM suratmasuk");
                  while ($instansi = mysqli_fetch_assoc($instansi_list)) {
                    echo "<option value='{$instansi['instansi_pengiriman']}'>{$instansi['instansi_pengiriman']}</option>";
                  }
                  ?>
                </select>
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group">
                <label for="filterUnit">Unit Pengelolaan</label>
                <select name="filterUnit" class="form-control" id="filterUnit">
                  <option value="">Semua</option>
                  <?php
                  $unit_list = mysqli_query($conn, "SELECT DISTINCT unit_pengelolaan FROM suratmasuk");
                  while ($unit = mysqli_fetch_assoc($unit_list)) {
                    echo "<option value='{$unit['unit_pengelolaan']}'>{$unit['unit_pengelolaan']}</option>";
                  }
                  ?>
                </select>
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group">
                <label for="filterAtasNama">Atas Nama</label>
                <select name="filterAtasNama" class="form-control" id="filterAtasNama">
                  <option value="">Semua</option>
                  <?php
                  $atasnama_list = mysqli_query($conn, "SELECT DISTINCT atas_nama FROM suratmasuk");
                  while ($atasnama = mysqli_fetch_assoc($atasnama_list)) {
                    echo "<option value='{$atasnama['atas_nama']}'>{$atasnama['atas_nama']}</option>";
                  }
                  ?>
                </select>
              </div>
            </div>
          </div>
          <div class="d-grid gap-2 d-md-flex justify-content-md-end mr-2 mt-2">
            <button class="btn btn-success btn-sm mr-4" onclick="filterReports()"><i class="fas fa-check mr-2"></i>Pilih</button>
            <button id="printButton" class="btn btn-primary btn-sm" onclick="printFilteredData()" style="display: none;"><i class="fas fa-print mr-2"></i>Cetak</button>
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
          </style>
          <table id="basic-datatables" class="table table-bordered">
            <thead>
              <tr class="text-center">
                <th style="width: 10px;">No</th>
                <th>Nomor, <br> Tanggal Surat</th>
                <th>Isi Singkat, <br> File</th>
                <th>Instansi Pengirim</th>
                <th>Unit Pengelolaan</th>
                <th>Keterangan</th>
                <th>Atas Nama</th>
              </tr>
            </thead>
            <tbody id="reportData">
              <?php
              $no = 1;
              $suratm = mysqli_query($conn, "SELECT * FROM suratmasuk");
              foreach ($suratm as $g) { ?>
                <tr style="display: none;"> <!-- Hide rows initially -->
                  <td><?= $no++; ?>.</td>
                  <td style="vertical-align: middle;"><?= $g['no_surat'] ?>, <br> <?= $g['tanggal_surat']; ?> </td>
                  <?php
                  $path_gambar = 'http://localhost/arsip-desa/petugas/modul/suratmasuk/uploads/' . $g['file'];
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
                  <td><?= $g['instansi_pengiriman']; ?></td>
                  <td><?= $g['unit_pengelolaan']; ?></td>
                  <td><?= $g['keterangan']; ?></td>
                  <td><?= $g['atas_nama']; ?></td>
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
    const filterInstansi = $('#filterInstansi').val().toLowerCase();
    const filterUnit = $('#filterUnit').val().toLowerCase();
    const filterAtasNama = $('#filterAtasNama').val().toLowerCase();
    const rows = $('#reportData tr');

    let dataFound = false;

    rows.each(function() {
      const row = $(this);
      const date = new Date(row.find('td:nth-child(2)').text().split(', ')[1]);
      const instansi = row.find('td:nth-child(4)').text().toLowerCase();
      const unit = row.find('td:nth-child(5)').text().toLowerCase();
      const atasNama = row.find('td:nth-child(7)').text().toLowerCase();

      const dateInRange = (!isNaN(startDate) && !isNaN(endDate)) ? (date >= startDate && date <= endDate) : true;
      const instansiMatch = filterInstansi ? instansi.includes(filterInstansi) : true;
      const unitMatch = filterUnit ? unit.includes(filterUnit) : true;
      const atasNamaMatch = filterAtasNama ? atasNama.includes(filterAtasNama) : true;

      if (dateInRange && instansiMatch && unitMatch && atasNamaMatch) {
        row.show();
        dataFound = true;
      } else {
        row.hide();
      }
    });

    if (dataFound) {
      $('#printButton').show(); // Show the print button if data is found
    } else {
      $('#printButton').hide(); // Hide the print button if no data is found
      Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: 'Data Tidak Ditemukan!',
      });
    }
  }

  function printFilteredData() {
    const startDate = $('#startDate').val();
    const endDate = $('#endDate').val();
    const filterInstansi = $('#filterInstansi').val();
    const filterUnit = $('#filterUnit').val();
    const filterAtasNama = $('#filterAtasNama').val();

    const queryParams = $.param({
      startDate,
      endDate,
      filterInstansi,
      filterUnit,
      filterAtasNama
    });

    window.open('../petugas/modul/agenda/suratmasuk/cetak.php?' + queryParams, '_blank');
  }
</script>
