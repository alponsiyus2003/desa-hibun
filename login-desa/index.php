<?php
session_start();
include '../config/db.php'; // karena file berada di /login-desa/

// Ambil logo terbaru dari tabel footer (logo yang diubah admin footer)
$footer_query = mysqli_query($conn, "SELECT logo FROM footer ORDER BY id DESC LIMIT 1");
$footer = mysqli_fetch_assoc($footer_query);
$logo = $footer['logo'] ?? '';
$logoPath = (!empty($logo)) ? "../uploads/footer/" . $logo : "";

// Jika di DB ada nama file tapi filenya tidak ada
if (!empty($logoPath) && !file_exists($logoPath)) {
  $logoPath = "";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Admin | Arsip Desa</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="icon" href="<?= !empty($logoPath) ? htmlspecialchars($logoPath) : '../assets/img/logo-desa.png'; ?>">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>

  <!-- LOTTIE (animasi background, aman untuk desktop & mobile) -->
  <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>

  <style>
    :root{
      --bg1:#0f2027;
      --bg2:#203a43;
      --bg3:#2c5364;
      --glass: rgba(255,255,255,.10);
      --stroke: rgba(255,255,255,.18);
      --text: rgba(255,255,255,.92);
      --muted: rgba(255,255,255,.68);
      --accent1:#00ff88;
      --accent2:#00d4ff;
    }

    body{
      min-height: 100vh;
      margin:0;
      font-family: 'Poppins', system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
      background: radial-gradient(1200px 600px at 20% 10%, rgba(0,212,255,.25), transparent 60%),
                  radial-gradient(1000px 500px at 80% 30%, rgba(0,255,136,.20), transparent 60%),
                  linear-gradient(-45deg, var(--bg1), var(--bg2), var(--bg3));
      background-size: 400% 400%;
      animation: bgMove 16s ease infinite;
      color: var(--text);
      display:flex;
      align-items:center;
      justify-content:center;
      padding: 40px 15px;
      overflow-x:hidden;
      position: relative;
    }

    @keyframes bgMove{
      0%{ background-position: 0% 50%;}
      50%{ background-position: 100% 50%;}
      100%{ background-position: 0% 50%;}
    }

    /* floating blobs */
    .blob{
      position: fixed;
      width: 420px;
      height: 420px;
      filter: blur(45px);
      opacity: .35;
      border-radius: 50%;
      z-index:0;
      animation: float 10s ease-in-out infinite;
      pointer-events:none;
    }
    .blob.b1{ background: rgba(0,212,255,.55); left:-140px; top:-120px; }
    .blob.b2{ background: rgba(0,255,136,.45); right:-160px; top:120px; animation-delay:1.5s; }
    .blob.b3{ background: rgba(255,107,157,.30); left: 20%; bottom:-160px; animation-delay:3s; }

    @keyframes float{
      0%,100%{ transform: translateY(0) translateX(0) scale(1); }
      50%{ transform: translateY(-25px) translateX(12px) scale(1.03); }
    }

    /* ================= ANIMASI BACKGROUND (AMAN: tidak ganggu form/captcha) ================= */
    .bg-anim{
      position: fixed;
      inset: 0;
      z-index: 0;
      pointer-events: none; /* penting */
      display:flex;
      align-items:center;
      justify-content:center;
      opacity: .18;
    }

    .bg-anim .anim-wrap{
      width: min(520px, 82vw);
      height: min(520px, 82vw);
      transform: translateY(18px);
      filter: drop-shadow(0 18px 35px rgba(0,0,0,.25));
      animation: animFloat 6s ease-in-out infinite;
    }

    @keyframes animFloat{
      0%,100% { transform: translateY(18px) scale(1); }
      50%     { transform: translateY(0px)  scale(1.03); }
    }

    /* Card login */
    .login-card{
      width: 100%;
      max-width: 440px;
      background: linear-gradient(135deg, var(--glass), rgba(255,255,255,.06));
      border: 1px solid var(--stroke);
      border-radius: 22px;
      padding: 28px 26px;
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      box-shadow: 0 20px 60px rgba(0,0,0,.35);
      position:relative;
      z-index:2; /* di atas animasi */
      transform: translateY(10px);
      animation: popIn .7s ease forwards;
    }

    @keyframes popIn{ to{ transform: translateY(0);} }

    /* Spotlight glow (desktop) */
    .login-card::before{
      content:"";
      position:absolute;
      inset:0;
      border-radius:22px;
      background: radial-gradient(650px circle at var(--mx, 50%) var(--my, 35%),
                  rgba(255,255,255,.18), transparent 48%);
      pointer-events:none;
      opacity:.85;
    }

    .brand{
      display:flex;
      align-items:center;
      justify-content:center;
      flex-direction:column;
      margin-bottom: 14px;
      gap: 12px;
    }

    .logo-wrap{
      width: 86px;
      height: 86px;
      border-radius: 18px;
      background: rgba(255,255,255,.12);
      border: 1px solid rgba(255,255,255,.22);
      display:flex;
      align-items:center;
      justify-content:center;
      overflow:hidden;
      box-shadow: 0 10px 25px rgba(0,0,0,.25);
      position:relative;
    }

    .logo-wrap::after{
      content:'';
      position:absolute;
      inset:-40%;
      background: linear-gradient(45deg, transparent, rgba(255,255,255,.25), transparent);
      transform: rotate(25deg);
      animation: shimmer 2.8s ease-in-out infinite;
    }

    @keyframes shimmer{
      0%{ transform: translateX(-40%) rotate(25deg); opacity:0; }
      35%{ opacity:.9; }
      60%{ opacity:.6; }
      100%{ transform: translateX(40%) rotate(25deg); opacity:0; }
    }

    .logo-wrap img{
      width: 100%;
      height: 100%;
      object-fit: contain;
      background: white;
      padding: 10px;
      z-index:1;
    }

    .fallback-icon{
      font-size: 34px;
      color: rgba(255,255,255,.75);
      z-index:1;
    }

    .title{
      text-align:center;
      font-weight: 800;
      letter-spacing: .5px;
      margin: 6px 0 0;
      font-size: 18px;
    }
    .subtitle{
      text-align:center;
      color: var(--muted);
      font-size: 13px;
      margin-bottom: 12px;
    }

    .input-wrap{ position:relative; margin-bottom: 14px; }
    .input-wrap i{
      position:absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: rgba(255,255,255,.75);
      z-index:2;
    }

    .form-control{
      background: rgba(255,255,255,.10);
      border: 1px solid rgba(255,255,255,.18);
      color: var(--text);
      height: 46px;
      border-radius: 14px;
      padding-left: 44px;
      box-shadow: none;
    }
    .form-control::placeholder{ color: rgba(255,255,255,.55); }
    .form-control:focus{
      background: rgba(255,255,255,.14);
      border-color: rgba(0,212,255,.55);
      box-shadow: 0 0 0 .2rem rgba(0,212,255,.15);
      color: var(--text);
    }

    .btn-login{
      height: 46px;
      border-radius: 14px;
      font-weight: 700;
      border: none;
      background: linear-gradient(135deg, var(--accent1), var(--accent2));
      color: #061014;
      box-shadow: 0 12px 28px rgba(0,255,136,.18);
      transition: .25s;
    }
    .btn-login:hover{
      transform: translateY(-2px);
      box-shadow: 0 16px 35px rgba(0,212,255,.22);
    }

    #passwordError{ margin-top:6px; color:#ffb3b3; font-size: 13px; }

    .captcha-wrap{
      display:flex;
      justify-content:center;
      margin: 12px 0 14px;
    }

    .mini-footer{
      text-align:center;
      margin-top: 14px;
      color: rgba(255,255,255,.65);
      font-size: 13px;
    }

    @media(max-width:520px){
      .bg-anim{ opacity: .12; }
      .bg-anim .anim-wrap{
        width: 280px;
        height: 280px;
        transform: translateY(10px);
      }
    }

    @media(max-width:420px){
      .login-card{ padding: 22px 18px; }
    }

    @media (prefers-reduced-motion: reduce) {
      body { animation: none; }
      .blob { animation: none; }
      .bg-anim .anim-wrap { animation: none; }
    }
  </style>
</head>

<body>
  <div class="blob b1"></div>
  <div class="blob b2"></div>
  <div class="blob b3"></div>

  <!-- Animasi background (AMAN: tidak ganggu klik form/captcha) -->
  <div class="bg-anim">
    <div class="anim-wrap">
      <lottie-player
        src="https://assets10.lottiefiles.com/packages/lf20_touohxv0.json"
        background="transparent"
        speed="1"
        loop
        autoplay>
      </lottie-player>
    </div>
  </div>

  <div class="login-card">
    <form method="POST" action="">
      <div class="brand">
        <div class="logo-wrap">
          <?php if (!empty($logoPath)): ?>
            <img src="<?= htmlspecialchars($logoPath); ?>" alt="Logo Desa"
              onerror="this.style.display='none'; this.parentElement.querySelector('.fallback-icon').style.display='block';">
            <i class="fas fa-building fallback-icon" style="display:none;"></i>
          <?php else: ?>
            <i class="fas fa-building fallback-icon"></i>
          <?php endif; ?>
        </div>
        <div class="title">LOGIN ADMIN</div>
        <div class="subtitle">Masuk menggunakan akun admin yang sudah terdaftar</div>
      </div>

      <div class="input-wrap">
        <i class="fas fa-user"></i>
        <input type="text" name="username" class="form-control" placeholder="Nama Pengguna" required>
      </div>

      <div class="input-wrap">
        <i class="fas fa-lock"></i>
        <input type="password" name="password" id="passwordInput" class="form-control" placeholder="Kata Sandi" required minlength="6">
        <div id="passwordError"></div>
      </div>

      <div class="captcha-wrap">
        <div class="g-recaptcha" data-sitekey="6LdOrXwrAAAAADU-Tp3dBA61g3jPisKheGt6JEsl"></div>
      </div>

      <button type="submit" class="btn btn-login w-100">
        <i class="fas fa-right-to-bracket me-2"></i> Masuk
      </button>
    </form>

    <div class="mini-footer">© <?= date('Y'); ?> Desa. All Rights Reserved.</div>
  </div>

  <script>
    // Validasi password minimal 6 karakter
    document.getElementById('passwordInput').addEventListener('input', function () {
      var password = this.value;
      var errorBox = document.getElementById('passwordError');
      errorBox.textContent = password.length < 6 ? 'Password minimal 6 karakter' : '';
    });

    // Spotlight glow mengikuti mouse (desktop)
    const card = document.querySelector('.login-card');
    if(card){
      card.addEventListener('mousemove', (e) => {
        const r = card.getBoundingClientRect();
        const x = ((e.clientX - r.left) / r.width) * 100;
        const y = ((e.clientY - r.top) / r.height) * 100;
        card.style.setProperty('--mx', x + '%');
        card.style.setProperty('--my', y + '%');
      });
    }
  </script>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username = mysqli_real_escape_string($conn, $_POST['username']);
  $password = sha1($_POST['password']);

  // reCAPTCHA
  $secretKey = "6LdOrXwrAAAAALcz0sZBPh2kMtMghcUpUAxhKWqy";
  $recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';
  $remoteIp = $_SERVER['REMOTE_ADDR'];

  $verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secretKey&response=$recaptchaResponse&remoteip=$remoteIp");
  $responseKeys = json_decode($verify, true);

  if (empty($responseKeys["success"])) {
    echo "<script>
      Swal.fire('Verifikasi Gagal', 'Silakan centang reCAPTCHA untuk lanjut.', 'error');
      setTimeout(() => window.location.replace('index.php'), 2500);
    </script>";
    exit;
  }

  $sql = mysqli_query($conn, "SELECT * FROM tb_admin WHERE username='$username' AND password='$password' AND aktif='Y'");
  $data = mysqli_fetch_array($sql);

  if ($data) {
    $_SESSION['admin'] = $data['id_admin'];
    $_SESSION['admin_id'] = $data['id_admin'];
    $_SESSION['admin_nama'] = $data['nama_lengkap'];

    echo "<script>
      Swal.fire('{$data['nama_lengkap']}', 'Login berhasil', 'success');
      setTimeout(() => window.location.replace('../petugas/dashboard.php'), 2500);
    </script>";
  } else {
    echo "<script>
      Swal.fire('Login Gagal', 'Username atau password salah', 'error');
    </script>";
  }
}
?>
</body>
</html>
