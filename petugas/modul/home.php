<?php
date_default_timezone_set("Asia/Jakarta");
?>

<div class="page-inner">

  <!-- Header Dashboard dengan Desain Modern -->
  <div class="row" style="padding-top: 15px;">
    <div class="col-md-12">
      <div class="welcome-card">
        <div class="welcome-content">
          <div class="welcome-text">
            <h1 class="welcome-title">Selamat Datang, <?= isset($data['nama_lengkap']) ? $data['nama_lengkap'] : '' ?> 👋</h1>
            <p class="welcome-subtitle">Pengarsipan Surat Desa Pancaroba</p>
            <div class="datetime-display">
              <i class="fas fa-calendar-alt"></i>
              <span id="tanggalJam"></span>
            </div>
          </div>
          <div class="welcome-badge">
            <div class="badge-inner">
              <i class="fas fa-user-shield"></i>
              <span>Admin</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Statistik Cards dengan Desain Minimalist -->
  <div class="row stats-row">
    <div class="col-12">
      <div class="stats-grid">
        
        <a href="?page=berita" class="stat-card stat-card-1">
          <div class="stat-icon stat-icon-1">
            <i class="fas fa-newspaper"></i>
          </div>
          <div class="stat-content">
            <div class="stat-number"><?= $jumlahberita; ?></div>
            <div class="stat-label">Berita</div>
          </div>
          <div class="stat-arrow">
            <i class="fas fa-arrow-right"></i>
          </div>
        </a>

        <a href="?page=belanja" class="stat-card stat-card-2">
          <div class="stat-icon stat-icon-2">
            <i class="fas fa-box"></i>
          </div>
          <div class="stat-content">
            <div class="stat-number"><?= $jumlahbarang; ?></div>
            <div class="stat-label">Produk</div>
          </div>
          <div class="stat-arrow">
            <i class="fas fa-arrow-right"></i>
          </div>
        </a>

        <a href="?page=strukturanggota" class="stat-card stat-card-3">
          <div class="stat-icon stat-icon-3">
            <i class="fas fa-users"></i>
          </div>
          <div class="stat-content">
            <div class="stat-number"><?= $jumlahstrukturanggota; ?></div>
            <div class="stat-label">Petugas</div>
          </div>
          <div class="stat-arrow">
            <i class="fas fa-arrow-right"></i>
          </div>
        </a>

        <a href="?page=galeri" class="stat-card stat-card-4">
          <div class="stat-icon stat-icon-4">
            <i class="fas fa-images"></i>
          </div>
          <div class="stat-content">
            <div class="stat-number"><?= $jumlahgaleri; ?></div>
            <div class="stat-label">Galeri</div>
          </div>
          <div class="stat-arrow">
            <i class="fas fa-arrow-right"></i>
          </div>
        </a>

        <a href="?page=pengaduan" class="stat-card stat-card-5">
          <div class="stat-icon stat-icon-5">
            <i class="fas fa-comment-dots"></i>
          </div>
          <div class="stat-content">
            <div class="stat-number"><?= $jumlahpengaduan; ?></div>
            <div class="stat-label">Pengaduan</div>
          </div>
          <div class="stat-arrow">
            <i class="fas fa-arrow-right"></i>
          </div>
        </a>

        <a href="?page=dusun" class="stat-card stat-card-6">
          <div class="stat-icon stat-icon-6">
            <i class="fas fa-map-marked-alt"></i>
          </div>
          <div class="stat-content">
            <div class="stat-number"><?= $jumlahdusun; ?></div>
            <div class="stat-label">Dusun</div>
          </div>
          <div class="stat-arrow">
            <i class="fas fa-arrow-right"></i>
          </div>
        </a>

      </div>
    </div>
  </div>
</div>

