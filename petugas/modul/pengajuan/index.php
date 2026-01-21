<?php
include '../config/db.php';

$query = "
SELECT sku.no_surat AS no_surat, sku.nama_lengkap AS nama_pengaju, sku.tempat_lahir AS tempat_lahir, 
sku.tanggal_lahir AS tanggal_lahir, sku.jenis_kelamin AS jenis_kelamin, sku.agama AS agama, sku.pekerjaan AS pekerjaan, 
sku.kewarganegaraan AS kewarganegaraan, sku.status_perkawinan AS status_perkawinan, sku.alamat AS alamat,
sku.no_hp AS no_hp, 'Surat Keterangan Usaha' AS jenis_surat, sku.perihal AS keterangan
FROM sku
LEFT JOIN penduduk p ON sku.id_penduduk = p.id_penduduk

UNION

SELECT skkm.no_surat AS no_surat, skkm.nama_lengkap AS nama_pengaju, skkm.tempat_lahir AS tempat_lahir, 
skkm.tanggal_lahir AS tanggal_lahir, skkm.jenis_kelamin AS jenis_kelamin, skkm.agama AS agama, skkm.pekerjaan AS pekerjaan, 
'' AS kewarganegaraan, skkm.status_perkawinan AS status_perkawinan, skkm.alamat AS alamat,
skkm.no_hp AS no_hp, 'Surat Keterangan Kurang Mampu' AS jenis_surat, skkm.perihal AS keterangan
FROM skkm
LEFT JOIN penduduk p ON skkm.id_penduduk = p.id_penduduk

UNION

SELECT sk_domisili.no_surat AS no_surat, sk_domisili.nama_lengkap AS nama_pengaju, sk_domisili.tempat_lahir AS tempat_lahir, 
sk_domisili.tanggal_lahir AS tanggal_lahir, sk_domisili.jenis_kelamin AS jenis_kelamin, sk_domisili.agama AS agama, sk_domisili.pekerjaan AS pekerjaan, 
'' AS kewarganegaraan, sk_domisili.status_perkawinan AS status_perkawinan, sk_domisili.alamat AS alamat,
sk_domisili.no_hp AS no_hp, 'Surat Keterangan Domisili' AS jenis_surat, sk_domisili.keterangan AS keterangan
FROM sk_domisili
LEFT JOIN penduduk p ON sk_domisili.id_penduduk = p.id_penduduk

UNION

SELECT sk_pengantar.no_surat AS no_surat, sk_pengantar.nama_lengkap AS nama_pengaju, sk_pengantar.tempat_lahir AS tempat_lahir, 
sk_pengantar.tanggal_lahir AS tanggal_lahir, sk_pengantar.jenis_kelamin AS jenis_kelamin, sk_pengantar.agama AS agama, sk_pengantar.pekerjaan AS pekerjaan, 
'' AS kewarganegaraan, sk_pengantar.status_perkawinan AS status_perkawinan, sk_pengantar.alamat AS alamat,
sk_pengantar.no_hp AS no_hp, 'Surat Keterangan pengantar RT/RW' AS jenis_surat, sk_pengantar.keterangan AS keterangan
FROM sk_pengantar
LEFT JOIN penduduk p ON sk_pengantar.id_penduduk = p.id_penduduk

UNION

SELECT skk.no_surat AS no_surat, skk.nama_lengkap AS nama_pengaju, skk.tempat_lahir AS tempat_lahir, skk.tanggal_lahir AS tanggal_lahir,
skk.jenis_kelamin AS jenis_kelamin, skk.agama AS agama, skk.pekerjaan AS pekerjaan, 
'' AS kewarganegaraan, skk.status_perkawinan AS status_perkawinan, skk.alamat AS alamat,
skk.no_hp AS no_hp, 'Surat Keterangan Kematian' AS jenis_surat, skk.keterangan AS keterangan
FROM skk
LEFT JOIN penduduk p ON skk.id_penduduk = p.id_penduduk

UNION

SELECT sk_skck.no_surat AS no_surat, sk_skck.nama_lengkap AS nama_pengaju, sk_skck.tempat_lahir AS tempat_lahir, 
sk_skck.tanggal_lahir AS tanggal_lahir, sk_skck.jenis_kelamin AS jenis_kelamin, sk_skck.agama AS agama, sk_skck.pekerjaan AS pekerjaan, 
'' AS kewarganegaraan, sk_skck.status_perkawinan AS status_perkawinan, sk_skck.alamat AS alamat,
sk_skck.no_hp AS no_hp, 'Surat Keterangan SKCK' AS jenis_surat, sk_skck.keterangan AS keterangan
FROM sk_skck
LEFT JOIN penduduk p ON sk_skck.id_penduduk = p.id_penduduk

