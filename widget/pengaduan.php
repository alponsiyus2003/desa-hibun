<?php
@include 'widget/pengunjung.php';
?>

<!-- CSS Widget -->
<style>
/* ===================================================
   TOMBOL & FLOATING FORM PENGADUAN - OPTIMIZED
   =================================================== */

/* Tombol Pengaduan */
.btn-pengaduan {
  position: fixed !important;
  bottom: 15px !important; /* Dinaikkan sedikit */
  right: 15px !important;
  z-index: 10001 !important;
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 16px;
  font-weight: 500;
  padding: 10px 14px !important;
  border-radius: 8px;
  pointer-events: auto !important;
  cursor: pointer !important;
  box-shadow: 0 4px 12px rgba(0,0,0,0.15) !important;
  transition: all 0.3s ease;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border: none;
  color: white;
}

.btn-pengaduan:hover {
  transform: translateY(-3px);
  box-shadow: 0 6px 16px rgba(0,0,0,0.2) !important;
}

.btn-pengaduan i {
  font-size: 18px;
}

/* Floating Form Container - COMPACT & OPTIMIZED */
.form-pengaduan-group {
  position: fixed !important;
  bottom: 70px !important; /* Disesuaikan dengan tombol */
  right: 15px !important;
  width: 400px;
  max-height: 70vh; /* Batasi tinggi untuk visibility */
  background: white;
  border-radius: 10px;
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.25);
  z-index: 10002 !important;
  padding: 12px 15px;
  overflow-y: auto;
  overflow-x: hidden;
}

/* Custom Scrollbar untuk Form */
.form-pengaduan-group::-webkit-scrollbar {
  width: 5px;
}

.form-pengaduan-group::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 10px;
}

.form-pengaduan-group::-webkit-scrollbar-thumb {
  background: #888;
  border-radius: 10px;
}

.form-pengaduan-group::-webkit-scrollbar-thumb:hover {
  background: #555;
}

/* Form Title */
.form-pengaduan-group::before {
  content: "Form Pengaduan";
  display: block;
  font-size: 15px;
  font-weight: 700;
  color: #667eea;
  margin-bottom: 10px;
  padding-bottom: 8px;
  border-bottom: 2px solid #667eea;
}

/* Form Elements - COMPACT */
.form-pengaduan-group .form-label {
  font-weight: 600;
  color: #333;
  margin-bottom: 3px;
  font-size: 11px;
}

.form-pengaduan-group .form-label .text-danger {
  color: #dc3545;
}

.form-pengaduan-group .form-control,
.form-pengaduan-group .form-select {
  border: 1px solid #e1e8ed;
  border-radius: 5px;
  padding: 5px 8px;
  font-size: 12px;
  transition: all 0.3s ease;
}

.form-pengaduan-group .form-control:focus,
.form-pengaduan-group .form-select:focus {
  border-color: #667eea;
  box-shadow: 0 0 0 2px rgba(102, 126, 234, 0.1);
  outline: none;
}

.form-pengaduan-group textarea.form-control {
  resize: vertical;
  min-height: 50px;
  max-height: 80px;
}

/* Spacing - COMPACT */
.form-pengaduan-group .mb-2 {
  margin-bottom: 6px !important;
}

/* Submit Button - COMPACT */
.form-pengaduan-group button[type="submit"] {
  width: 100%;
  padding: 6px 12px;
  font-weight: 600;
  border-radius: 6px;
  font-size: 13px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border: none;
  color: white;
  transition: all 0.3s ease;
  margin-top: 8px;
}

.form-pengaduan-group button[type="submit"]:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

/* Loading Overlay */
.loading-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(255, 255, 255, 0.9);
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 10px;
  z-index: 10;
}

/* File Input - COMPACT */
.form-pengaduan-group .form-control[type="file"] {
  padding: 4px 8px;
  font-size: 11px;
}

/* Responsive untuk Tablet */
@media (max-width: 768px) {
  .btn-pengaduan {
    right: 12px !important;
    bottom: 15px !important;
    font-size: 14px;
    padding: 9px 12px !important;
    gap: 6px;
  }

  .btn-pengaduan span {
    display: none;
  }

  .btn-pengaduan i {
    font-size: 16px;
  }

  .form-pengaduan-group {
    right: 12px !important;
    bottom: 65px !important;
    width: 340px;
    max-height: 65vh;
    padding: 10px 12px;
  }

  .form-pengaduan-group::before {
    font-size: 14px;
    margin-bottom: 8px;
  }
}

/* Responsive untuk Mobile */
@media (max-width: 480px) {
  .btn-pengaduan {
    right: 10px !important;
    bottom: 12px !important;
    font-size: 13px;
    padding: 8px 10px !important;
  }

  .form-pengaduan-group {
    right: 10px !important;
    left: 10px !important;
    bottom: 60px !important;
    width: auto;
    max-height: 60vh;
    padding: 8px 10px;
  }

  .form-pengaduan-group::before {
    font-size: 13px;
    margin-bottom: 6px;
  }

  .form-pengaduan-group .mb-2 {
    margin-bottom: 5px !important;
  }

  .form-pengaduan-group button[type="submit"] {
    font-size: 12px;
    padding: 5px 10px;
  }
}
</style>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Tombol Pengaduan -->
<button class="btn btn-primary px-3 py-2 d-flex align-items-center btn-pengaduan">
	<i class="ri-mail-add-line"></i>
	<span class="fw-bold">Pengaduan</span>
</button>

