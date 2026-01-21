<?php
@include 'widget/pengunjung.php';
?>

<!-- CSS Widget -->
<style>
.pengunjung-widget {
  position: fixed;
  bottom: 80px;
  left: 0;
  z-index: 9999;
  display: flex;
  align-items: flex-start;
  transition: all 0.3s ease;
}

.pengunjung-toggle {
  background-color: #0d6efd;
  color: white;
  padding: 12px 15px;
  border-top-right-radius: 8px;
  border-bottom-right-radius: 8px;
  cursor: pointer;
  font-size: 20px;
}

.pengunjung-info {
  background-color: #fff;
  color: #333;
  padding: 10px 15px;
  min-width: 200px;
  border-radius: 0 8px 8px 0;
  box-shadow: 0 2px 6px rgba(0,0,0,0.15);
  transform: translateX(-100%);
  opacity: 0;
  transition: all 0.3s ease;
  font-size: 14px;
  font-family: 'Segoe UI', sans-serif;
}

.pengunjung-info .title {
  font-weight: bold;
  margin-bottom: 8px;
  font-size: 15px;
}

.pengunjung-info .item {
  margin-bottom: 6px;
  display: flex;
  align-items: center;
  gap: 6px;
}

.pengunjung-widget.open .pengunjung-info {
  transform: translateX(0);
  opacity: 1;
}

.pengaduan-badge {
  position: fixed;
  bottom: 50px;
  right: 50px;
  z-index: 10000 !important;
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 18px;
  font-weight: 500;
  padding: 6px 12px;
  border-radius: 6px;
  pointer-events: auto !important;
  cursor: pointer !important;
}

.pengaduan-badge i {
  font-size: 16px;
}

/* ========================================
   FIX MODAL AGAR SEMUA TERLIHAT DI 100%
   ======================================== */

/* Modal Dialog - Ukuran Sedang & Centered */
#pengaduanModal .modal-dialog {
  max-width: 550px;
  margin: 1rem auto;
}

/* Modal Content - Batasi Tinggi */
#pengaduanModal .modal-content {
  max-height: 88vh; /* Naikkan sedikit */
  display: flex;
  flex-direction: column;
  border-radius: 8px;
  overflow: hidden;
}

/* Modal Header - Fixed & Lebih Kecil */
#pengaduanModal .modal-header {
  flex-shrink: 0;
  padding: 8px 14px; /* Kurangi padding */
  background-color: #f8f9fa;
  border-bottom: 1px solid #dee2e6;
}

#pengaduanModal .modal-header .modal-title {
  font-size: 15px; /* Lebih kecil */
  font-weight: 600;
}

#pengaduanModal .modal-header .btn-close {
  padding: 0.4rem;
  font-size: 12px;
}

/* Modal Body - Scrollable (jika perlu) */
#pengaduanModal .modal-body {
  flex: 1 1 auto;
  overflow-y: auto;
  overflow-x: hidden;
  padding: 10px 14px; /* Kurangi padding */
  max-height: calc(88vh - 95px); /* Sesuaikan dengan header + footer yang lebih kecil */
}

/* Custom Scrollbar */
#pengaduanModal .modal-body::-webkit-scrollbar {
  width: 6px;
}

#pengaduanModal .modal-body::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 10px;
}

#pengaduanModal .modal-body::-webkit-scrollbar-thumb {
  background: #ccc;
  border-radius: 10px;
}

#pengaduanModal .modal-body::-webkit-scrollbar-thumb:hover {
  background: #999;
}

/* Modal Footer - Fixed & Lebih Kecil */
#pengaduanModal .modal-footer {
  flex-shrink: 0;
  padding: 8px 14px; /* Kurangi padding */
  background-color: #f8f9fa;
  border-top: 1px solid #dee2e6;
}

/* Form Elements - Lebih Compact */
#pengaduanModal .form-label {
  font-weight: 600;
  margin-bottom: 3px; /* Kurangi spacing */
  font-size: 12px; /* Lebih kecil */
}

#pengaduanModal .form-control,
#pengaduanModal .form-select {
  padding: 5px 8px; /* Kurangi padding */
  font-size: 12px; /* Lebih kecil */
  border: 1px solid #ced4da;
  border-radius: 4px;
}

#pengaduanModal .form-control:focus,
#pengaduanModal .form-select:focus {
  border-color: #86b7fe;
  box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
  outline: none;
}

#pengaduanModal textarea.form-control {
  resize: vertical;
  min-height: 55px; /* Kurangi tinggi */
  max-height: 80px;
}

/* Spacing - Lebih Compact */
#pengaduanModal .mb-2 {
  margin-bottom: 7px !important; /* Kurangi spacing */
}

/* Row untuk RT/RW/Dusun */
#pengaduanModal .row {
  margin-left: -5px;
  margin-right: -5px;
}

