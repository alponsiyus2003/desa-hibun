<?php
date_default_timezone_set("Asia/jakarta");
?>
<div class="page-inner">
	<div class="row">
		<div class="col-md-12">
			<div class="card custom-card-width">
				<div class="card-body">
					<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row justify-content-between">
						<div>
							<h2 class="text-black pb-2 fw-bold">Kepala Desa </h2>
							<h5 class="text-black op-7 mb-2">Selamat Datang, <b class="text-secondary">
									<?= $data['nama_lengkap']; ?>
								</b> | Pengarsipan Surat Desa Hibun</h5>
							<h5 id="tanggalJam" style="font-size: 18px; font-weight: bold; color: black;"></h5>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<style>
	.card.custom-card-width {
		width: 100%;
	}

	.card-body .card {
		text-align: center;
		padding: 20px;
		border: 1px solid #ddd;
		border-radius: 8px;
		box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
		transition: transform 0.3s, box-shadow 0.3s;
		cursor: pointer;
	}

	.card-body .card:hover {
		transform: translateY(-10px);
		box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
	}

	.card-body .card i {
		font-size: 2em;
		margin-bottom: 10px;
		color: #007bff;
	}

	.card-body .card-title {
		font-size: 18px;
		font-weight: bold;
		margin: 10px 0;
	}

	@media (max-width: 768px) {
		.row.ml-2.mt-2 {
			justify-content: center;
		}

		.col-12.col-md-6.col-lg-2.mb-2 {
			width: 45%;
			margin-bottom: 10px;
		}
	}
</style>

<div class="page-inner">
	<div class="row">
		<div class="col-lg-12">
			<div class="card custom-card-width">
				<div class="card-body">
					<div class="row ml-2 mt-2">
						<div class="col-12 col-md-6 col-lg-2 mb-2 ml-4">
							<a href="?page=berita" style="text-decoration: none; color: inherit;">
								<div class="card bg-primary-gradient text-white" id="berita">
									<i class="fas fa-users" style="color: white;"></i>
									<div class="card-title" style="color: white;">Berita</div>
									<div class="card-title" style="color: white;"><?= $jumlahberita; ?></div>
								</div>
							</a>
						</div>
					
						<div class="col-12 col-md-6 col-lg-2 mb-2 ml-4">
							<a href="?page=belanja" style="text-decoration: none; color: inherit;">
								<div class="card bg-success" id="stok-card">
									<i class="fas fa-paper-plane" style="color: white;"></i>
									<div class="card-title" style="color: white;">Barang</div>
									<div class="card-title" style="color: white;"><?= $jumlahbarang; ?></div>
								</div>
							</a>
						</div>
						<div class="col-12 col-md-6 col-lg-2 mb-2 ml-4">
							<a href="?page=laporansm" style="text-decoration: none; color: inherit;">
								<div class="card bg-danger" id="stok-card">
									<i class="far fa-file-archive" style="color: white;"></i>
									<div class="card-title" style="color: white;">Laporan Surat Masuk</div>
									<div class="card-title" style="color: white;">-</div>
								</div>
							</a>
						</div>
						<div class="col-12 col-md-6 col-lg-2 mb-2 ml-4">
							<a href="?page=laporansk" style="text-decoration: none; color: inherit;">
								<div class="card bg-secondary" id="stok-card">
									<i class="far fa-file-archive" style="color: white;"></i>
									<div class="card-title" style="color: white;">Laporan Surat Keluar</div>
									<div class="card-title" style="color: white;">-</div>
								</div>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	window.onload = function() {
		tanggalJam();
	}

	function tanggalJam() {
		var element = document.getElementById('tanggalJam'),
			dateObject = new Date(),
			hours, minutes, seconds, day, month, year;

		var daysOfWeek = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
		var monthsOfYear = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

		hours = dateObject.getHours();
		minutes = set(dateObject.getMinutes());
		seconds = set(dateObject.getSeconds());
		day = daysOfWeek[dateObject.getDay()];
		date = set(dateObject.getDate());
		month = monthsOfYear[dateObject.getMonth()];
		year = dateObject.getFullYear();

		element.innerHTML = day + ', ' + date + ' ' + month + ' ' + year + ' ' + hours + ':' + minutes + ':' + seconds;

		setTimeout(tanggalJam, 1000);
	}

	function set(e) {
		e = e < 10 ? '0' + e : e;
		return e;
	}
</script>