<?php
// File: includes/footer.php
// Include file ini di bagian bawah halaman user Anda

include 'config/db.php';

// Ambil data footer dari database
$footer_query = mysqli_query($conn, "SELECT * FROM footer ORDER BY id DESC LIMIT 1");
$footer = mysqli_fetch_assoc($footer_query);

// Include widget untuk tombol pengunjung dan pengaduan
include 'widget.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">
    
    <style>
/* Footer Modern Style with Animated Gradient */
.modern-footer {
    background: linear-gradient(-45deg, #2c5364, #203a43, #0f2027, #1a3a4a);
    background-size: 400% 400%;
    animation: gradientShift 15s ease infinite;
    color: #ffffff;
    padding: 60px 0 0;
    margin-top: 80px;
    position: relative;
    overflow: hidden;
    z-index: 1;
}

@keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.footer-wave {
    position: absolute;
    top: -150px;
    left: 0;
    width: 100%;
    height: 150px;
    background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='%232c5364' fill-opacity='1' d='M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,138.7C960,139,1056,117,1152,112C1248,107,1344,117,1392,122.7L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z'%3E%3C/path%3E%3C/svg%3E") no-repeat center bottom;
    background-size: cover;
    z-index: 0;
}

.footer-content {
    position: relative;
    z-index: 1;
}

.footer-logo-section {
    text-align: center;
    margin-bottom: 50px;
    animation: fadeInDown 0.8s ease;
}

@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.footer-logo-section img {
    width: 100px;
    height: 100px;
    object-fit: contain;
    margin-bottom: 20px;
    filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.3));
    transition: transform 0.3s ease;
    background: white;
    padding: 10px;
    border-radius: 15px;
    animation: glowPulse 3s ease-in-out infinite;
}

@keyframes glowPulse {
    0%, 100% {
        box-shadow: 0 0 20px rgba(0, 255, 136, 0.3),
                    0 0 40px rgba(0, 212, 255, 0.2);
        transform: scale(1);
    }
    50% {
        box-shadow: 0 0 30px rgba(0, 255, 136, 0.5),
                    0 0 60px rgba(0, 212, 255, 0.4);
        transform: scale(1.05);
    }
}

.footer-logo-section img:hover {
    transform: scale(1.1) rotate(5deg);
    animation: none;
}

.footer-logo-section h3 {
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 10px;
    color: #ffffff;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
}

.footer-logo-section p {
    font-size: 15px;
    color: rgba(255, 255, 255, 0.8);
    max-width: 600px;
    margin: 0 auto;
    line-height: 1.6;
}

.footer-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 40px;
    margin-bottom: 50px;
    animation: fadeInUp 0.8s ease;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.footer-column {
    background: rgba(255, 255, 255, 0.05);
    padding: 30px;
    border-radius: 15px;
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

/* Border warna berbeda untuk setiap kotak */
.footer-column:nth-child(1) {
    border: 2px solid #00ff88;
    box-shadow: 0 0 15px rgba(0, 255, 136, 0.2);
}

.footer-column:nth-child(2) {
    border: 2px solid #00d4ff;
    box-shadow: 0 0 15px rgba(0, 212, 255, 0.2);
}

.footer-column:nth-child(3) {
    border: 2px solid #ff6b9d;
    box-shadow: 0 0 15px rgba(255, 107, 157, 0.2);
}

/* Shimmer effect saat hover */
.footer-column::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(
        45deg,
        transparent,
        rgba(255, 255, 255, 0.1),
        transparent
    );
    transform: rotate(45deg);
    transition: all 0.6s ease;
    opacity: 0;
}

.footer-column:hover::before {
    animation: shimmer 1.5s ease infinite;
    opacity: 1;
}

@keyframes shimmer {
    0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
    100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
}

.footer-column:hover {
    transform: translateY(-5px);
}

.footer-column:nth-child(1):hover {
    box-shadow: 0 10px 30px rgba(0, 255, 136, 0.4);
    border-color: #00ff88;
}

.footer-column:nth-child(2):hover {
    box-shadow: 0 10px 30px rgba(0, 212, 255, 0.4);
    border-color: #00d4ff;
}

.footer-column:nth-child(3):hover {
    box-shadow: 0 10px 30px rgba(255, 107, 157, 0.4);
    border-color: #ff6b9d;
}