<!-- Floating Form -->
<div class="form-pengaduan-group overflow-auto d-none">
	<form id="form-pengaduan">
		<!-- Nama -->
		<div class="mb-2">
			<label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
			<input type="text" class="form-control" id="name" name="name" placeholder="Masukkan nama lengkap" required>
		</div>

		<!-- Nomor Telepon -->
		<div class="mb-2">
			<label for="phone" class="form-label">Nomor Telepon/WA <span class="text-danger">*</span></label>
			<input type="tel" class="form-control" id="phone" name="phone" placeholder="Contoh: 081234567890" required>
		</div>

		<!-- RT RW Dusun -->
		<div class="row mb-2">
			<div class="col-4">
				<label for="rt" class="form-label">RT <span class="text-danger">*</span></label>
				<input type="text" class="form-control" id="rt" name="rt" placeholder="RT" required>
			</div>
			<div class="col-4">
				<label for="rw" class="form-label">RW <span class="text-danger">*</span></label>
				<input type="text" class="form-control" id="rw" name="rw" placeholder="RW" required>
			</div>
			<div class="col-4">
				<label for="dusun" class="form-label">Dusun <span class="text-danger">*</span></label>
				<input type="text" class="form-control" id="dusun" name="dusun" placeholder="Dusun" required>
			</div>
		</div>

		<!-- Kategori -->
		<div class="mb-2">
			<label for="category" class="form-label">Kategori Pengaduan <span class="text-danger">*</span></label>
			<select class="form-select" id="category" name="category" required>
				<option value="" disabled selected>Pilih kategori pengaduan</option>
				<option value="umum">Umum</option>
				<option value="sosial">Sosial</option>
				<option value="keamanan">Keamanan</option>
				<option value="kesehatan">Kesehatan</option>
				<option value="kebersihan">Kebersihan</option>
				<option value="permintaan">Permintaan</option>
			</select>
		</div>

		<!-- Pengaduan -->
		<div class="mb-2">
			<label for="complaint" class="form-label">Pengaduan <span class="text-danger">*</span></label>
			<textarea class="form-control" id="complaint" name="complaint" rows="2" placeholder="Jelaskan pengaduan Anda dengan detail..." required></textarea>
		</div>

		<!-- Lampiran -->
		<div class="mb-2">
			<label for="attachment" class="form-label">Lampiran (Foto/PDF jika ada)</label>
			<input type="file" class="form-control" id="attachment" name="attachment" accept=".pdf, .jpg, .jpeg, .png">
			<small class="text-muted d-block" style="font-size: 10px; margin-top: 2px;">
				<i class="fas fa-info-circle"></i> Maksimal ukuran file 2MB
			</small>
		</div>

		<button type="submit" class="btn btn-primary">
			<i class="fas fa-paper-plane me-1"></i> Kirim Pengaduan
		</button>
	</form>

	<div class="loading-overlay d-none">
		<div class="spinner-border text-primary" role="status">
			<span class="visually-hidden">Loading...</span>
		</div>
	</div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
	const floatingElement = $('.form-pengaduan-group');
	const triggerButton = $('.btn-pengaduan');
	const loadingOverlay = $('.loading-overlay');
	const pengaduanForm = $('.form-pengaduan-group');

	var clickOutsideHandler = function(event) {
		if (
			!floatingElement.is(event.target) 
			&& !triggerButton.is(event.target) 
			&& floatingElement.has(event.target).length === 0 
			&& !floatingElement.hasClass('d-none')
		) 
		{
			floatingElement.addClass('d-none');
			$(document).off('click', clickOutsideHandler);
		}
	}

	triggerButton.click(function(event) {
		event.stopPropagation();

		if (floatingElement.hasClass('d-none')) {
			floatingElement.removeClass('d-none');
			$(document).on('click', clickOutsideHandler);
		} else {
			floatingElement.addClass('d-none');
			$(document).off('click', clickOutsideHandler);
		}
	});

	pengaduanForm.find('form').on('submit', function(event) {
		event.preventDefault();
		this_elem = $(this);

		// Validasi ukuran file
		const fileInput = document.getElementById('attachment');
		if (fileInput.files.length > 0) {
			const fileSize = fileInput.files[0].size / 1024 / 1024; // dalam MB
			if (fileSize > 2) {
				alert("File terlalu besar! Ukuran file maksimal 2MB.");
				return;
			}
		}

		loadingOverlay.removeClass('d-none').addClass('d-flex');
		var formData = new FormData(this_elem[0]);

		$.ajax({
			url: 'layanan/pengaduan/proses_pengaduan.php',
			type: 'POST',               
			data: formData,
			processData: false,
			contentType: false,
			dataType: 'json',

			success: function(response) {
				loadingOverlay.removeClass('d-flex').addClass('d-none');

				if (response.success) {
					alert("Sukses: " + response.message);
					this_elem[0].reset(); // Reset form
					if (typeof floatingElement !== 'undefined') {
						floatingElement.addClass('d-none');
					}

				} else {
					let errorMessage = "Gagal: " + response.message + "\n\n";
					if (response.errors) {
						for (let key in response.errors) {
							if (response.errors.hasOwnProperty(key)) {
								if (Array.isArray(response.errors[key])) {
									errorMessage += `${key}: ${response.errors[key].join(', ')}\n`;
								} else {
									errorMessage += `${key}: ${response.errors[key]}\n`;
								}
							}
						}
					}
					alert(errorMessage);
				}
			},
			error: function(xhr, status, error) {
				loadingOverlay.removeClass('d-flex').addClass('d-none');
				alert("Terjadi kesalahan saat mengirim pengaduan. Silakan coba lagi.");
			}
		});
	});
});
</script>