<style>
  /* Reset & Base */
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  .page-inner {
    background: #f5f7fa;
    min-height: 100vh;
    padding-bottom: 30px;
  }

  /* Welcome Card */
  .welcome-card {
    background: linear-gradient(135deg, #1e3a5f 0%, #2c5f7f 100%);
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 10px 40px rgba(0, 255, 255, 0.2);
    margin-bottom: 30px;
    position: relative;
    overflow: hidden;
    border: 2px solid #00ffff;
    box-shadow: 
      0 0 20px rgba(0, 255, 255, 0.5),
      0 0 40px rgba(0, 255, 255, 0.3),
      0 10px 40px rgba(0, 0, 0, 0.3);
  }

  .welcome-card::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 400px;
    height: 400px;
    background: rgba(0, 255, 255, 0.1);
    border-radius: 50%;
  }

  .welcome-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
    z-index: 1;
  }

  .welcome-text {
    flex: 1;
  }

  .welcome-title {
    font-size: 32px;
    font-weight: 700;
    color: white;
    margin-bottom: 8px;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
  }

  .welcome-subtitle {
    font-size: 16px;
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 15px;
    font-weight: 500;
  }

  .datetime-display {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: rgba(255, 255, 255, 0.2);
    padding: 10px 20px;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    backdrop-filter: blur(10px);
  }

  .datetime-display i {
    font-size: 18px;
  }

  .welcome-badge {
    background: white;
    padding: 5px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
  }

  .badge-inner {
    background: linear-gradient(135deg, #1e3a5f 0%, #2c5f7f 100%);
    padding: 20px 30px;
    border-radius: 12px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    border: 2px solid #00ffff;
    box-shadow: 
      0 0 10px rgba(0, 255, 255, 0.5),
      0 0 20px rgba(0, 255, 255, 0.3);
  }

  .badge-inner i {
    font-size: 32px;
    color: white;
  }

  .badge-inner span {
    font-size: 14px;
    font-weight: 700;
    color: white;
    text-transform: uppercase;
    letter-spacing: 1px;
  }

  /* Stats Grid */
  .stats-row {
    margin-top: 30px;
  }

  .stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 24px;
  }

  /* Stat Card - Minimalist Design */
  .stat-card {
    background: white;
    border-radius: 16px;
    padding: 30px;
    display: flex;
    align-items: center;
    gap: 20px;
    text-decoration: none;
    position: relative;
    overflow: hidden;
    border: 3px solid var(--card-border);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    transition: none;
  }

  /* Warna Border untuk setiap card */
  .stat-card-1 { 
    --card-border: #3b82f6;
    --icon-color: #3b82f6;
    --icon-bg: rgba(59, 130, 246, 0.1);
  }
  
  .stat-card-2 { 
    --card-border: #a855f7;
    --icon-color: #a855f7;
    --icon-bg: rgba(168, 85, 247, 0.1);
  }
  
  .stat-card-3 { 
    --card-border: #06b6d4;
    --icon-color: #06b6d4;
    --icon-bg: rgba(6, 182, 212, 0.1);
  }
  
  .stat-card-4 { 
    --card-border: #10b981;
    --icon-color: #10b981;
    --icon-bg: rgba(16, 185, 129, 0.1);
  }
  
  .stat-card-5 { 
    --card-border: #ec4899;
    --icon-color: #ec4899;
    --icon-bg: rgba(236, 72, 153, 0.1);
  }
  
  .stat-card-6 { 
    --card-border: #f97316;
    --icon-color: #f97316;
    --icon-bg: rgba(249, 115, 22, 0.1);
  }

  /* Icon dengan border berwarna */
  .stat-icon {
    width: 70px;
    height: 70px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border: 3px solid var(--icon-color);
    background: var(--icon-bg);
  }

  .stat-icon i {
    font-size: 32px;
    color: var(--icon-color);
  }

  .stat-content {
    flex: 1;
  }

  .stat-number {
    font-size: 36px;
    font-weight: 700;
    color: #1f2937;
    line-height: 1;
    margin-bottom: 5px;
  }

  .stat-label {
    font-size: 15px;
    color: #6b7280;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .stat-arrow {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: #f3f4f6;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #e5e7eb;
  }

  .stat-arrow i {
    font-size: 18px;
    color: #9ca3af;
  }

  /* Responsive Design */
  @media (max-width: 1200px) {
    .stats-grid {
      grid-template-columns: repeat(2, 1fr);
    }
  }

  @media (max-width: 768px) {
    .welcome-card {
      padding: 25px;
    }

    .welcome-content {
      flex-direction: column;
      text-align: center;
      gap: 20px;
    }

    .welcome-title {
      font-size: 24px;
    }

    .welcome-subtitle {
      font-size: 14px;
    }

    .stats-grid {
      grid-template-columns: 1fr;
      gap: 16px;
    }

    .stat-card {
      padding: 20px;
    }

    .stat-number {
      font-size: 28px;
    }

    .stat-icon {
      width: 60px;
      height: 60px;
    }

    .stat-icon i {
      font-size: 26px;
    }
  }

  @media (max-width: 480px) {
    .welcome-card::before {
      display: none;
    }

    .datetime-display {
      font-size: 13px;
      padding: 8px 15px;
    }

    .welcome-badge {
      width: 100%;
    }
  }
</style>

<script type="text/javascript">
  window.onload = function () {
    tanggalJam();
  }

  function tanggalJam() {
    var element = document.getElementById('tanggalJam'),
      dateObject = new Date(),
      hours, minutes, seconds, day, month, year, date;

    var daysOfWeek = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    var monthsOfYear = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    hours = dateObject.getHours();
    minutes = set(dateObject.getMinutes());
    seconds = set(dateObject.getSeconds());
    day = daysOfWeek[dateObject.getDay()];
    date = set(dateObject.getDate());
    month = monthsOfYear[dateObject.getMonth()];
    year = dateObject.getFullYear();

    element.innerHTML = day + ', ' + date + ' ' + month + ' ' + year + ' | ' + hours + ':' + minutes + ':' + seconds;

    setTimeout(tanggalJam, 1000);
  }

  function set(e) {
    return e < 10 ? '0' + e : e;
  }
</script>