.footer-column h4 {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 20px;
    color: #00ff88;
    display: flex;
    align-items: center;
    gap: 10px;
}

.footer-column h4 i {
    font-size: 24px;
}

.footer-column ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-column ul li {
    margin-bottom: 12px;
    display: flex;
    align-items: start;
    gap: 10px;
    color: rgba(255, 255, 255, 0.8);
    font-size: 14px;
    line-height: 1.6;
}

.footer-column ul li i {
    color: #00d4ff;
    margin-top: 3px;
    font-size: 16px;
    flex-shrink: 0;
}

.footer-column ul li a {
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-block;
}

.footer-column ul li a:hover {
    color: #00ff88;
    padding-left: 5px;
}

/* Social Media Section */
.social-media-section {
    text-align: center;
    padding: 40px 0;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.social-media-section h4 {
    font-size: 20px;
    margin-bottom: 25px;
    color: #ffffff;
}

.social-icons {
    display: flex;
    justify-content: center;
    gap: 15px;
    flex-wrap: wrap;
}

.social-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    text-decoration: none;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    animation: floatIcon 3s ease-in-out infinite;
}

/* Floating animation untuk ikon sosmed */
@keyframes floatIcon {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

.social-icon:nth-child(1) { animation-delay: 0s; }
.social-icon:nth-child(2) { animation-delay: 0.2s; }
.social-icon:nth-child(3) { animation-delay: 0.4s; }
.social-icon:nth-child(4) { animation-delay: 0.6s; }
.social-icon:nth-child(5) { animation-delay: 0.8s; }

.social-icon::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    transition: all 0.5s ease;
    transform: translate(-50%, -50%);
}

.social-icon:hover::before {
    width: 100px;
    height: 100px;
}

.social-icon i {
    position: relative;
    z-index: 1;
    color: #ffffff;
}

.social-icon:hover {
    transform: translateY(-5px) scale(1.1);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
    animation: none;
}

