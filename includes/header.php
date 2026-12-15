<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'PTSP BMKG Kalimantan Barat';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Portal informasi cuaca dan layanan Stasiun Meteorologi Kelas I Supadio, BMKG Kalimantan Barat.">
  <title><?= e($pageTitle) ?> | BMKG Supadio</title>
  <link rel="stylesheet" href="assets/css/theme.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=person">
  <!-- USERWAY ACCESSIBILITY WIDGET -->
  <script>
  (function(d) {
      var s = d.createElement("script");
      s.setAttribute("data-position", "5");
      s.setAttribute("data-mobile", "true");
      s.setAttribute("data-account", "pitEWf75EJ");
      s.setAttribute("src", "https://cdn.userway.org/widget.js");
      (d.head || d.documentElement).appendChild(s);
  })(document);
  </script>
  <!-- AKHIR USERWAY -->

  <!-- ========================================== -->
  <!-- CSS MEGA MENU INTERAKTIF & MODERN          -->
  <!-- ========================================== -->
  <style>
    /* ========================================== */
    /* TOPBAR STYLES (INTERNAL FOR RELIABILITY)   */
    /* ========================================== */
    .topbar {
      background: #222222 !important;
      color: #ffffff !important;
      font-size: 11px !important;
      font-weight: 500 !important;
      padding: 8px clamp(18px, 4vw, 48px) !important;
      border-bottom: 1px solid #333333 !important;
      width: 100% !important;
      display: flex !important;
      justify-content: space-between !important;
      align-items: center !important;
      box-sizing: border-box !important;
      margin: 0 !important;
    }

    .topbar-left, .topbar-right {
      display: flex !important;
      align-items: center !important;
      white-space: nowrap !important;
    }

    .topbar-date, .topbar-link {
      color: #ffffff !important;
      text-decoration: none !important;
      font-weight: 600 !important;
      opacity: 1 !important;
    }

    #topbar-clock {
      color: #00ff00 !important;
      font-weight: 700 !important;
      margin-left: 8px !important;
      font-family: 'Monaco', 'Consolas', monospace !important;
    }

    @media (max-width: 768px) {
      .topbar {
        padding: 8px 15px !important;
        justify-content: space-between !important;
      }
      .topbar-date, .topbar-link {
        font-size: 9px !important;
      }
    }

    /* Mengatur Navigasi Utama */
    .site-header { position: sticky; top: 0; z-index: 1000; }
    .main-nav { position: static; display: flex; align-items: center; height: 100%; }
    .main-nav > ul { display: flex; list-style: none; margin: 0; padding: 0; gap: 24px; align-items: center; height: 100%; }
    
    /* Item Menu Utama */
    .main-nav > ul > li { 
        position: relative; /* Diubah ke relative agar dropdown menempel pada menu ini */
        height: 100%; 
        display: flex; 
        align-items: center; 
    } 
    .main-nav > ul > li > a { 
        text-decoration: none; 
        color: #ffffff; 
        font-weight: 600; 
        font-size: 13.5px; 
        text-transform: uppercase; 
        padding: 10px 0; 
        display: flex; 
        align-items: center; 
        gap: 6px; 
        transition: color 0.3s, opacity 0.3s;
        opacity: 0.9;
    }
    .main-nav > ul > li > a:hover { opacity: 1; color: #79d1fb; }
    
    /* PANAH DROPDOWN SVG MODERN */
    .nav-arrow { transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1); margin-top: 1px; }
    .mega-menu-item:hover > a .nav-arrow { transform: rotate(180deg); color: #79d1fb; }
    
    /* ======================================= */
    /* KOTAK MEGA MENU (TIDAK TERPOTONG)       */
    /* ======================================= */
    .dropdown-menu { 
        visibility: hidden; 
        opacity: 0; 
        position: absolute; 
        top: 100%; 
        right: -10px; /* Menempel di sisi kanan menu yang diklik */
        left: auto;
        margin: 15px 0 0 0; 
        background: #ffffff; 
        box-shadow: 0 20px 40px -10px rgba(0,0,0,0.15), 0 0 1px rgba(0,0,0,0.1); 
        border: 1px solid #e2e8f0; 
        border-radius: 16px; 
        padding: 30px 40px; 
        z-index: 1001; 
        width: max-content; /* Lebar menyesuaikan konten di dalamnya */
        max-width: 90vw; /* Batas maksimal agar tidak melebihi layar */
        transform: translateY(15px); 
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        pointer-events: none;
    }

    /* Jembatan Transparan (Mencegah kursor hilang) */
    .dropdown-menu::before {
        content: '';
        position: absolute;
        top: -25px; /* Menutup area dari kotak ke teks menu */
        left: 0;
        right: 0;
        height: 25px;
        background: transparent;
    }

    /* Segitiga Penunjuk ke Teks Menu */
    .dropdown-menu::after {
        content: '';
        position: absolute;
        top: -9px;
        right: 35px; /* Posisi horizontal segitiga penunjuk */
        width: 18px;
        height: 18px;
        background: #ffffff;
        border-left: 1px solid #e2e8f0;
        border-top: 1px solid #e2e8f0;
        transform: rotate(45deg);
        border-radius: 2px;
    }
    
    .mega-menu-item:hover .dropdown-menu { 
        visibility: visible; 
        opacity: 1; 
        transform: translateY(0); 
        pointer-events: auto;
    }

    /* GRID MENU */
    .mega-menu-content .row { display: flex; gap: 30px; flex-wrap: wrap; text-align: left; }
    .col-md-3, .col-md-4 { flex: 1; min-width: 200px; display: flex; flex-direction: column; gap: 20px; }
    
    /* Tipografi Kategori Menu */
    .mega-menu-content ul { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 4px; }
    .mega-menu-title { 
        font-weight: 800; 
        color: #0f172a; 
        font-size: 12px; 
        text-transform: uppercase; 
        letter-spacing: 0.5px;
        border-bottom: 2px solid #f1f5f9; 
        padding-bottom: 8px; 
        margin-bottom: 6px;
        display: block;
    }
    .mega-menu-title a { color: inherit; text-decoration: none; }
    .mega-menu-title a:hover { color: #1454df; }
    
    /* Link Sub-menu */
    .mega-menu-content ul li a { 
        text-decoration: none; 
        color: #475569; 
        font-size: 13.5px; 
        font-weight: 500;
        display: block; 
        padding: 8px 12px; 
        border-radius: 6px;
        transition: all 0.2s ease; 
        margin-left: -12px;
        text-transform: none; /* Memastikan huruf tidak kapital semua */
    }
    .mega-menu-content ul li a:hover { 
        color: #1454df; 
        background: #f8fafc;
        transform: translateX(4px); 
    }
    
    /* ======================================= */
    /* IKON & KARTU INFO MODERN                */
    /* ======================================= */
    .info-card {
        background: linear-gradient(145deg, #f8fafc, #f1f5f9);
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 24px;
        text-align: left;
        display: flex;
        flex-direction: column;
        height: 100%;
        box-sizing: border-box;
    }
    
    /* Lingkaran Ikon Modern */
    .icon-modern {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        height: 52px;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 14px;
        margin-bottom: 16px;
        box-shadow: 0 4px 10px rgba(37, 99, 235, 0.1);
    }
    .icon-modern svg { width: 28px; height: 28px; }

    .info-card h3 { font-size: 16px; margin: 0 0 8px 0; color: #0f172a; font-weight: 800; }
    .info-card span { font-size: 12.5px; color: #64748b; line-height: 1.5; margin-bottom: 24px; display: block; }
    
    .btn-selengkapnya { 
        background: #2563eb; 
        color: #fff !important; 
        border: none; 
        padding: 10px 16px; 
        border-radius: 8px; 
        font-size: 13px; 
        font-weight: 700; 
        text-align: center;
        cursor: pointer; 
        text-decoration: none; 
        margin-top: auto; 
        transition: all 0.3s ease; 
        box-shadow: 0 4px 10px rgba(37, 99, 235, 0.2);
    }
    .btn-selengkapnya:hover { 
        background: #1d4ed8; 
        box-shadow: 0 6px 15px rgba(37, 99, 235, 0.3);
        transform: translateY(-2px);
    }

    /* Responsif Mobile Menu */
    @media (max-width: 1024px) {
        .main-nav > ul { flex-direction: column; background: #0f172a; position: absolute; top: 100%; left: 0; width: 100%; padding: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); display: none; align-items: flex-start; height: auto; z-index: 1000;}
        .main-nav.active > ul { display: flex; }
        .main-nav > ul > li { width: 100%; position: static; } /* Kembalikan ke static untuk mobile */
        .dropdown-menu { display: none; position: relative; top: 0; right: 0; margin: 10px 0; transform: none; width: 100%; max-width: none; box-shadow: none; padding: 15px; border: none; border-left: 2px solid #334155; border-radius: 0; background: transparent; }
        .dropdown-menu::before, .dropdown-menu::after { display: none; } /* Sembunyikan jembatan dan panah di mobile */
        .mega-menu-item:hover .dropdown-menu, .mega-menu-item.active .dropdown-menu { display: block; pointer-events: auto; }
        .mega-menu-content .row { flex-direction: column; gap: 20px; }
        .mega-menu-title { color: #fff; border-color: #334155; }
        .mega-menu-content ul li a { color: #cbd5e1; }
        .mega-menu-content ul li a:hover { color: #79d1fb; background: rgba(255,255,255,0.05); }
        .info-card { background: rgba(255,255,255,0.05); border-color: #334155; }
        .info-card h3, .info-card span { color: #f8fafc; }
        .icon-modern { background: rgba(37, 99, 235, 0.2); color: #79d1fb; }
    }
  </style>
</head>
<body>
<?php include __DIR__ . '/topbar.php'; ?>
<header class="site-header">
  <a class="brand" href="index.php" aria-label="Beranda PTSP BMKG Kalimantan Barat">
    <img class="brand-logo" src="assets/img/logo-bmkg.png" alt="Logo BMKG">
    <span class="brand-copy">
      <strong>Pelayanan Terpadu Satu Pintu Online</strong>
      <small>BMKG Provinsi Kalimantan Barat</small>
    </span>
  </a>

  <button class="menu-toggle" id="menu-toggle-btn" aria-label="Buka menu" aria-expanded="false" aria-controls="main-nav">&#9776;</button>

  <?php include __DIR__ . '/navbar.php'; ?>
</header>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('menu-toggle-btn');
    const mainNav = document.getElementById('main-nav');
    
    if (toggleBtn && mainNav) {
        toggleBtn.addEventListener('click', function(e) {
            e.preventDefault();
            mainNav.classList.toggle('active');
        });
    }

    if(window.innerWidth <= 1024) {
        const megaItems = document.querySelectorAll('.mega-menu-item > a');
        megaItems.forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                const parent = this.parentElement;
                parent.classList.toggle('active');
            });
        });
    }
});
</script>

<main>
