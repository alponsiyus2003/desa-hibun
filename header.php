<?php
include 'config/db.php';
$footer_query = mysqli_query($conn, "SELECT * FROM footer ORDER BY id DESC LIMIT 1");
$footer = mysqli_fetch_assoc($footer_query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Desa Pancaroba Kabupaten Kubu Raya</title>

<link rel="icon" href="assets/img/logo-desa.png">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
/* ================= RESET ================= */
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:Poppins,Arial,sans-serif;overflow-x:hidden}

/* ================= HEADER ================= */
#header{
    position:fixed;
    top:0;left:0;
    width:100%;
    background:rgba(0,0,0,.85);
    backdrop-filter:blur(10px);
    z-index:9999;
}
.header-content{
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:12px 16px;
}

/* ================= LOGO ================= */
.logo{
    display:flex;
    align-items:center;
    gap:10px;
    color:#fff;
    text-decoration:none;
}
.logo img{
    width:38px;
    height:38px;
    object-fit:contain;
}
.logo h1{
    font-size:14px;
    font-weight:600;
    margin:0;
    white-space:nowrap;
}

/* ================= HAMBURGER ================= */
.mobile-nav-toggle{
    width:44px;
    height:44px;
    background:linear-gradient(135deg,#ff6b35,#ff8e53);
    border:none;
    border-radius:12px;
    display:none;
    align-items:center;
    justify-content:center;
    font-size:22px;
    color:#fff;
    box-shadow:0 4px 14px rgba(255,107,53,.5);
    z-index:10001;
}

/* ================= NAVBAR DESKTOP ================= */
.navbar ul{
    display:flex;
    list-style:none;
    gap:8px;
}
.navbar ul li a{
    color:#fff;
    text-decoration:none;
    padding:8px 14px;
    border-radius:8px;
}
.navbar ul li a:hover{
    background:rgba(255,107,53,.25);
}

/* ================= OVERLAY ================= */
.navbar-overlay{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.7);
    display:none;
    z-index:998;
}
.navbar-overlay.show{display:block}

/* ================= MOBILE MENU ================= */
@media (max-width:991px){

    .mobile-nav-toggle{display:flex}

    .navbar ul{
        position:fixed;
        top:0;
        left:-280px;
        width:260px;
        height:100vh;
        background:linear-gradient(180deg,#0f172a,#020617);
        flex-direction:column;
        padding:90px 18px 30px;
        transition:0.4s ease;
        z-index:999;
    }
    .navbar ul.mobile-menu-active{left:0}

    .navbar ul li{margin-bottom:14px}

    .navbar ul li a{
        padding:14px 18px;
        font-size:15px;
        border-radius:14px;
        background:rgba(255,255,255,.06);
        transition:.25s;
    }
    .navbar ul li a:hover{
        background:rgba(255,107,53,.3);
        transform:translateX(6px);
    }

    /* HILANGKAN LOGO SAAT MENU TERBUKA */
    #header.menu-active .logo{
        display:none !important;
    }
}

/* ================= HAPUS SCROLL TO TOP ================= */
.scroll-to-top,
.scroll-top,
.back-to-top,
.btn-scroll-top,
#scrollTop{
    display:none !important;
    opacity:0 !important;
    visibility:hidden !important;
    pointer-events:none !important;
}

/* ================= HAPUS X TAMBAHAN ================= */
.close,
.btn-close,
.bi-x:not(#hamburgerIcon){
    display:none !important;
}

.main-content{margin-top:72px}
</style>
</head>

<body>

<header id="header">
<div class="header-content">

<button class="mobile-nav-toggle" id="mobileNavToggle">
    <i class="bi bi-list" id="hamburgerIcon"></i>
</button>

<a href="index.php" class="logo">
<?php if(!empty($footer['logo'])): ?>
<img src="uploads/footer/<?=htmlspecialchars($footer['logo'])?>">
<?php endif; ?>
<h1><?=htmlspecialchars($footer['nama_desa'] ?? 'Desa Pancaroba Kabupaten Kubu Raya')?></h1>
</a>

<nav class="navbar">
<ul id="navMenu">
<li><a href="index.php">Beranda</a></li>
<li><a href="profile.php">Profil Desa</a></li>
<li><a href="listing.php">Listing</a></li>
<li><a href="berita.php">Berita</a></li>
<li><a href="belanja.php">Belanja</a></li>
<li><a href="infografis.php">Infografis</a></li>
</ul>
</nav>

</div>
</header>

<div class="navbar-overlay" id="navbarOverlay"></div>

<div class="main-content">
<!-- Konten halaman -->
</div>

<script>
document.addEventListener('DOMContentLoaded',()=>{

const btn=document.getElementById('mobileNavToggle');
const menu=document.getElementById('navMenu');
const overlay=document.getElementById('navbarOverlay');
const icon=document.getElementById('hamburgerIcon');
const header=document.getElementById('header');

/* ===== HAPUS SCROLL TO TOP DARI DOM ===== */
document.querySelectorAll(
 '.scroll-to-top,.scroll-top,.back-to-top,.btn-scroll-top,#scrollTop'
).forEach(el=>el.remove());

function openMenu(){
    menu.classList.add('mobile-menu-active');
    overlay.classList.add('show');
    header.classList.add('menu-active');
    icon.className='bi bi-x';
    document.body.style.overflow='hidden';
}
function closeMenu(){
    menu.classList.remove('mobile-menu-active');
    overlay.classList.remove('show');
    header.classList.remove('menu-active');
    icon.className='bi bi-list';
    document.body.style.overflow='';
}

btn.addEventListener('click',()=>{
    menu.classList.contains('mobile-menu-active') ? closeMenu() : openMenu();
});
overlay.addEventListener('click',closeMenu);

window.addEventListener('resize',()=>{
    if(window.innerWidth>991) closeMenu();
});

});
</script>

</body>
</html>
