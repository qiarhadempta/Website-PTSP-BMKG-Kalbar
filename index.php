<?php
$pageTitle = 'Beranda — PTSP Online BMKG Provinsi Kalimantan Barat';
if (file_exists(__DIR__ . '/includes/header.php')) {
    include __DIR__ . '/includes/header.php';
}

if (!function_exists('e')) {
    function e(string $value): string {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}

// 1. Data Slide Hero
$heroSlides = [
    [
        'gambar' => '/ptsp/img/animasi/animasi-slider-21.jpg',
        'judul' => 'Pelayanan Terpadu Satu Pintu Online',
        'subjudul' => 'Kami melayani permintaan data dan informasi Meteorologi, Klimatologi, dan Geofisika (MKG) dengan sepenuh hati.',
    ],
    [
        'gambar' => '/ptsp/img/animasi/animasi-slider-31.jpg',
        'judul' => 'Ajukan Permohonan Data Secara Online',
        'subjudul' => 'Pilih layanan permohonan data Rp.0,- atau berbayar sesuai kebutuhan Anda langsung dari halaman ini.',
    ],
];

// 2. Data 2 Kartu Permohonan Data (ganti URL dengan link Google Form asli)
$kartuPermohonan = [
    [
        'tipe' => 'gratis',
        'label' => 'Tarif Rp.0,-',
        'judul' => 'Pengajuan Permohonan Data Rp.0,-',
        'deskripsi' => 'Untuk kegiatan pendidikan dan penelitian nonkomersial, kegiatan pemerintah atau pemerintah daerah atas kerja sama dengan badan, kegiatan penanggulangan bencana, kegiatan pertahanan dan keamanan, kegiatan keagamaan, kegiatan sosial, dan kegiatan dalam rangka memenuhi kewajiban/komitmen internasional.',
        'cta' => 'Isi Formulir Rp.0,-',
        'url' => 'https://docs.google.com/forms/d/e/1FAIpQLSc0qpcdzv00v2j7mWwLhVztHVthkaW08aSiDJoNn-Bo-n0MXA/viewform',
    ],
    [
        'tipe' => 'berbayar',
        'label' => 'PNBP / Berbayar',
        'judul' => 'Pengajuan Permohonan Data Berbayar',
        'deskripsi' => 'Untuk klaim asuransi, kegiatan proyek, kegiatan penelitian komersial, dan kegiatan selain yang terdapat pada permohonan data dan informasi Rp.0,-.',
        'cta' => 'Isi Formulir Berbayar',
        'url' => 'https://docs.google.com/forms/d/e/1FAIpQLSfyQ93iAlOs3RsqT85JiRCIJMRqOicWh1ByKhSPrWS8z4Vtgg/viewform',
    ],
];

// 3. Data 8 UPT BMKG Kalbar (lengkapi alamat, koordinat, elevasi, telp, dan wa untuk 7 UPT lainnya)
$daftarUpt = [
    [
        'nama' => 'Stamet Supadio',
        'nama_lengkap' => 'Stasiun Meteorologi Kelas I Supadio - Pontianak',
        'lokasi' => 'Kubu Raya',
        'foto' => '/ptsp/img/upt/supadio.jpg',
        'alamat' => 'Jl. Adi Sucipto Km. 17 Bandara Supadio Pontianak, Kec. Sungai Raya, Kab. Kubu Raya, Kalimantan Barat',
        'koordinat' => '0.0753° LS dan 109.1908° BT',
        'elevasi' => '3 meter dpl',
        'telp' => '(0561) 721-142',
        'wa' => '08115711567',
        'maps_query' => 'Stasiun Meteorologi Supadio Pontianak',
    ],
    [
        'nama' => 'Staklim Kalbar',
        'nama_lengkap' => 'Stasiun Klimatologi Kelas II Kalimantan Barat',
        'lokasi' => 'Mempawah',
        'foto' => '/ptsp/img/upt/mempawah.jpg',
        'alamat' => 'Lengkapi alamat Staklim Kalbar, Mempawah',
        'koordinat' => '-',
        'elevasi' => '-',
        'telp' => '-',
        'wa' => '-',
        'maps_query' => 'Stasiun Klimatologi Kalimantan Barat Mempawah',
    ],
    [
        'nama' => 'Stamet Tebelian',
        'nama_lengkap' => 'Stasiun Meteorologi Tebelian - Sintang',
        'lokasi' => 'Sintang',
        'foto' => '/ptsp/img/upt/sintang-nu.jpg',
        'alamat' => 'Lengkapi alamat Stamet Tebelian, Sintang',
        'koordinat' => '-',
        'elevasi' => '-',
        'telp' => '-',
        'wa' => '-',
        'maps_query' => 'Stasiun Meteorologi Tebelian Sintang',
    ],
    [
        'nama' => 'Stamet Rahadi Oesman',
        'nama_lengkap' => 'Stasiun Meteorologi Rahadi Oesman - Ketapang',
        'lokasi' => 'Ketapang',
        'foto' => '/ptsp/img/upt/ketapang.jpg',
        'alamat' => 'Lengkapi alamat Stamet Rahadi Oesman, Ketapang',
        'koordinat' => '-',
        'elevasi' => '-',
        'telp' => '-',
        'wa' => '-',
        'maps_query' => 'Stasiun Meteorologi Rahadi Oesman Ketapang',
    ],
    [
        'nama' => 'Stamet Pangsuma',
        'nama_lengkap' => 'Stasiun Meteorologi Pangsuma - Putussibau',
        'lokasi' => 'Putussibau',
        'foto' => '/ptsp/img/upt/putussibau.jpg',
        'alamat' => 'Lengkapi alamat Stamet Pangsuma, Putussibau',
        'koordinat' => '-',
        'elevasi' => '-',
        'telp' => '-',
        'wa' => '-',
        'maps_query' => 'Stasiun Meteorologi Pangsuma Putussibau',
    ],
    [
        'nama' => 'Stamet Paloh',
        'nama_lengkap' => 'Stasiun Meteorologi Paloh - Sambas',
        'lokasi' => 'Sambas',
        'foto' => '/ptsp/img/upt/paloh.jpg',
        'alamat' => 'Lengkapi alamat Stamet Paloh, Sambas',
        'koordinat' => '-',
        'elevasi' => '-',
        'telp' => '-',
        'wa' => '-',
        'maps_query' => 'Stasiun Meteorologi Paloh Sambas',
    ],
    [
        'nama' => 'Stamet Nanga Pinoh',
        'nama_lengkap' => 'Stasiun Meteorologi Nanga Pinoh - Melawi',
        'lokasi' => 'Melawi',
        'foto' => '/ptsp/img/upt/pinoh.jpg',
        'alamat' => 'Lengkapi alamat Stamet Nanga Pinoh, Melawi',
        'koordinat' => '-',
        'elevasi' => '-',
        'telp' => '-',
        'wa' => '-',
        'maps_query' => 'Stasiun Meteorologi Nanga Pinoh Melawi',
    ],
    [
        'nama' => 'Stamar Pontianak',
        'nama_lengkap' => 'Stasiun Meteorologi Maritim Pontianak',
        'lokasi' => 'Pontianak',
        'foto' => '/ptsp/img/upt/stamar.jpg',
        'alamat' => 'Lengkapi alamat Stamar Pontianak',
        'koordinat' => '-',
        'elevasi' => '-',
        'telp' => '-',
        'wa' => '-',
        'maps_query' => 'Stasiun Meteorologi Maritim Pontianak',
    ],
];
?>

<style>
  :root {
    --navy: #071d49;
    --blue: #1454df;
    --blue2: #087fca;
    --green: #059669;
    --green-dark: #047857;
    --ink: #15233d;
    --muted: #64748b;
    --line: #e2e8f0;
    --surface: #ffffff;
    --bg: #f4f6f9;
    --radius: 18px;
  }

  * { box-sizing: border-box; }

  body {
    margin: 0;
    font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
    background: var(--bg);
    color: var(--ink);
  }

  .ptsp-container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
  }

  /* === 1. HERO SLIDER === */
  .ptsp-hero {
    position: relative;
    background: var(--navy);
    color: #fff;
    overflow: hidden;
    min-height: 400px;
  }
  .hero-slide {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.7s ease;
  }
  .hero-slide.active {
    opacity: 1;
    pointer-events: auto;
    position: relative;
    min-height: 400px;
  }
  .hero-slide-bg {
    position: absolute;
    inset: 0;
    background-size: cover;
    background-position: center;
    opacity: 0.42;
  }
  .hero-slide-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, rgba(7, 29, 73, 0.9) 0%, rgba(7, 29, 73, 0.45) 100%);
  }
  .hero-slide-content {
    position: relative;
    z-index: 2;
    max-width: 680px;
    padding: 4.5rem 0 6.5rem;
  }
  
  .hero-slide-content h1 {
    margin: 0 0 0.85rem;
    font-size: clamp(1.9rem, 4vw, 3rem);
    line-height: 1.15;
    font-weight: 800;
  }
  .hero-slide-content p {
    margin: 0;
    font-size: 1.05rem;
    line-height: 1.65;
    color: rgba(255, 255, 255, 0.88);
  }
  .hero-dots {
    position: absolute;
    left: 50%;
    bottom: 4.2rem;
    transform: translateX(-50%);
    z-index: 5;
    display: flex;
    gap: 0.5rem;
  }
  .hero-dot {
    width: 10px;
    height: 10px;
    border-radius: 999px;
    border: none;
    background: rgba(255, 255, 255, 0.4);
    cursor: pointer;
    transition: all 0.25s;
  }
  .hero-dot.active {
    width: 28px;
    background: #fff;
  }

  /* === 2. DUA KARTU PERMOHONAN DATA === */
  .permohonan-section {
    position: relative;
    z-index: 10;
    margin-top: -3.5rem;
    padding-bottom: 3rem;
  }
  .permohonan-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1.5rem;
  }
  .permohonan-card {
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: var(--radius);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    text-decoration: none;
    color: inherit;
    box-shadow: 0 14px 34px rgba(7, 29, 73, 0.08);
    transition: transform 0.22s ease, box-shadow 0.22s ease;
  }
  .permohonan-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 40px rgba(7, 29, 73, 0.14);
  }
  .permohonan-head {
    padding: 1.1rem 1.5rem;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
  }
  .permohonan-card.is-gratis .permohonan-head {
    background: linear-gradient(135deg, var(--blue) 0%, var(--blue2) 100%);
  }
  .permohonan-card.is-berbayar .permohonan-head {
    background: linear-gradient(135deg, var(--green) 0%, #10b981 100%);
  }
  .permohonan-head h2 {
    margin: 0;
    font-size: 1.05rem;
    font-weight: 700;
    letter-spacing: 0.01em;
  }
  .permohonan-badge {
    font-size: 0.72rem;
    font-weight: 700;
    background: rgba(255, 255, 255, 0.22);
    padding: 0.25rem 0.65rem;
    border-radius: 999px;
    white-space: nowrap;
  }
  .permohonan-body {
    padding: 1.4rem 1.5rem 1.5rem;
    display: flex;
    flex-direction: column;
    flex: 1;
    gap: 1.25rem;
  }
  .permohonan-body p {
    margin: 0;
    font-size: 0.93rem;
    line-height: 1.65;
    color: var(--muted);
    flex: 1;
  }
  .permohonan-cta {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.9rem;
    font-weight: 700;
  }
  .permohonan-card.is-gratis .permohonan-cta { color: var(--blue); }
  .permohonan-card.is-berbayar .permohonan-cta { color: var(--green-dark); }

  /* === SECTION BOX UMUM === */
  .ptsp-section {
    padding: 0 0 2.5rem;
  }
  .section-box {
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: var(--radius);
    padding: 1.75rem;
    box-shadow: 0 8px 24px rgba(7, 29, 73, 0.04);
  }
  .section-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-bottom: 1rem;
    margin-bottom: 1.5rem;
    border-bottom: 1px solid var(--line);
  }
  .section-head h2 {
    margin: 0;
    font-size: 1.25rem;
    color: var(--navy);
  }
  .section-head span {
    font-size: 0.84rem;
    color: var(--muted);
    font-weight: 600;
  }

  /* === 3. GRID 8 UPT BMKG KALBAR === */
  .upt-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1.25rem;
  }
  .upt-card {
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 14px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    text-align: center;
    transition: transform 0.2s, border-color 0.2s, box-shadow 0.2s;
  }
  .upt-card:hover {
    transform: translateY(-3px);
    border-color: var(--blue);
    box-shadow: 0 10px 24px rgba(7, 29, 73, 0.08);
  }
  .upt-media {
    width: 100%;
    height: 155px;
    background: #e2e8f0;
    overflow: hidden;
  }
  .upt-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }
  .upt-body {
    padding: 1rem;
    display: flex;
    flex-direction: column;
    flex: 1;
    gap: 0.25rem;
  }
  .upt-body h3 {
    margin: 0;
    font-size: 0.98rem;
    color: var(--navy);
  }
  .upt-body p {
    margin: 0 0 0.9rem;
    font-size: 0.84rem;
    color: var(--muted);
  }
  .upt-btn {
    margin-top: auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.35rem;
    width: 100%;
    padding: 0.5rem 0.9rem;
    border-radius: 8px;
    border: none;
    background: var(--blue2);
    color: #fff;
    font-family: inherit;
    font-size: 0.84rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
  }
  .upt-btn:hover { background: var(--blue); }

  /* === 4. KONTAK & PETA === */
  .kontak-grid {
    display: grid;
    grid-template-columns: 1fr 1.35fr;
    gap: 2rem;
    align-items: stretch;
  }
  .kontak-info h3 {
    margin: 0 0 0.85rem;
    font-size: 1.08rem;
    color: var(--navy);
    line-height: 1.4;
  }
  .kontak-list {
    list-style: none;
    padding: 0;
    margin: 0 0 1.5rem;
    display: flex;
    flex-direction: column;
    gap: 0.7rem;
    font-size: 0.93rem;
    color: var(--muted);
    line-height: 1.55;
  }
  .kontak-list strong { color: var(--ink); }
  .kontak-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.35rem;
    border-radius: 999px;
    background: var(--blue);
    color: #fff;
    font-size: 0.9rem;
    font-weight: 600;
    text-decoration: none;
    box-shadow: 0 8px 18px rgba(20, 84, 223, 0.25);
    transition: background 0.2s, transform 0.2s;
  }
  .kontak-btn:hover {
    background: var(--blue2);
    transform: translateY(-2px);
  }
  .kontak-map {
    width: 100%;
    min-height: 300px;
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid var(--line);
    background: #e2e8f0;
  }
  .kontak-map iframe {
    width: 100%;
    height: 100%;
    border: 0;
    display: block;
  }

  /* === MODAL POP-UP PROFIL UPT === */
  .upt-modal-backdrop {
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(7, 29, 73, 0.6);
    backdrop-filter: blur(3px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1rem;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.25s ease;
  }
  .upt-modal-backdrop.open {
    opacity: 1;
    pointer-events: auto;
  }
  .upt-modal {
    width: 100%;
    max-width: 1060px;
    max-height: 90vh;
    background: var(--surface);
    border-radius: 18px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: 0 24px 60px rgba(7, 29, 73, 0.28);
    transform: translateY(18px) scale(0.98);
    transition: transform 0.25s ease;
  }
  .upt-modal-backdrop.open .upt-modal {
    transform: translateY(0) scale(1);
  }
  .upt-modal-header {
    padding: 1rem 1.5rem;
    border-bottom: 1px solid var(--line);
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .upt-modal-header h2 {
    margin: 0;
    font-size: 1.05rem;
    color: var(--muted);
    font-weight: 700;
  }
  .upt-modal-close {
    border: none;
    background: transparent;
    font-size: 1.5rem;
    line-height: 1;
    color: var(--muted);
    cursor: pointer;
    padding: 0.25rem;
  }
  .upt-modal-close:hover { color: var(--navy); }
  .upt-modal-body {
    padding: 1.5rem;
    overflow-y: auto;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.25rem;
  }
  .upt-col-card {
    background: var(--surface);
    border: 1px solid var(--line);
    border-left: 3px solid var(--blue);
    border-radius: 12px;
    padding: 1.15rem;
    display: flex;
    flex-direction: column;
    gap: 0.9rem;
  }
  .upt-col-card h3 {
    margin: 0;
    font-size: 1.02rem;
    color: var(--navy);
    line-height: 1.4;
  }
  .upt-modal-photo {
    width: 100%;
    height: 220px;
    object-fit: cover;
    border-radius: 8px;
    background: #e2e8f0;
  }
  .upt-info-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 0.8rem;
    font-size: 0.9rem;
    color: var(--muted);
    line-height: 1.5;
  }
  .upt-info-list li {
    display: flex;
    align-items: flex-start;
    gap: 0.65rem;
  }
  .upt-info-list svg {
    flex-shrink: 0;
    color: var(--navy);
    margin-top: 2px;
  }
  .upt-wa-link {
    color: var(--blue);
    font-weight: 600;
    text-decoration: none;
  }
  .upt-wa-link:hover { text-decoration: underline; }
  .upt-map-frame {
    width: 100%;
    height: 215px;
    border-radius: 8px;
    border: 1px solid var(--line);
    background: #e2e8f0;
  }
  .upt-open-maps {
    align-self: flex-start;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--blue);
    text-decoration: none;
    padding: 0.4rem 0.75rem;
    border-radius: 8px;
    background: #eef4ff;
  }
  .upt-open-maps:hover { background: #dbeafe; }
  .upt-modal-footer {
    padding: 0.9rem 1.5rem;
    border-top: 1px solid var(--line);
    display: flex;
    justify-content: flex-end;
  }
  .btn-close-modal {
    padding: 0.5rem 1.25rem;
    border-radius: 8px;
    border: none;
    background: #64748b;
    color: #fff;
    font-size: 0.88rem;
    font-weight: 600;
    cursor: pointer;
  }
  .btn-close-modal:hover { background: #475569; }

  /* === RESPONSIVE === */
  @media (max-width: 992px) {
    .upt-grid { grid-template-columns: repeat(2, 1fr); }
    .kontak-grid { grid-template-columns: 1fr; }
  }
  @media (max-width: 900px) {
    .upt-modal-body { grid-template-columns: 1fr; }
  }
  @media (max-width: 768px) {
    .permohonan-grid { grid-template-columns: 1fr; }
    .permohonan-section { margin-top: -2rem; }
    .hero-slide-content { padding: 3.5rem 0 4.5rem; }
    .hero-dots { bottom: 2.8rem; }
  }
  @media (max-width: 480px) {
    .upt-grid { grid-template-columns: 1fr; }
  }
</style>

<!-- 1. HERO SLIDER -->
<section class="ptsp-hero" id="ptspHero">
  <?php foreach ($heroSlides as $idx => $slide): ?>
    <div class="hero-slide <?= $idx === 0 ? 'active' : '' ?>" data-slide="<?= $idx ?>">
      <div class="hero-slide-bg" style="background-image: url('<?= e($slide['gambar']) ?>');"></div>
      <div class="hero-slide-overlay"></div>
      <div class="ptsp-container">
        <div class="hero-slide-content">
          <h1><?= e($slide['judul']) ?></h1>
          <p><?= e($slide['subjudul']) ?></p>
        </div>
      </div>
    </div>
  <?php endforeach; ?>

  <div class="hero-dots" aria-label="Navigasi slide">
    <?php foreach ($heroSlides as $idx => $_): ?>
      <button type="button" class="hero-dot <?= $idx === 0 ? 'active' : '' ?>" data-target="<?= $idx ?>" aria-label="Slide <?= $idx + 1 ?>"></button>
    <?php endforeach; ?>
  </div>
</section>

<!-- 2. DUA KARTU PERMOHONAN DATA -->
<section class="permohonan-section">
  <div class="ptsp-container">
    <div class="permohonan-grid">
      <?php foreach ($kartuPermohonan as $kartu): ?>
        <a href="<?= e($kartu['url']) ?>" target="_blank" rel="noopener noreferrer" class="permohonan-card is-<?= e($kartu['tipe']) ?>">
          <div class="permohonan-head">
            <h2><?= e($kartu['judul']) ?></h2>
            <span class="permohonan-badge"><?= e($kartu['label']) ?></span>
          </div>
          <div class="permohonan-body">
            <p><?= e($kartu['deskripsi']) ?></p>
            <span class="permohonan-cta"><?= e($kartu['cta']) ?> ↗</span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 3. UPT BMKG KALBAR -->
<section class="ptsp-section">
  <div class="ptsp-container">
    <div class="section-box">
      <div class="section-head">
        <h2>UPT BMKG Kalbar</h2>
        <span>8 Unit Pelaksana Teknis</span>
      </div>

      <div class="upt-grid">
        <?php foreach ($daftarUpt as $idx => $upt): ?>
          <article class="upt-card">
            <div class="upt-media">
              <img src="<?= e($upt['foto']) ?>" alt="<?= e($upt['nama']) ?>" loading="lazy" onerror="this.style.display='none'">
            </div>
            <div class="upt-body">
              <h3><?= e($upt['nama']) ?></h3>
              <p><?= e($upt['lokasi']) ?></p>
              <button type="button" class="upt-btn" data-upt-index="<?= $idx ?>">Lihat Detail</button>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- 4. KONTAK KAMI & PETA LOKASI -->
<section class="ptsp-section">
  <div class="ptsp-container">
    <div class="section-box">
      <div class="section-head">
        <h2>Kontak Kami</h2>
      </div>

      <div class="kontak-grid">
        <div class="kontak-info">
          <h3>Pelayanan Terpadu Satu Pintu — Badan Meteorologi, Klimatologi, dan Geofisika Provinsi Kalimantan Barat</h3>
          <ul class="kontak-list">
            <li>
              <strong>Alamat:</strong><br>
              Jalan Adi Sucipto Km. 17, Komp. Bandara Supadio, Kec. Sungai Raya, Kab. Kubu Raya, Kalimantan Barat
            </li>
            <li><strong>WhatsApp:</strong> 0811-5711-567</li>
            <li><strong>Email:</strong> stamet.supadio@bmkg.go.id</li>
          </ul>
          <a href="https://maps.google.com/?q=PTSP+BMKG+Provinsi+Kalimantan+Barat" target="_blank" rel="noopener noreferrer" class="kontak-btn">
            Rute menuju gedung PTSP BMKG Kalbar ↗
          </a>
        </div>

        <div class="kontak-map">
          <iframe
            src="https://www.google.com/maps?q=Stasiun+Meteorologi+Supadio+Pontianak&output=embed"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            title="Lokasi PTSP BMKG Provinsi Kalimantan Barat">
          </iframe>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- MODAL POP-UP PROFIL UPT -->
<div class="upt-modal-backdrop" id="uptModalBackdrop" role="dialog" aria-modal="true" aria-labelledby="uptModalTitle">
  <div class="upt-modal">
    <div class="upt-modal-header">
      <h2 id="uptModalTitle">Profil UPT BMKG Kalbar</h2>
      <button type="button" class="upt-modal-close" id="uptModalCloseX" aria-label="Tutup">&times;</button>
    </div>

    <div class="upt-modal-body">
      <div class="upt-col-card">
        <h3 id="modalUptNama">-</h3>
        <img id="modalUptFoto" class="upt-modal-photo" src="" alt="Foto Stasiun">
      </div>

      <div class="upt-col-card">
        <h3>Kontak Kami:</h3>
        <ul class="upt-info-list">
          <li>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4M8 6h.01M16 6h.01M12 6h.01M12 10h.01M16 10h.01M8 10h.01"/></svg>
            <span id="modalUptAlamat">-</span>
          </li>
          <li>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            <span id="modalUptKoordinat">-</span>
          </li>
          <li>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12c2-2 4-2 6 0s4 2 6 0 4-2 6 0M2 17c2-2 4-2 6 0s4 2 6 0 4-2 6 0M2 7c2-2 4-2 6 0s4 2 6 0 4-2 6 0"/></svg>
            <span id="modalUptElevasi">-</span>
          </li>
          <li>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <div>
              <div id="modalUptTelp">-</div>
              <a id="modalUptWa" href="#" target="_blank" rel="noopener noreferrer" class="upt-wa-link">-</a>
            </div>
          </li>
        </ul>
      </div>

      <div class="upt-col-card">
        <h3>Cek Lokasi Kami:</h3>
        <a id="modalUptMapsBtn" href="#" target="_blank" rel="noopener noreferrer" class="upt-open-maps">Buka di Maps ↗</a>
        <iframe id="modalUptMapFrame" class="upt-map-frame" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Peta Lokasi UPT"></iframe>
      </div>
    </div>

    <div class="upt-modal-footer">
      <button type="button" class="btn-close-modal" id="uptModalCloseBtn">Close</button>
    </div>
  </div>
</div>

<script>
  // === 1. HERO SLIDER ===
  const slides = Array.from(document.querySelectorAll('.hero-slide'));
  const dots = Array.from(document.querySelectorAll('.hero-dot'));
  let currentSlide = 0;
  let slideTimer = null;

  function goToSlide(index) {
    currentSlide = (index + slides.length) % slides.length;
    slides.forEach((s, i) => s.classList.toggle('active', i === currentSlide));
    dots.forEach((d, i) => d.classList.toggle('active', i === currentSlide));
  }

  function startAutoSlide() {
    slideTimer = setInterval(() => goToSlide(currentSlide + 1), 5500);
  }

  dots.forEach(dot => {
    dot.addEventListener('click', () => {
      clearInterval(slideTimer);
      goToSlide(Number(dot.dataset.target));
      startAutoSlide();
    });
  });

  if (slides.length > 1) startAutoSlide();

  // === 2. MODAL POP-UP PROFIL UPT ===
  const daftarUptData = <?= json_encode($daftarUpt, JSON_UNESCAPED_UNICODE) ?>;
  const modalBackdrop = document.getElementById('uptModalBackdrop');
  const modalNama = document.getElementById('modalUptNama');
  const modalFoto = document.getElementById('modalUptFoto');
  const modalAlamat = document.getElementById('modalUptAlamat');
  const modalKoordinat = document.getElementById('modalUptKoordinat');
  const modalElevasi = document.getElementById('modalUptElevasi');
  const modalTelp = document.getElementById('modalUptTelp');
  const modalWa = document.getElementById('modalUptWa');
  const modalMapsBtn = document.getElementById('modalUptMapsBtn');
  const modalMapFrame = document.getElementById('modalUptMapFrame');

  function openUptModal(idx) {
    const upt = daftarUptData[idx];
    if (!upt) return;

    modalNama.textContent = upt.nama_lengkap || upt.nama;
    modalFoto.src = upt.foto;
    modalFoto.alt = upt.nama_lengkap || upt.nama;
    modalAlamat.textContent = upt.alamat;
    modalKoordinat.textContent = upt.koordinat;
    modalElevasi.textContent = upt.elevasi;
    modalTelp.textContent = upt.telp;

    const waNumber = (upt.wa || '').replace(/[^0-9]/g, '');
    if (waNumber) {
      modalWa.textContent = upt.wa;
      modalWa.href = `https://wa.me/${waNumber.startsWith('0') ? '62' + waNumber.slice(1) : waNumber}`;
      modalWa.style.display = 'inline-block';
    } else {
      modalWa.style.display = 'none';
    }

    const q = encodeURIComponent(upt.maps_query || upt.nama);
    modalMapsBtn.href = `https://www.google.com/maps/search/?api=1&query=${q}`;
    modalMapFrame.src = `https://www.google.com/maps?q=${q}&output=embed`;

    modalBackdrop.classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeUptModal() {
    modalBackdrop.classList.remove('open');
    document.body.style.overflow = '';
  }

  document.querySelectorAll('.upt-btn[data-upt-index]').forEach(btn => {
    btn.addEventListener('click', () => openUptModal(Number(btn.dataset.uptIndex)));
  });

  document.getElementById('uptModalCloseX').addEventListener('click', closeUptModal);
  document.getElementById('uptModalCloseBtn').addEventListener('click', closeUptModal);
  modalBackdrop.addEventListener('click', e => {
    if (e.target === modalBackdrop) closeUptModal();
  });
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && modalBackdrop.classList.contains('open')) closeUptModal();
  });
</script>

<?php
if (file_exists(__DIR__ . '/includes/footer.php')) {
    include __DIR__ . '/includes/footer.php';
}
?>