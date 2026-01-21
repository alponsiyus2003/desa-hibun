<?php
include '../../../config/db.php';

$filter_bulan = isset($_POST['filter_surat']) ? $_POST['filter_surat'] : '';

$data_filtered = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data_filtered = true;
}

$bulan_angka = [
    'Januari' => '01',
    'Februari' => '02',
    'Maret' => '03',
    'April' => '04',
    'Mei' => '05',
    'Juni' => '06',
    'Juli' => '07',
    'Agustus' => '08',
    'September' => '09',
    'Oktober' => '10',
    'November' => '11',
    'Desember' => '12',
];

$bulan_filter = '';
if ($filter_bulan && isset($bulan_angka[$filter_bulan])) {
    $bulan_filter = $bulan_angka[$filter_bulan];
}

$query = "
    SELECT 
        skk.no_surat AS nomor_surat,
        p.nama AS nama_pengaju,
        'Surat Keterangan Kematian' AS jenis_surat,
        skk.keterangan AS keterangan,
        skk.id_skk AS id_surat,
        skk.tanggal_surat AS tanggal
    FROM skk skk
    JOIN penduduk p ON skk.id_penduduk = p.id_penduduk
";

if ($bulan_filter) {
    $query .= " AND MONTH(skk.tanggal_surat) = '$bulan_filter'";
}

$query .= "
    UNION
    
    SELECT 
        skkm.no_surat AS nomor_surat,
        p.nama AS nama_pengaju,
        'Surat Keterangan Kurang Mampu' AS jenis_surat,
        skkm.perihal AS keterangan,
        skkm.id_skkm AS id_surat,
        skkm.tanggal_surat AS tanggal
    FROM skkm skkm
    JOIN penduduk p ON skkm.id_penduduk = p.id_penduduk
";

if ($bulan_filter) {
    $query .= " AND MONTH(skkm.tanggal_surat) = '$bulan_filter'";
}

$query .= "
    UNION
    
    SELECT 
        sku.no_surat AS nomor_surat,
        p.nama AS nama_pengaju,
        'Surat Keterangan Usaha' AS jenis_surat,
        sku.perihal AS keterangan,
        sku.id AS id_surat,
        sku.tanggal_surat AS tanggal
    FROM sku sku
    JOIN penduduk p ON sku.id_penduduk = p.id_penduduk
";

if ($bulan_filter) {
    $query .= " AND MONTH(sku.tanggal_surat) = '$bulan_filter'";
}

$query .= " ORDER BY nomor_surat DESC";

$result = mysqli_query($conn, $query);

if (!$result) {
    echo "Error pada query: " . mysqli_error($conn);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Pengajuan</title>
    <link rel="icon" type="image/png" href="../../../assets/img/logo-desa.png" />
    <!-- Tambahkan link Google Fonts untuk Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        #basic-datatables {
            border-collapse: collapse;
            width: 100%;
            border-spacing: 0;
        }

        #basic-datatables th,
        #basic-datatables td {
            border: 1pt solid black;
            padding: 8px;
            font-size: 14px;
        }

        .text-center {
            text-align: center;
        }

        .table-responsive {
            margin: 20px 0;
        }

        .card-body {
            padding: 20px;
        }

        .text2 {
            font-weight: 500;
        }

        .bulan {
            margin-left: 40%;
            font-size: 12px;
            font-style: italic;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <center>
        <table>
            <tr>
                <td><img src="../../../assets/img/logo-desa.png" width="90" height="90"></td>
                <td>
                    <center>
                        <font size="5"><strong>DATA PENGAJUAN</strong></font><br>
                        <font size="5"><strong>DESA HIBUN KABUPATEN SANGGAU</strong></font><br>
                        <font size="3">Alamat: Jalan Raya Hibun</font>
                    </center>
                </td>
            </tr>
        </table>
    </center>
    <div class="bulan">
        <?php
        if ($filter_bulan) {
            echo 'Laporan Pengajuan Bulan : ' . $filter_bulan;
        } else {
            echo 'Bulan: Semua Bulan';
        }
        ?>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="basic-datatables">
                <tr class="text-center">
                    <th>No</th>
                    <th>Tanggal Surat</th>
                    <th>Nomor Surat</th>
                    <th>Nama Pengaju</th>
                    <th>Jenis Surat</th>
                </tr>
                <?php
                $no = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    echo '<tr class="text-center">';
                    echo '<td>' . $no++ . '</td>';
                    echo '<td>' . date('d-F-Y', strtotime($row['tanggal'])). '</td>';
                    echo '<td>' . $row['nomor_surat'] . '</td>';
                    echo '<td>' . $row['nama_pengaju'] . '</td>';
                    echo '<td>' . $row['jenis_surat'] . '</td>';
                    echo '</tr>';
                }
                ?>
            </table>
        </div>
    </div>
    <br>
    <table align="center" width="100%">
        <tr>
            <td width="75%"></td>
            <td class="text2" align="center">Kepala Desa Hibun<br><br><br><br>Aldo Andreson, S.Pd</td>
        </tr>
    </table>
</body>

<script>
    window.print();
</script>

</html>