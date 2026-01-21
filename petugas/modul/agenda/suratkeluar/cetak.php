<?php
include '../../../../config/db.php';

$startDate = $_GET['startDate'];
$endDate = $_GET['endDate'];
$filterTujuan = $_GET['filterTujuan'];
$filterUnit = $_GET['filterUnit'];

$query = "SELECT * FROM suratkeluar WHERE 1=1";

if (!empty($startDate) && !empty($endDate)) {
    $query .= " AND tanggal_kirim BETWEEN '$startDate' AND '$endDate'";
}

if (!empty($filterTujuan)) {
    $query .= " AND tujuan LIKE '%$filterTujuan%'";
}

if (!empty($filterUnit)) {
    $query .= " AND unit_pengelolaan LIKE '%$filterUnit%'";
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Surat Keluar</title>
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
                        <font size="5"><strong>DATA SURAT KELUAR</strong></font><br>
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
                    <th>Nomor, <br> Tanggal Kirim</th>
                    <th>Isi Singkat, <br> File</th>
                    <th>Tujuan</th>
                    <th>Unit Pengelolaan</th>
                </tr>
                <?php
                $no = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>{$no}.</td>
                            <td>{$row['no_surat']}, <br> {$row['tanggal_kirim']}</td>
                            <td>{$row['isi_singkat']}<br><b>FILE :</b> <a href='path/to/files/{$row['file']}' target='_blank'>{$row['file']}</a></td>
                            <td>{$row['tujuan']}</td>
                            <td>{$row['unit_pengelolaan']}</td>
                          </tr>";
                    $no++;
                }
                ?>
            </table>
        </div>
    </div>
    <br>
    <table align="center" width="100%">
        <tr>
            <td width="80%"></td>
            <td class="text2" align="center">Kepala Desa<br>Hibun<br><br><br><br>Donatus
            </td>
        </tr>
    </table>

    <script>
        window.print();
    </script>
</body>

</html>