#pengaduanModal .row > [class*="col-"] {
  padding-left: 5px;
  padding-right: 5px;
}

/* Buttons - Lebih Kecil */
#pengaduanModal .modal-footer .btn {
  padding: 6px 14px; /* Kurangi padding */
  font-size: 13px; /* Lebih kecil */
  font-weight: 500;
  border-radius: 4px;
}

#pengaduanModal .modal-footer .btn-secondary {
  background-color: #6c757d;
  border-color: #6c757d;
}

#pengaduanModal .modal-footer .btn-secondary:hover {
  background-color: #5a6268;
  border-color: #545b62;
}

#pengaduanModal .modal-footer .btn-primary {
  background-color: #0d6efd;
  border-color: #0d6efd;
}

#pengaduanModal .modal-footer .btn-primary:hover {
  background-color: #0b5ed7;
  border-color: #0a58ca;
}

/* File Input - Lebih Kecil */
#pengaduanModal .form-control[type="file"] {
  padding: 4px 8px; /* Kurangi padding */
  font-size: 11px; /* Lebih kecil */
}

/* Small text helper - Lebih Kecil */
#pengaduanModal small.text-muted {
  font-size: 10px !important;
  margin-top: 2px;
}

@media (max-width: 768px) {
  .pengaduan-badge {
    right: 10px;
    bottom: 70px;
    font-size: 14px;
    padding: 8px 12px;
    gap: 4px;
  }

  .pengaduan-badge i {
    font-size: 14px;
  }

  /* HIDE widget pengunjung saat modal terbuka di mobile */
  body.modal-open .pengunjung-widget {
    display: none !important;
  }

  #pengaduanModal .modal-dialog {
    max-width: 95%;
    margin: 0.5rem auto;
  }

  #pengaduanModal .modal-content {
    max-height: 92vh;
  }

  #pengaduanModal .modal-body {
    max-height: calc(92vh - 90px);
    padding: 8px 12px;
  }

  #pengaduanModal .modal-header {
    padding: 7px 12px;
  }

  #pengaduanModal .modal-footer {
    padding: 7px 12px;
  }

  #pengaduanModal .mb-2 {
    margin-bottom: 6px !important;
  }

  #pengaduanModal .form-label {
    font-size: 11px;
    margin-bottom: 2px;
  }

  #pengaduanModal .form-control,
  #pengaduanModal .form-select {
    font-size: 11px;
    padding: 4px 7px;
  }

  #pengaduanModal textarea.form-control {
    min-height: 45px;
  }

  #pengaduanModal .modal-footer .btn {
    padding: 5px 12px;
    font-size: 12px;
  }
}

@media (max-width: 480px) {
  .pengaduan-badge {
    right: 10px;
    bottom: 70px;
    font-size: 13px;
    padding: 8px 10px;
  }

  /* HIDE tombol pengaduan saat modal terbuka di mobile */
  body.modal-open .pengaduan-badge {
    display: none !important;
  }

  /* HIDE widget pengunjung saat modal terbuka di mobile */
  body.modal-open .pengunjung-widget {
    display: none !important;
  }

  #pengaduanModal .modal-dialog {
    max-width: 100%;
    margin: 0;
  }

  #pengaduanModal .modal-content {
    max-height: 96vh;
    border-radius: 0;
  }

  #pengaduanModal .modal-body {
    max-height: calc(96vh - 85px);
    padding: 7px 10px;
  }

  #pengaduanModal .modal-header {
    padding: 6px 10px;
  }

  #pengaduanModal .modal-footer {
    padding: 6px 10px;
    display: flex;
    justify-content: space-between;
    gap: 8px;
  }

  #pengaduanModal .mb-2 {
    margin-bottom: 5px !important;
  }

  #pengaduanModal .form-label {
    font-size: 10px;
    margin-bottom: 2px;
  }

  #pengaduanModal .form-control,
  #pengaduanModal .form-select {
    font-size: 10px;
    padding: 3px 6px;
  }

  #pengaduanModal textarea.form-control {
    min-height: 40px;
    rows: 2;
  }

  /* Tombol Batal & Kirim SEJAJAR di Mobile */
  #pengaduanModal .modal-footer .btn {
    width: 48%;
    max-width: 150px;
    padding: 5px 10px;
    font-size: 11px;
    margin: 0;
    flex: 0 0 auto;
  }

  #pengaduanModal .row > [class*="col-"] {
    padding-left: 3px;
    padding-right: 3px;
  }

  #pengaduanModal small {
    font-size: 9px !important;
  }
}

