<?php
include '../config/db.php';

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

$query .= "
    UNION
    
    SELECT 
        sk_tanah.no_surat AS nomor_surat,
        sk_tanah.nama_lengkap AS nama_pengaju,
        'Surat Keterangan Tanah' AS jenis_surat,
        sk_tanah.keterangan AS keterangan,
        sk_tanah.id AS id_surat,
        sk_tanah.tanggal_surat AS tanggal
    FROM sk_tanah sk_tanah
    JOIN penduduk p ON sk_tanah.id_penduduk = p.id_penduduk
";

if ($bulan_filter) {
    $query .= " AND MONTH(sk_tanah.tanggal_surat) = '$bulan_filter'";
}

$query .= "
    UNION
    
    SELECT 
        sk_skck.no_surat AS nomor_surat,
        sk_skck.nama_lengkap AS nama_pengaju,
        'Surat Keterangan SKCK' AS jenis_surat,
        sk_skck.keterangan AS keterangan,
        sk_skck.id AS id_surat,
        sk_skck.tanggal_surat AS tanggal
    FROM sk_skck sk_skck
    JOIN penduduk p ON sk_skck.id_penduduk = p.id_penduduk
";

if ($bulan_filter) {
    $query .= " AND MONTH(sk_skck.tanggal_surat) = '$bulan_filter'";
}

$query .= "
    UNION
    
    SELECT 
        sk_pengantar.no_surat AS nomor_surat,
        sk_pengantar.nama_lengkap AS nama_pengaju,
        'Surat Keterangan Pengantar RT/RW' AS jenis_surat,
        sk_pengantar.keterangan AS keterangan,
        sk_pengantar.id AS id_surat,
        sk_pengantar.tanggal_surat AS tanggal
    FROM sk_pengantar sk_pengantar
    JOIN penduduk p ON sk_pengantar.id_penduduk = p.id_penduduk
";

if ($bulan_filter) {
    $query .= " AND MONTH(sk_pengantar.tanggal_surat) = '$bulan_filter'";
}

$query .= "
    UNION
    
    SELECT 
        sk_domisili.no_surat AS nomor_surat,
        sk_domisili.nama_lengkap AS nama_pengaju,
        'Surat Keterangan Domisili' AS jenis_surat,
        sk_domisili.keterangan AS keterangan,
        sk_domisili.id_domisili AS id_surat,
        sk_domisili.tanggal_surat AS tanggal
    FROM sk_domisili sk_domisili
    JOIN penduduk p ON sk_domisili.id_penduduk = p.id_penduduk
";

if ($bulan_filter) {
    $query .= " AND MONTH(sk_domisili.tanggal_surat) = '$bulan_filter'";
}

$query .= " ORDER BY nomor_surat DESC";

$result = mysqli_query($conn, $query);

if (!$result) {
    echo "Error pada query: " . mysqli_error($conn);
    exit;
}
?>

<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title"><i class="fas fa-file-alt mr-2"></i>Laporan Pengajuan</h4>
    </div>

    <form method="POST" action="">
        <div class="row">
            <div class="col-lg-2 mr-4">
                <div class="form-group">
                    <label for="filter_surat">Filter Jenis Surat:</label>
                    <select class="form-control" id="filter_surat" name="filter_surat">
                        <option value="">Semua Bulan</option>
                        <option value="Januari">Januari</option>
                        <option value="Februari">Februari</option>
                        <option value="Maret">Maret</option>
                        <option value="April">April</option>
                        <option value="Mei">Mei</option>
                        <option value="Juni">Juni</option>
                        <option value="Juli">Juli</option>
                        <option value="Agustus">Agustus</option>
                        <option value="September">September</option>
                        <option value="Oktober">Oktober</option>
                        <option value="November">November</option>
                        <option value="Desember">Desember</option>
                    </select>
                </div>
            </div>
            <div class="col-lg-2 mb-2">
                <div class="form-group">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </div>
        </div>
    </form>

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
                    
                    <?php if ($data_filtered): ?>
                    <table id="basic-datatables" class="table table-bordered">
                        <thead>
                            <tr class="text-center">
                                <th style="width: 10px;">No</th>
                                <th>Tanggal Surat</th>
                                <th>Nomor Surat</th>
                                <th>Nama Pengaju</th>
                                <th>Jenis Surat</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($result) > 0) {
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo '<tr class="text-center">';
                                    echo '<td>' . $no++ . '</td>';
                                    echo '<td>' . date('d-F-Y', strtotime($row['tanggal'])). '</td>';
                                    echo '<td>' . $row['nomor_surat'] . '</td>';
                                    echo '<td>' . $row['nama_pengaju'] . '</td>';
                                    echo '<td>' . $row['jenis_surat'] . '</td>';
                                    echo '<td>' . $row['keterangan'] . '</td>';
                                    echo '</tr>';
                                }
                            } else {
                                echo '<tr><td colspan="7" class="text-center">Tidak ada data pengajuan.</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>

                    <div class="text-right mt-3">
                        <form action="../petugas/modul/laporanpn/cetak.php" method="POST" target="_blank">
                            <input type="hidden" name="filter_surat" value="<?php echo $filter_bulan; ?>">
                            <button type="submit" class="btn btn-success">Cetak Laporan</button>
                        </form>
                    </div>
                    <?php else: ?>
                        <p class="text-center">Silakan pilih filter untuk melihat data pengajuan.</p>
                    <?php endif; ?>
                    
                </div>
            </div>
        </div>
    </div>
</div>
