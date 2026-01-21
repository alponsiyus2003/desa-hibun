<?php
include '../../../../config/db.php';

// Ambil parameter filter dari URL
$startDate = isset($_GET['startDate']) ? $_GET['startDate'] : '';
$endDate = isset($_GET['endDate']) ? $_GET['endDate'] : '';
$filterInstansi = isset($_GET['filterInstansi']) ? $_GET['filterInstansi'] : '';
$filterUnit = isset($_GET['filterUnit']) ? $_GET['filterUnit'] : '';
$filterAtasNama = isset($_GET['filterAtasNama']) ? $_GET['filterAtasNama'] : '';

// Query untuk mengambil data yang sesuai dengan filter
$query = "SELECT * FROM suratmasuk WHERE 1=1";

if ($startDate && $endDate) {
    $query .= " AND tanggal_surat BETWEEN '$startDate' AND '$endDate'";
}
if ($filterInstansi) {
    $query .= " AND LOWER(instansi_pengiriman) LIKE '%" . strtolower($filterInstansi) . "%'";
}
if ($filterUnit) {
    $query .= " AND LOWER(unit_pengelolaan) LIKE '%" . strtolower($filterUnit) . "%'";
}
if ($filterAtasNama) {
    $query .= " AND LOWER(atas_nama) LIKE '%" . strtolower($filterAtasNama) . "%'";
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Agenda Surat Masuk</title>
    <link rel="icon" type="image/png" href="../../../../assets/img/logo-desa.png" />
</head>

<body>
    <br>
    <center>
        <table>
            <tr>
                <td><img src="../../../../assets/img/logo-desa.png" width="90" height="90"></td>
                <td>
                    <center>
                        <font size="5"><strong>DATA SURAT MASUK</strong></font><br>
                        <font size="5"><strong>DESA HIBUN KABUPATEN SANGGAU</strong></font><br>
                        <font size="3">Alamat : Jalan Raya Hibun
                        </font>
                    </center>
                </td>
            </tr>
        </table>
    </center>
    <br>
    <div class="card-body">
        <div class="table-responsive">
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
            <table id="basic-datatables">
                <tr class="text-center">
                    <th style="width: 10px;">No</th>
                    <th>Nomor, <br> Tanggal Surat</th>
                    <th>Isi Singkat, <br> File</th>
                    <th>Instansi Pengirim</th>
                    <th>Unit Pengelolaan</th>
                    <th>Keterangan</th>
                    <th>Atas Nama</th>
                </tr>
                <?php
                $no = 1;
                while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?= $no++; ?>.</td>
                        <td style="vertical-align: middle;"><?= $row['no_surat'] ?>, <br> <?= $row['tanggal_surat']; ?> </td>
                        <td style="vertical-align: middle;">
                            <?= $row['isi_singkat']; ?>
                            <br>
                            <b>FILE :</b>
                            <?php
                            $path_gambar = '../../../../petugas/modul/suratmasuk/uploads/' . $row['file'];
                            $file_extension = strtolower(pathinfo($row['file'], PATHINFO_EXTENSION));

                            if (in_array($file_extension, ['jpg', 'jpeg', 'png', 'gif'])) {
                                echo '<a href="' . $path_gambar . '" target="_blank">' . $row['file'] . '</a>';
                            } elseif ($file_extension == 'pdf') {
                                echo '<a href="' . $path_gambar . '" target="_blank">' . $row['file'] . ' (PDF)</a>';
                            } elseif (in_array($file_extension, ['doc', 'docx'])) {
                                echo '<a href="' . $path_gambar . '" target="_blank">' . $row['file'] . ' (Word Document)</a>';
                            } else {
                                echo $row['file'];
                            }
                            ?>
                        </td>
                        <td><?= $row['instansi_pengiriman']; ?></td>
                        <td><?= $row['unit_pengelolaan']; ?></td>
                        <td><?= $row['keterangan']; ?></td>
                        <td><?= $row['atas_nama']; ?></td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>
    <br>
    <table align="center" width="100%">
        <table width="100%" align="center">
            <tr>
                <td width="80%"></td>
                <td class="text2" align="center">Kepala Desa<br>Hibun<br><br><br><br>Donatus
                </td>
            </tr>
        </table>
    </table>
</body>
<script>
    window.print();
</script>

</html>