/* Fix untuk Browser Zoom 100%-150% */
@media (min-width: 769px) {
  #pengaduanModal.modal.show .modal-dialog {
    display: flex;
    align-items: center;
    min-height: calc(100vh - 2rem);
  }
}
</style>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Tombol Widget Pengaduan -->
<button class="btn btn-danger pengaduan-badge" data-bs-toggle="modal" data-bs-target="#pengaduanModal" title="Laporkan Pengaduan">
    <i class="ri-mail-add-line"></i> Form Pengaduan
</button>

<!-- Modal -->
<div class="modal fade" id="pengaduanModal" tabindex="-1" aria-labelledby="pengaduanModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<form id="form-pengaduan" action="layanan/pengaduan/proses_pengaduan.php" method="POST" enctype="multipart/form-data">
				<div class="modal-header">
					<h5 class="modal-title" id="pengaduanModalLabel">Form Pengaduan</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>

				<div class="modal-body">
					<div class="mb-2">
						<label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
						<input type="text" class="form-control" id="name" name="name" placeholder="Masukkan nama lengkap" required>
					</div>
					<div class="mb-2">
						<label for="phone" class="form-label">Nomor Telepon/WA <span class="text-danger">*</span></label>
						<input type="tel" class="form-control" id="phone" name="phone" placeholder="Contoh: 081234567890" required>
					</div>

					<!-- RT RW Dusun -->
					<div class="row mb-2">
						<div class="col-md-4">
							<label for="rt" class="form-label">RT <span class="text-danger">*</span></label>
							<input type="text" class="form-control" id="rt" name="rt" placeholder="RT" required>
						</div>
						<div class="col-md-4">
							<label for="rw" class="form-label">RW <span class="text-danger">*</span></label>
							<input type="text" class="form-control" id="rw" name="rw" placeholder="RW" required>
						</div>
						<div class="col-md-4">
							<label for="dusun" class="form-label">Dusun <span class="text-danger">*</span></label>
							<input type="text" class="form-control" id="dusun" name="dusun" placeholder="Dusun" required>
						</div>
					</div>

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
					<div class="mb-2">
						<label for="complaint" class="form-label">Pengaduan <span class="text-danger">*</span></label>
						<textarea class="form-control" id="complaint" name="complaint" rows="2" placeholder="Jelaskan pengaduan Anda dengan detail..." required></textarea>
					</div>
					<div class="mb-2">
						<label for="attachment" class="form-label">Lampiran (Foto/PDF jika ada)</label>
						<input type="file" class="form-control" id="attachment" name="attachment" accept=".pdf, .jpg, .jpeg, .png">
						<small class="text-muted d-block" style="font-size: 10px; margin-top: 2px;">
							<i class="fas fa-info-circle"></i> Maks 2MB
						</small>
					</div>
				</div>

				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
					<button type="submit" class="btn btn-primary">Kirim</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script>
document.getElementById("form-pengaduan").addEventListener("submit", function(e){
    e.preventDefault();

    let form = e.target;
    let formData = new FormData(form);
    let modalEl = document.getElementById("pengaduanModal");
    let modal = bootstrap.Modal.getInstance(modalEl);

    // Validasi ukuran file
    const fileInput = document.getElementById('attachment');
    if (fileInput.files.length > 0) {
        const fileSize = fileInput.files[0].size / 1024 / 1024;
        if (fileSize > 2) {
            Swal.fire({
                icon: "error",
                title: "File Terlalu Besar",
                text: "Ukuran file maksimal 2MB!",
                confirmButtonText: "OK"
            });
            return;
        }
    }

    // Tampilkan loading
    Swal.fire({
        title: 'Mengirim...',
        text: 'Mohon tunggu sebentar',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    fetch(form.action, {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(data => {
        // Tutup modal TERLEBIH DAHULU
        modal.hide();
        
        // Tunggu modal benar-benar tertutup (event 'hidden.bs.modal')
        modalEl.addEventListener('hidden.bs.modal', function onModalHidden() {
            // Hapus listener agar tidak dipanggil berulang
            modalEl.removeEventListener('hidden.bs.modal', onModalHidden);
            
            // Bersihkan backdrop dan body style
            document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
            
            // Tampilkan SweetAlert SETELAH modal tertutup
            Swal.fire({
                icon: "success",
                title: "Berhasil!",
                text: "Pengaduan Anda telah berhasil dikirim dan akan segera ditindaklanjuti.",
                confirmButtonText: "OK"
            }).then(() => {
                form.reset();
            });
        });
    })
    .catch(err => {
        // Tutup modal jika error
        if (modal) {
            modal.hide();
        }
        
        Swal.fire({
            icon: "error",
            title: "Oops...",
            text: "Terjadi kesalahan saat mengirim pengaduan. Silakan coba lagi!",
            confirmButtonText: "OK"
        });
        
        console.error('Error:', err);
    });
});

// Reset form saat modal dibuka
document.getElementById('pengaduanModal').addEventListener('show.bs.modal', function () {
    document.getElementById('form-pengaduan').reset();
});
</script>