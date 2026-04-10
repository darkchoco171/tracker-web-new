<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Fokusin - Kelola Waktumu, Tingkatkan Fokusmu</title>
    <meta name="description" content="Aplikasi pelacak waktu dan produktivitas harian.">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/png" href="/logo-fokusin.ico">
    <!-- BOOTSTRAP CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/Assets/css/styles.css">
</head>
<body class="landing-body">
<header>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
      <div class="container">
        <a class="navbar-brand fw-bold" href="/">
          <img src="/logo-fokusin.ico" alt="Fokusin" width="32" class="me-2">FOKUSIN
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#fitur">Features</a></li>
            <li class="nav-item"><a class="nav-link" href="about">About</a></li>
            <li class="nav-item"><a class="nav-link" href="#kontak">Contact</a></li>
          </ul>
        </div>
      </div>
    </nav>
</header>
<!-- HERO SECTION -->
<section class="hero py-5">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 text-lg-start text-center mb-4 mb-lg-0">
        <h1 class="mb-3" style="font-size:2.5rem;font-weight:700;">Kelola Waktumu,<br>Tingkatkan Fokusmu<br>dengan Fokusin</h1>
        <p class="mb-4" style="font-size:1.15rem;">Aplikasi pelacak waktu dan produktivitas harian yang bikin kerja makin terarah dan efektif.</p>
        <a href="/auth/register" class="btn btn-fokusin btn-lg me-2">Mulai Gratis Sekarang</a>
        <a href="/dashboard-index" class="btn btn-outline-light btn-lg">Lihat Demo</a>
      </div>
      <div class="col-lg-6 text-center">
        <img src="/Assets/img/Add tasks-pana.svg" alt="Ilustrasi Fokusin" class="img-fluid" style="max-width:90%;min-width:260px;">
      </div>
    </div>
  </div>
</section>
<!-- FITUR SECTION -->
<section id="fitur" class="py-5">
  <div class="container">
    <h2 class="section-title text-center mb-5">Kenapa Fokusin?</h2>
    <div class="row g-4 fitur-unggulan justify-content-center">
      <div class="col-md-3 text-center">
        <i class="bi bi-clock-history audience-icon"></i>
        <h5 class="mt-3">Pelacakan Waktu Otomatis & Manual</h5>
        <p>Atur timer atau catat waktu secara manual dengan mudah.</p>
      </div>
      <div class="col-md-3 text-center">
        <i class="bi bi-alarm audience-icon"></i>
        <h5 class="mt-3">Mode Fokus Pomodoro</h5>
        <p>Teknik kerja 35/5 menit untuk bantu kamu tetap fokus tanpa stres.</p>
      </div>
      <div class="col-md-3 text-center">
        <i class="bi bi-bar-chart-line audience-icon"></i>
        <h5 class="mt-3">Statistik Visual</h5>
        <p>Grafik dan heatmap untuk melihat pola kerjamu setiap hari.</p>
      </div>
      <div class="col-md-3 text-center">
        <i class="bi bi-file-earmark-arrow-down audience-icon"></i>
        <h5 class="mt-3">Laporan Otomatis</h5>
        <p>Unduh laporan mingguan/bulanan dalam format PDF atau Excel.</p>
      </div>
    </div>
  </div>
</section>
<!-- AUDIENCE SECTION -->
<section id="pricing" class="py-5" style="background:#e9f6f9;">
  <div class="container">
    <h2 class="section-title text-center mb-5">Kenapa Fokusin?</h2>
    <div class="row g-4 justify-content-center">
      <div class="col-md-4 text-center">
        <div class="audience-icon mb-2" style="font-size:2.2rem;">🎓</div>
        <h6><b>Pelajar & Mahasiswa</b></h6>
        <p>Atur waktu belajar dan istirahat agar nggak burnout.</p>
      </div>
      <div class="col-md-4 text-center">
        <div class="audience-icon mb-2" style="font-size:2.2rem;">💼</div>
        <h6><b>Freelancer</b></h6>
        <p>Pantau proyek dan kerja lepas biar nggak kebablasan.</p>
      </div>
      <div class="col-md-4 text-center">
        <div class="audience-icon mb-2" style="font-size:2.2rem;">🧑‍💻</div>
        <h6><b>Pekerja Kantoran</b></h6>
        <p>Kelola waktu kerja dan break, capai target harian dengan lebih efisien.</p>
      </div>
    </div>
  </div>
</section>
<!-- CONTACT SECTION -->
<section id="kontak" class="py-5 bg-light">
  <div class="container">
    <h2 class="section-title text-center">Get In Touch</h2>
    <ul class="list-unstyled contact-list text-center">
      <li class="mb-2">✉️ Email: <a href="mailto:support@fokusin.id">support@fokusin.id</a></li>
      <li class="mb-2">📱 Instagram: <a href="https://instagram.com/fokusin.app" target="_blank">@fokusin.app</a></li>
      <li class="mb-2">📍 Dibuat dengan 💙 di Indonesia</li>
    </ul>
  </div>
</section>
<footer class="mt-5">
  <div class="container text-center small text-muted py-3">
    Made With Love By Fokusin All Right Reserved
  </div>
</footer>
<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 