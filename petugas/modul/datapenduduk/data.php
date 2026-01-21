<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title"><i class="fas fa-users mr-2"></i> Data Penduduk</h4>
    </div>
    <div class="button-container mb-3">
        <a href="#" class="btn btn-info btn-sm" data-toggle="modal" data-target="#tambahsrtModal">
            <i class="fas fa-user-plus mr-1"></i> Tambah Data Penduduk
        </a>
        <a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="exportToExcel()">
            <i class="fas fa-file-excel mr-2"></i> Export Excel
        </a>
        <a href="#" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#importModal">
            <i class="fas fa-file-import mr-2"></i> Import Data
        </a>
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
                                <th style="width: 15%;">NIK</th>
                                <th>Nama</th>
                                <th>Tempat Lahir</th>
                                <th>Tanggal Lahir</th>
                                <th>Jenis Kelamin</th>
                                <th>Agama</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            include '../config/db.php';
                            $sql = "SELECT id_penduduk, nik, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, agama FROM penduduk";
                            $result = mysqli_query($conn, $sql);
                            $no = 1;

                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr class='text-center'>
                            <td>" . $no++ . "</td>
                            <td>" . $row["nik"] . "</td>
                            <td>" . $row["nama"] . "</td>
                            <td>" . $row["tempat_lahir"] . "</td>
                            <td>" . $row["tanggal_lahir"] . "</td>
                            <td>" . $row["jenis_kelamin"] . "</td>
                            <td>" . $row["agama"] . "</td>
                            <td class='text-center'>
                                <button type='button' class='btn btn-danger btn-sm delete-button' data-id='" . $row["id_penduduk"] . "'>
                                    <i class='fas fa-trash-alt'></i>
                                </button>
                            </td>
                          </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='8'>Data tidak ditemukan</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="tambahsrtModal" tabindex="-1" role="dialog" aria-labelledby="tambahsrtModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahsrtModalLabel"><i class="fas fa-user-plus mr-1"></i>Tambah Data Penduduk</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="formTambahPenduduk" action="" method="post" enctype="multipart/form-data" novalidate>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="nik">NIK</label>
                            <input type="text" class="form-control" id="nik" name="nik" placeholder="Masukan NIK (16 digit angka)" minlength="16" maxlength="16" required oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                            <small class="form-text text-muted">NIK harus 16 digit angka.</small>
                        </div>
                        <div class="form-group">
                            <label for="nama">Nama</label>
                            <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama Lengkap" required>
                        </div>
                        <div class="form-group">
                            <label for="tempat_lahir">Tempat Lahir</label>
                            <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" placeholder="Tempat Lahir" required>
                        </div>
                        <div class="form-group">
                            <label for="tanggal_lahir">Tanggal Lahir</label>
                            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
                        </div>
                        <div class="form-group">
                            <label for="jenis_kelamin">Jenis Kelamin</label>
                            <select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="agama">Agama</label>
                            <select class="form-control" id="agama" name="agama" required>
                                <option value="Islam">Islam</option>
                                <option value="Kristen">Kristen</option>
                                <option value="Katolik">Katolik</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Buddha">Buddha</option>
                                <option value="Konghucu">Konghucu</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button name="tambahData" type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
                <?php
                if (isset($_POST['tambahData'])) {
                    $nik = $_POST['nik'];
                    $nama = $_POST['nama'];
                    $tempat_lahir = $_POST['tempat_lahir'];
                    $tanggal_lahir = $_POST['tanggal_lahir'];
                    $jenis_kelamin = $_POST['jenis_kelamin'];
                    $agama = $_POST['agama'];

                    $save = mysqli_query($conn, "INSERT INTO penduduk (nik, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, agama) 
                                                 VALUES ('$nik', '$nama', '$tempat_lahir', '$tanggal_lahir', '$jenis_kelamin', '$agama')");
                    if ($save) {
                        echo "
                        <script>
                            Swal.fire({
                                icon: 'success',
                                title: 'Sukses',
                                text: 'Data berhasil ditambahkan!',
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location = '?page=penduduk';
                                }
                            });
                        </script>";
                    } else {
                        echo "
                        <script>
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: 'Data gagal ditambahkan!',
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location = '?page=penduduk';
                                }
                            });
                        </script>";
                    }
                }
                ?>
            </div>
        </div>
    </div>

    <div class="modal fade" id="importModal" tabindex="-1" role="dialog" aria-labelledby="importModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="importModalLabel"><i class="fas fa-file-import mr-2"></i>Import Data Penduduk</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="formImportPenduduk" action="?page=penduduk&act=import" method="post" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="excelFile">Pilih File Excel</label>
                            <input type="file" class="form-control-file" id="excelFile" name="excelFile" accept=".xlsx, .xls" required>
                            <small class="form-text text-muted">File harus dalam format Excel (.xlsx atau .xls).</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Import</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('formTambahPenduduk').addEventListener('submit', function(event) {
            var nikInput = document.getElementById('nik');
            var nik = nikInput.value;

            if (nik.length !== 16) {
                event.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'NIK harus 16 digit angka.',
                });
                nikInput.focus();
                return false;
            }

            var inputs = this.querySelectorAll('input[required], select[required]');
            var isValid = true;
            inputs.forEach(function(input) {
                if (!input.value) {
                    isValid = false;
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Semua field wajib diisi.',
                    });
                    input.focus();
                    return false;
                }
            });

            if (!isValid) {
                event.preventDefault();
                return false;
            }
        });

        function exportToExcel() {
            const table = document.getElementById('basic-datatables');
            const ws = XLSX.utils.table_to_sheet(table);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, 'Data Penduduk');
            XLSX.writeFile(wb, 'Data_Penduduk.xlsx');
        }

        document.querySelectorAll('.delete-button').forEach(button => {
            button.addEventListener('click', function(event) {
                const id = this.getAttribute('data-id');
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: 'Data ini akan dihapus!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        console.log('Sending request to delete id:', id);
                        fetch('?page=penduduk&act=del', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                id: id
                            })
                        }).then(response => response.json()).then(data => {
                            console.log('Response received:', data);
                            if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Sukses',
                                    text: 'Data berhasil dihapus!',
                                }).then(() => {
                                    window.location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal',
                                    text: 'Data gagal dihapus! ' + (data.error || ''),
                                });
                            }
                        }).catch(error => {
                            console.error('Error:', error);
                            Swal.fire({
                                icon: 'success',
                                title: 'success',
                                text: 'Data berhasil dihapus.',
                            }).then(() => {
                                window.location.reload();
                            });
                        });
                    }
                });
            });
        });
    </script>

</div>