UNION

SELECT sk_tanah.no_surat AS no_surat, sk_tanah.nama_lengkap AS nama_pengaju, sk_tanah.tempat_lahir AS tempat_lahir, 
sk_tanah.tanggal_lahir AS tanggal_lahir, sk_tanah.jenis_kelamin AS jenis_kelamin, sk_tanah.agama AS agama, sk_tanah.pekerjaan AS pekerjaan, 
sk_tanah.kewarganegaraan AS kewarganegaraan, sk_tanah.status_perkawinan AS status_perkawinan, sk_tanah.alamat AS alamat,
sk_tanah.no_hp AS no_hp, 'Surat Keterangan Tanah' AS jenis_surat, sk_tanah.keterangan AS keterangan
FROM sk_tanah
LEFT JOIN penduduk p ON sk_tanah.id_penduduk = p.id_penduduk

";

$result = mysqli_query($conn, $query);
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Surat</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <style>
        #basic-datatables {
            border-collapse: collapse;
            width: 100%;
            border-spacing: 0;
            font-family: 'Poppins', sans-serif;
        }

        #basic-datatables th,
        #basic-datatables td {
            border: 1pt solid black;
            padding: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
        }

        .card-body {
            font-family: 'Poppins', sans-serif;
        }

        .modal-custom {
            max-width: 800px;
            width: 100%;
        }

        @media (max-width: 576px) {
            .modal-custom {
                max-width: 90%;
            }
        }

        .modal-title {
            text-align: center;
            width: 100%;
        }

        .detail-row {
            display: flex;
            align-items: center;
            margin-bottom: 5px;
        }

        .detail-label {
            font-weight: bold;
            width: 30%;
            padding-right: 2px;
        }

        .detail-colon {
            padding-right: 10px;
            font-weight: normal;
        }

        .detail-value {
            width: 65%;
            text-align: left;
        }

        .custom-divider {
            text-align: center;
            margin: 20px 0;
        }

        .divider-thick {
            width: 100%;
            height: 4px;
            background-color: black;
            margin-bottom: 2px;
        }

        .divider-thin {
            width: 100%;
            height: 2px;
            background-color: black;
        }

        .detail-row {
            text-align: justify;
            width: 100%;
            padding: 10px 0;
        }
    </style>
</head>

