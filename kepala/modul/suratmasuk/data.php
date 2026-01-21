<div class="page-inner">
  <div class="page-header">
    <h4 class="page-title"><i class="fas fa-envelope-open mr-2"></i> Surat Masuk</h4>
  </div>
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
                <th>Status</th>
                <th style="width: 15%;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              $suratm = mysqli_query($conn, "SELECT * FROM suratmasuk");
              foreach ($suratm as $g) { ?>
                <tr>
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
                  <td class="text-center">
                    <?php if ($g['status'] === 'Menunggu') { ?>
                      <button class="btn btn-warning btn-sm">Menunggu</button>
                    <?php } elseif ($g['status'] === 'Disetujui') { ?>
                      <button class="btn btn-success btn-sm">Disetujui</button>
                    <?php } elseif ($g['status'] === 'Tidak Disetujui') { ?>
                      <button class="btn btn-danger btn-sm">Tidak Disetujui</button>
                    <?php } ?>
                  </td>
                  <td class="text-center">
                    <?php if ($g['status'] === 'Menunggu') { ?>
                      <button class="btn btn-info btn-sm" data-toggle="modal" data-target="#messageModal<?= $g['id_sm']; ?>">Pesan</button>
                      <form action="?page=suratmasuk&act=ubah" method="post" style="display:inline;">
                        <input type="hidden" name="id_sm" value="<?= $g['id_sm']; ?>">
                        <input type="hidden" name="action" value="approve">
                        <button type="submit" class="btn btn-primary btn-sm">Setujui</button>
                      </form>
                    <?php } else { ?>
                      <button class="btn btn-secondary btn-sm" disabled><?= ($g['status'] === 'Disetujui') ? 'Disetujui' : 'Tidak Disetujui'; ?></button>
                    <?php } ?>
                  </td>
                </tr>

                <div class="modal fade" id="messageModal<?= $g['id_sm']; ?>" tabindex="-1" role="dialog" aria-labelledby="messageModalLabel<?= $g['id_sm']; ?>" aria-hidden="true">
                  <div class="modal-dialog" role="document">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="messageModalLabel<?= $g['id_sm']; ?>">Pesan Persetujuan</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <form action="?page=suratmasuk&act=ubah" method="post">
                        <input type="hidden" name="id_sm" value="<?= $g['id_sm']; ?>">
                        <div class="form-group">
                          <label for="message">Pesan:</label>
                          <textarea class="form-control" id="message" name="message" rows="3" required></textarea>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                          <button type="submit" class="btn btn-info">Kirim Pesan</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Include jQuery and Bootstrap scripts if not already included -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>