.social-icon.facebook {
    background: linear-gradient(135deg, #1877f2, #0d5dbd);
}

.social-icon.instagram {
    background: linear-gradient(135deg, #e1306c, #fd1d1d, #f77737, #fcaf45);
}

.social-icon.youtube {
    background: linear-gradient(135deg, #ff0000, #cc0000);
}

.social-icon.tiktok {
    background: linear-gradient(135deg, #000000, #333333);
}

.social-icon.twitter {
    background: linear-gradient(135deg, #1da1f2, #0d8bd9);
}

/* Quick Links Section */
.quick-links {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
    margin: 30px 0;
}

.quick-link-btn {
    padding: 12px 25px;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 25px;
    color: #ffffff;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
}

.quick-link-btn:hover {
    background: rgba(0, 255, 136, 0.2);
    border-color: #00ff88;
    color: #00ff88;
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0, 255, 136, 0.3);
    text-decoration: none;
}

/* Copyright Section */
.footer-bottom {
    background: rgba(0, 0, 0, 0.3);
    padding: 25px 0;
    text-align: center;
    font-size: 14px;
    color: rgba(255, 255, 255, 0.7);
}

.footer-bottom p {
    margin: 0;
}

.footer-bottom a {
    color: #00ff88;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
}

.footer-bottom a:hover {
    color: #00d4ff;
    text-decoration: none;
}

/* Responsive Design */
@media (max-width: 768px) {
    .modern-footer {
        padding: 40px 0 0;
        margin-top: 50px;
    }

    .footer-logo-section h3 {
        font-size: 24px;
    }

    .footer-logo-section img {
        width: 80px;
        height: 80px;
    }

    .footer-grid {
        grid-template-columns: 1fr;
        gap: 25px;
    }

    .social-icon {
        width: 45px;
        height: 45px;
        font-size: 20px;
    }

    .quick-link-btn {
        font-size: 13px;
        padding: 10px 20px;
    }
}

/* Floating Animation untuk kolom */
@keyframes floating {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-8px); }
}

.footer-column:nth-child(1) {
    animation: floating 4s ease-in-out infinite;
}

.footer-column:nth-child(2) {
    animation: floating 4s ease-in-out infinite 0.5s;
}

.footer-column:nth-child(3) {
    animation: floating 4s ease-in-out infinite 1s;
}

.footer-column:hover {
    animation: none;
}

/* Back to Top Button */
.back-to-top {
    position: fixed;
    bottom: 90px;
    right: 90px;
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #00ff88, #00d4ff);
    color: #ffffff;
    border-radius: 50%;
    display: none;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    cursor: pointer;
    z-index: 9998;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0, 255, 136, 0.4);
}

.back-to-top:hover {
    background: linear-gradient(135deg, #00d4ff, #00ff88);
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 255, 136, 0.6);
}

.back-to-top.show {
    display: flex;
}

@media (max-width: 768px) {
    .back-to-top {
        bottom: 80px;
        right: 15px;
        width: 45px;
        height: 45px;
        font-size: 18px;
    }
}
    </style>
</head>
<body>

<footer class="modern-footer">
    <div class="footer-wave"></div>
    
    <div class="container footer-content">

        <!-- Logo & Title Section -->
        <div class="footer-logo-section">
            <?php if (!empty($footer['logo'])): ?>
                <img src="uploads/footer/<?= htmlspecialchars($footer['logo']) ?>" 
                     alt="Logo <?= htmlspecialchars($footer['nama_desa'] ?? 'Desa') ?>"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <!-- Fallback jika gambar gagal dimuat -->
                <div style="width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 50%; display: none; align-items: center; justify-content: center; margin: 0 auto 20px;">
                    <i class="fas fa-building" style="font-size: 48px; color: rgba(255,255,255,0.5);"></i>
                </div>
            <?php else: ?>
                <!-- Fallback jika tidak ada logo -->
                <div style="width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                    <i class="fas fa-building" style="font-size: 48px; color: rgba(255,255,255,0.5);"></i>
                </div>
            <?php endif; ?>
            
            <h3><?= htmlspecialchars($footer['nama_desa'] ?? 'Pemerintah Desa') ?></h3>
            <p><?= htmlspecialchars($footer['alamat'] ?? 'Alamat desa belum diatur') ?></p>
        </div>

        <!-- Footer Grid -->
        <div class="footer-grid">
            <!-- Kontak Column -->
            <div class="footer-column">
                <h4><i class="fas fa-address-card"></i> Kontak Kami</h4>
                <ul>
                    <?php if (!empty($footer['alamat'])): ?>
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?= htmlspecialchars($footer['alamat']) ?></span>
                    </li>
                    <?php endif; ?>
                    
                    <?php if (!empty($footer['telepon'])): ?>
                    <li>
                        <i class="fas fa-phone"></i>
                        <span><?= htmlspecialchars($footer['telepon']) ?></span>
                    </li>
                    <?php endif; ?>
                    
                    <?php if (!empty($footer['email'])): ?>
                    <li>
                        <i class="fas fa-envelope"></i>
                        <span><?= htmlspecialchars($footer['email']) ?></span>
                    </li>
                    <?php endif; ?>
                    
                    <li>
                        <i class="fas fa-clock"></i>
                        <span>Senin - Jumat: 08:00 - 16:00 WIB<br>Sabtu: 08:00 - 12:00 WIB</span>
                    </li>
                </ul>
            </div>

            <!-- Link Penting Column -->
            <div class="footer-column">
                <h4><i class="fas fa-link"></i> Link Penting</h4>
                <ul>
                    <?php if (!empty($footer['link_kecamatan'])): ?>
                    <li>
                        <i class="fas fa-chevron-right"></i>
                        <a href="<?= htmlspecialchars($footer['link_kecamatan']) ?>" target="_blank">Website Kecamatan</a>
                    </li>
                    <?php endif; ?>
                    
                    <?php if (!empty($footer['link_kabupaten'])): ?>
                    <li>
                        <i class="fas fa-chevron-right"></i>
                        <a href="<?= htmlspecialchars($footer['link_kabupaten']) ?>" target="_blank">Website Kabupaten</a>
                    </li>
                    <?php endif; ?>
                    
                    <li>
                        <i class="fas fa-chevron-right"></i>
                        <a href="https://cekdptonline.kpu.go.id/" target="_blank">Cek DPT Online</a>
                    </li>
                    
                    <li>
                        <i class="fas fa-chevron-right"></i>
                        <a href="https://www.kemendagri.go.id/" target="_blank">Kementerian Dalam Negeri</a>
                    </li>
                </ul>
            </div>

            <!-- Informasi Column -->
            <div class="footer-column">
                <h4><i class="fas fa-info-circle"></i> Informasi</h4>
                <ul>
                    <li>
                        <i class="fas fa-chevron-right"></i>
                        <a href="index.php">Beranda</a>
                    </li>
                    <li>
                        <i class="fas fa-chevron-right"></i>
                        <a href="profile.php">Profil Desa</a>
                    </li>
                    <li>
                        <i class="fas fa-chevron-right"></i>
                        <a href="berita.php">Berita Desa</a>
                    </li>
                    <li>
                        <i class="fas fa-chevron-right"></i>
                        <a href="infografis.php">Infografis</a>
                    </li>
                    
                </ul>
            </div>
        </div>

        <!-- Social Media Section -->
        <div class="social-media-section">
            <h4>Ikuti Media Sosial Kami</h4>
            <div class="social-icons">
                <?php if (!empty($footer['facebook'])): ?>
                <a href="<?= htmlspecialchars($footer['facebook']) ?>" target="_blank" class="social-icon facebook" title="Facebook">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <?php endif; ?>
                
                <?php if (!empty($footer['instagram'])): ?>
                <a href="<?= htmlspecialchars($footer['instagram']) ?>" target="_blank" class="social-icon instagram" title="Instagram">
                    <i class="fab fa-instagram"></i>
                </a>
                <?php endif; ?>
                
                <?php if (!empty($footer['twitter'])): ?>
                <a href="<?= htmlspecialchars($footer['twitter']) ?>" target="_blank" class="social-icon twitter" title="Twitter">
                    <i class="fab fa-twitter"></i>
                </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="quick-links">
            <a href="index.php" class="quick-link-btn">
                <i class="fas fa-home"></i> Beranda
            </a>
            <a href="profile.php" class="quick-link-btn">
                <i class="fas fa-building"></i> Profil Desa
            </a>
            <a href="berita.php" class="quick-link-btn">
                <i class="fas fa-newspaper"></i> Berita
            </a>
            <a href="infografis.php" class="quick-link-btn">
                <i class="fas fa-file-alt"></i> Infografis
            </a>
           
        </div>
    </div>

    <!-- Copyright Section -->
    <div class="footer-bottom">
        <div class="container">
            <p>
                &copy; <?= date('Y') ?> <strong><?= htmlspecialchars($footer['nama_desa'] ?? 'Desa Pancaroba') ?></strong>. 
                All Rights Reserved | Developed with <i class="fas fa-heart" style="color: #ff0000;"></i> by 
                <a href="#">Tim IT Desa</a>
            </p>
        </div>
    </div>
</footer>

<!-- Back to Top Button -->
<div class="back-to-top" id="backToTop">
    <i class="fas fa-arrow-up"></i>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Back to Top Button
$(document).ready(function() {
    // Show/Hide button on scroll
    $(window).scroll(function() {
        if ($(this).scrollTop() > 300) {
            $('#backToTop').addClass('show');
        } else {
            $('#backToTop').removeClass('show');
        }
    });

    // Scroll to top on click
    $('#backToTop').click(function() {
        $('html, body').animate({scrollTop: 0}, 600);
        return false;
    });
});

// Smooth scroll untuk link internal
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth'
            });
        }
    });
});

// Social media click tracking (optional)
document.querySelectorAll('.social-icon').forEach(icon => {
    icon.addEventListener('click', function() {
        console.log('Social media clicked:', this.title);
    });
});

// Navbar scroll effect
window.addEventListener('scroll', function () {
    var header = document.getElementById('header');
    var navbar = document.getElementById('navbar');
    if (header && navbar) {
        if (window.scrollY > 0) {
            header.classList.add('header-scrolled');
            navbar.classList.add('navbar-scrolled');
        } else {
            header.classList.remove('header-scrolled');
            navbar.classList.remove('navbar-scrolled');
        }
    }
});

// Mobile nav toggle
document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.querySelector('.mobile-nav-toggle');
    const navbar = document.querySelector('#navbar');
    if (toggle) {
        toggle.addEventListener('click', function () {
            navbar.classList.toggle('navbar-mobile');
            toggle.classList.toggle('bi-list');
            toggle.classList.toggle('bi-x');
        });
    }
});
</script>

</body>
</html>