<body>
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title"><i class="fas fa-file-signature mr-2"></i>Pengajuan</h4>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body table-bordered">
                        <table id="basic-datatables" class="table table-bordered">
                            <thead>
                                <tr class="text-center">
                                    <th style="width: 10px;">No</th>
                                    <th>Nomor Surat</th>
                                    <th>Nama Pengaju</th>
                                    <th>Jenis Surat</th>
                                    <th>No.Hp Pengaju</th>
                                    <th>Keterangan/Perihal</th>
                                    <th style="width: 10%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($result)) { ?>
                                    <tr class="text-center">
                                        <td><?= $no++; ?></td>
                                        <td><?= $row['no_surat']; ?></td>
                                        <td><?= $row['nama_pengaju']; ?></td>
                                        <td><?= $row['jenis_surat']; ?></td>
                                        <td><?= $row['no_hp']; ?></td>
                                        <td><?= $row['keterangan']; ?></td>
                                        <td>
                                            <div class="d-flex align-items-center"> 
                                                <button class="btn btn-primary btn-sm btn-detail"
                                                    data-no_surat="<?= $row['no_surat']; ?>"
                                                    data-nama_pengaju="<?= $row['nama_pengaju']; ?>"
                                                    data-tempat_lahir="<?= $row['tempat_lahir']; ?>"
                                                    data-tanggal_lahir="<?= $row['tanggal_lahir']; ?>"
                                                    data-jenis_kelamin="<?= $row['jenis_kelamin']; ?>"
                                                    data-agama="<?= $row['agama']; ?>"
                                                    data-pekerjaan="<?= $row['pekerjaan']; ?>"
                                                    data-status_perkawinan="<?= $row['status_perkawinan']; ?>"
                                                    data-alamat="<?= $row['alamat']; ?>"
                                                    data-jenis_surat="<?= $row['jenis_surat']; ?>"
                                                    data-no_hp="<?= $row['no_hp']; ?>"
                                                    data-keterangan="<?= $row['keterangan']; ?>"
                                                    data-toggle="modal" data-target="#detailModal">
                                                    Detail
                                                </button>
                                                <i class="fas fa-envelope-open" style="color: white;"></i>
                                                <button class="btn btn-danger btn-sm ml-2" onclick="confirmDelete('<?= $row['no_surat']; ?>')">
                                                    Hapus
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="detailModal" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-custom" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <center>
                            <table>
                                <tr>
                                    <td><img src="../assets/img/logo-desa.png" width="90" height="90"></td>
                                    <td>
                                        <center>
                                            <font size="4"><strong>PEMERINTAHAN KABUPATEN SANGGAU</strong></font><br>
                                            <font size="4"><strong>KECAMATAN PARINDU, DESA HIBUN</strong></font><br>
                                            <font size="3">Alamat : Jln.Bonti Dusun Sedoya. 78561.</font>
                                        </center>
                                    </td>
                                </tr>
                            </table>
                        </center>
                        <div class="custom-divider">
                            <div class="divider-thick"></div> <!-- Garis tebal -->
                            <div class="divider-thin"></div> <!-- Garis tipis -->
                        </div>

                        <center>
                            <table>
                                <tr>
                                    <td>
                                        <center>
                                            <font size="4" style="text-decoration: underline;"><strong><span class="detail-value" id="modalJenisSurat"></span></strong></font><br>
                                            <font size="3">Nomor : <span id="modalNoSurat"></span></font>
                                        </center>
                                    </td>
                                </tr>
                            </table>
                        </center>

                        <div class="modal-body">
                            <div class="detail-row">
                                <span class="detail-label">Nama Lengkap</span>
                                <span class="detail-colon">:</span>
                                <span class="detail-value" id="modalNamaPengaju"></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Tempat, Tanggal Lahir</span>
                                <span class="detail-colon">:</span>
                                <span class="detail-value" id="modalLahir"></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Jenis Kelamin</span>
                                <span class="detail-colon">:</span>
                                <span class="detail-value" id="modalJk"></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Agama</span>
                                <span class="detail-colon">:</span>
                                <span class="detail-value" id="modalAgama"></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Pekerjaan</span>
                                <span class="detail-colon">:</span>
                                <span class="detail-value" id="modalPekerjaan"></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Status Perkawinan</span>
                                <span class="detail-colon">:</span>
                                <span class="detail-value" id="modalSKawin"></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Alamat</span>
                                <span class="detail-colon">:</span>
                                <span class="detail-value" id="modalAlamat"></span>
                            </div>
                            <div class="detail-row" style="text-align: justify;">
                                <span class="detail-value" id="modalKeterangan"></span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        <button type="button" class="btn btn-danger" onclick="exportToPDF()">
                            <i class="bi bi-file-earmark-pdf"></i> PDF
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).on('click', '.btn-detail', function() {
            var no_surat = $(this).data('no_surat');
            var nama_pengaju = $(this).data('nama_pengaju');
            var tempat_lahir = $(this).data('tempat_lahir');
            var tanggal_lahir = $(this).data('tanggal_lahir');
            var jenis_kelamin = $(this).data('jenis_kelamin');
            var agama = $(this).data('agama');
            var pekerjaan = $(this).data('pekerjaan');
            var status_perkawinan = $(this).data('status_perkawinan');
            var alamat = $(this).data('alamat');
            var jenis_surat = $(this).data('jenis_surat');
            var no_hp = $(this).data('no_hp');
            var keterangan = $(this).data('keterangan');


            function formatTanggal(tanggal) {
                const bulanNames = ["Januari", "Februari", "Maret", "April", "Mei", "Juni",
                    "Juli", "Agustus", "September", "Oktober", "November", "Desember"
                ];

                const dateObj = new Date(tanggal);
                const day = dateObj.getDate();
                const month = bulanNames[dateObj.getMonth()];
                const year = dateObj.getFullYear();

                return day + ' ' + month + ' ' + year;
            }

            var formattedTanggalLahir = formatTanggal(tanggal_lahir);
            var tempatTanggalLahir = tempat_lahir + ', ' + formattedTanggalLahir;


            $('#modalNoSurat').text(no_surat);
            $('#modalNamaPengaju').text(nama_pengaju);
            $('#modalLahir').text(tempatTanggalLahir);
            $('#modalJk').text(jenis_kelamin);
            $('#modalAgama').text(agama);
            $('#modalPekerjaan').text(pekerjaan);
            $('#modalSKawin').text(status_perkawinan);
            $('#modalAlamat').text(alamat);
            $('#modalJenisSurat').text(jenis_surat);
            $('#modalNoHp').text(no_hp);
            $('#modalKeterangan').text(keterangan);
        });


        function exportToPDF() {
            const {
                jsPDF
            } = window.jspdf;
            const doc = new jsPDF();

            var img = new Image();
            img.src = "../assets/img/logo-desa.png";
            doc.addImage(img, 'PNG', 15, 10, 30, 30);

            doc.setFont("Arial", "bold");
            doc.setFontSize(16);
            let title = "PEMERINTAHAN KABUPATEN SANGGAU";
            let titleWidth = doc.getTextWidth(title);
            let pageWidth = doc.internal.pageSize.getWidth();
            doc.text(title, (pageWidth - titleWidth) / 2, 20);

            doc.setFontSize(14);
            let subTitle = "KECAMATAN PARINDU, DESA HIBUN";
            let subTitleWidth = doc.getTextWidth(subTitle);
            doc.text(subTitle, (pageWidth - subTitleWidth) / 2, 28);

            doc.setFont("Arial", "normal");
            doc.setFontSize(12);
            let address = "Alamat : Jln.Bonti Dusun Sedoya. 78561";
            let addressWidth = doc.getTextWidth(address);
            doc.text(address, (pageWidth - addressWidth) / 2, 36);

            doc.setLineWidth(1.5);
            doc.line(15, 45, 195, 45);
            doc.setLineWidth(0.5);
            doc.line(15, 47, 195, 47);

            doc.setLineWidth(0.5);
            const jenisSuratY = 60;
            const jenisSuratText = `${$('#modalJenisSurat').text()}`;

            const jenisSuratWidth = doc.getTextWidth(jenisSuratText);
            const garisPanjang = 10;
            doc.line(
                (pageWidth - jenisSuratWidth) / 2 - garisPanjang,
                jenisSuratY + 2,
                (pageWidth + jenisSuratWidth) / 2 + garisPanjang,
                jenisSuratY + 2
            );

            doc.setFontSize(14);
            doc.setFont("Arial", "bold");
            doc.text(`${$('#modalJenisSurat').text()}`, 105, 60, {
                align: 'center'
            });
            doc.setFontSize(12);
            doc.setFont("Arial", "normal");
            doc.text(`Nomor: ${$('#modalNoSurat').text()}`, 105, 67, {
                align: 'center'
            });

            doc.setFontSize(12);
            doc.setFont("Arial", "normal");

            const leftMargin = 20;
            const labelWidth = 50;
            const colonOffset = 5;

            function writeDetail(label, value, y) {
                doc.text(label, leftMargin, y);
                const colonX = leftMargin + labelWidth;
                doc.text(":", colonX, y);
                const valueX = colonX + colonOffset;
                doc.text(value, valueX, y);
            }

            writeDetail("Nama Lengkap", $('#modalNamaPengaju').text(), 90);
            writeDetail("Tempat, Tanggal Lahir", $('#modalLahir').text(), 100);
            writeDetail("Jenis Kelamin", $('#modalJk').text(), 110);
            writeDetail("Agama", $('#modalAgama').text(), 120);
            writeDetail("Pekerjaan", $('#modalPekerjaan').text(), 130);
            writeDetail("Status Perkawinan", $('#modalSKawin').text(), 140);
            writeDetail("Alamat", $('#modalAlamat').text(), 150);

            const keteranganText = $('#modalKeterangan').text();
            const keteranganMaxWidth = 180; 
            const keteranganStartX = leftMargin; 
            const keteranganStartY = 180; 
            const keteranganLines = doc.splitTextToSize(keteranganText, keteranganMaxWidth);

            keteranganLines.forEach((line, index) => {
                const lineY = keteranganStartY + index * 6; 
                doc.text(line, keteranganStartX, lineY);
            });

            const rightMargin = 20;
            const keteranganY = 200;

            doc.setFontSize(12);
            doc.setFont("Arial", "normal");

            const currentDate = new Date();
            const options = {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            };
            const formattedDate = currentDate.toLocaleDateString('id-ID', options);

            const spacing = 10;
            doc.text("Dikeluarkan di Desa Hibun", pageWidth - rightMargin, keteranganY, {
                align: 'right'
            });
            doc.text(`Pada Tanggal ${formattedDate}`, pageWidth - rightMargin, keteranganY + spacing, {
                align: 'right'
            });
            doc.text("Kepala Desa Hibun,", pageWidth - rightMargin, keteranganY + spacing * 2, {
                align: 'right'
            }); 

            const tandaTanganY = keteranganY + spacing * 5;
            doc.text("Donatus", pageWidth - rightMargin, tandaTanganY, {
                align: 'right'
            });

            const modalJenisSurat = $('#modalJenisSurat').text().trim();
            const fileName = `${modalJenisSurat}.pdf`;
            doc.save(fileName);

        }
    </script>

    <script>
        function confirmDelete(no) {
            Swal.fire({
                title: 'Yakin ingin menghapus data ini?',
                text: "Data yang sudah dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `?page=pengajuan&act=del&no_surat=${no}`;
                }
            });
        }
    </script>

</body>

</html>