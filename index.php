<?php
$pageTitle = 'Beranda | PTSP Online BMKG Provinsi Kalimantan Barat';
if (file_exists(__DIR__ . '/includes/header.php')) {
    include __DIR__ . '/includes/header.php';
}

if (!function_exists('e')) {
    function e($value): string {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

$langkahAlur = require __DIR__ . '/includes/alur-data.php';
$dataTarif   = require __DIR__ . '/includes/tarif-data.php';
$kontak     = require __DIR__ . '/includes/kontak-data.php';
$waNomor    = $kontak['wa'];
$jamLayanan = $kontak['jam'];

// Ringkasan Rp 0 dibuat dari data yang sama dengan halaman jenis-layanan.php
$frasaGratis   = array_column($dataTarif['gratis'], 3);
$akhirGratis   = array_pop($frasaGratis);
$ringkasGratis = 'Untuk ' . ($frasaGratis ? implode(', ', $frasaGratis) . ', dan ' : '') . $akhirGratis . '.';

// 1. Slide hero
$heroSlides = [
    [
        'gambar'   => 'img/animasi/animasi-slider-21.jpg',
        'judul'    => 'Pelayanan Terpadu Satu Pintu Online',
        'subjudul' => 'Layanan permohonan data dan informasi Meteorologi, Klimatologi, dan Geofisika (MKG) BMKG Provinsi Kalimantan Barat secara daring, cepat, dan transparan.',
    ],
    [
        'gambar'   => 'img/animasi/animasi-slider-31.jpg',
        'judul'    => 'Ajukan Permohonan Data Secara Online',
        'subjudul' => 'Tidak perlu membuat akun. Pilih layanan permohonan data Rp.0,- atau berbayar sesuai kebutuhan Anda langsung dari halaman ini.',
    ],
];

// 2. Dua kartu permohonan data
$kartuPermohonan = [
    [
        'tipe'    => 'gratis',
        'label'   => 'Tarif Rp.0,-',
        'judul'   => 'Pengajuan Permohonan Data Rp.0,-',
        'ringkas' => $ringkasGratis,
        'info'    => ['Siapa yang berhak? →', 'jenis-layanan.php#gratis'],
        'cta'     => 'Isi Formulir Rp.0,-',
        'url'     => 'https://docs.google.com/forms/d/e/1FAIpQLSc0qpcdzv00v2j7mWwLhVztHVthkaW08aSiDJoNn-Bo-n0MXA/viewform',
    ],
    [
        'tipe'    => 'berbayar',
        'label'   => 'PNBP / Berbayar',
        'judul'   => 'Pengajuan Permohonan Data Berbayar',
        'ringkas' => 'Untuk kegiatan di luar ketentuan Rp.0,-, seperti klaim asuransi, proyek, dan penelitian komersial.',
        'info'    => ['Lihat tarif →', 'jenis-layanan.php#tarif'],
        'cta'     => 'Isi Formulir Berbayar',
        'url'     => 'https://docs.google.com/forms/d/e/1FAIpQLSfyQ93iAlOs3RsqT85JiRCIJMRqOicWh1ByKhSPrWS8z4Vtgg/viewform',
    ],
];
?>

<style>
  .ptsp-page {
    --navy: #071d49; --blue: #1454df; --blue2: #087fca;
    --green: #059669; --green-dark: #047857;
    --ink: #15233d; --muted: #64748b; --line: #e2e8f0;
    --surface: #ffffff; --bg: #f4f6f9; --radius: 18px;
    background: var(--bg);
    color: var(--ink);
  }
  .ptsp-page *, .ptsp-page *::before, .ptsp-page *::after { box-sizing: border-box; }

  .ptsp-container { width: 100%; max-width: 1200px; margin: 0 auto; padding: 0 24px; }

  /* Hero */
  .ptsp-hero { position: relative; background: var(--navy); color: #fff; overflow: hidden; min-height: 400px; }
  .ptsp-slide { position: absolute; inset: 0; display: flex; align-items: center;
                opacity: 0; pointer-events: none; transition: opacity .7s ease; }
  .ptsp-slide.active { opacity: 1; pointer-events: auto; position: relative; min-height: 400px; }
  .ptsp-slide-bg { position: absolute; inset: 0; background-size: cover; background-position: center; opacity: .75; }
  .ptsp-slide-overlay { position: absolute; inset: 0;
                        background: linear-gradient(90deg, rgba(7,29,73,.82) 0%, rgba(7,29,73,.25) 100%); }
  .ptsp-slide-content { position: relative; z-index: 2; max-width: 680px; padding: 4.5rem 0 6.5rem; }
  .ptsp-slide-content h1, .ptsp-slide-content h2 { margin: 0 0 .85rem; font-size: clamp(1.9rem, 4vw, 3rem);
                                                   line-height: 1.15; font-weight: 800; }
  .ptsp-slide-content p { margin: 0; font-size: 1.05rem; line-height: 1.65; color: rgba(255,255,255,.88);
                          text-align: justify; }
  .ptsp-hero-controls { position: absolute; left: 50%; bottom: 4.2rem; transform: translateX(-50%);
                        z-index: 5; display: flex; align-items: center; gap: .75rem; }
  .ptsp-dots { display: flex; gap: .5rem; }
  .ptsp-dot { width: 10px; height: 10px; border-radius: 999px; border: none; padding: 0;
              background: rgba(255,255,255,.4); cursor: pointer; transition: all .25s; }
  .ptsp-dot.active { width: 28px; background: #fff; }

  /* Kartu permohonan */
  .ptsp-permohonan { position: relative; z-index: 10; margin-top: -3.5rem; padding-bottom: 2.5rem; }
  .ptsp-permohonan-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
  .ptsp-card { background: var(--surface); border: 1px solid var(--line); border-radius: var(--radius);
               overflow: hidden; display: flex; flex-direction: column;
               box-shadow: 0 14px 34px rgba(7,29,73,.08); }
  .ptsp-card-head { padding: 1.1rem 1.5rem; color: #fff; display: flex; align-items: center;
                    justify-content: space-between; gap: .75rem; }
  .ptsp-card.is-gratis .ptsp-card-head { background: linear-gradient(135deg, var(--blue), var(--blue2)); }
  .ptsp-card.is-berbayar .ptsp-card-head { background: linear-gradient(135deg, var(--green), #10b981); }
  .ptsp-card-head h2 { margin: 0; font-size: 1.05rem; font-weight: 700; }
  .ptsp-badge { font-size: .72rem; font-weight: 700; background: rgba(255,255,255,.22);
                padding: .25rem .65rem; border-radius: 999px; white-space: nowrap; }
  .ptsp-card-body { padding: 1.4rem 1.5rem 1.5rem; display: flex; flex-direction: column; flex: 1; gap: 1rem; }
  .ptsp-card-body > p { margin: 0; flex: 1; font-size: .95rem; line-height: 1.65; color: var(--muted); }
  .ptsp-info-link { align-self: flex-start; font-size: .9rem; font-weight: 600; color: var(--ink);
                    text-decoration: underline; text-underline-offset: 3px; }
  .ptsp-info-link:hover { color: var(--blue); }
  .ptsp-cta { align-self: flex-start; display: inline-flex; align-items: center; gap: .4rem;
              padding: .7rem 1.3rem; border-radius: 999px; color: #fff; font-weight: 700;
              font-size: .92rem; text-decoration: none; transition: transform .2s, filter .2s; }
  .ptsp-cta:hover { transform: translateY(-2px); filter: brightness(1.08); }
  .ptsp-card.is-gratis .ptsp-cta { background: var(--blue); }
  .ptsp-card.is-berbayar .ptsp-cta { background: var(--green-dark); }

  /* Section umum */
  .ptsp-section { padding: 0 0 2.5rem; }
  .ptsp-panel { background: var(--surface); border: 1px solid var(--line); border-radius: var(--radius);
                padding: 1.5rem 1.75rem; box-shadow: 0 6px 20px rgba(7,29,73,.04); }
  .ptsp-link { font-size: .9rem; font-weight: 700; color: var(--blue); text-decoration: none; }
  .ptsp-link:hover { text-decoration: underline; }

  /* Alur */
  .ptsp-alur-head { display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap; }
  .ptsp-alur-head h2 { margin: 0; font-size: 1.15rem; color: var(--navy); }
  .ptsp-alur-links { display: flex; gap: 1.25rem; flex-wrap: wrap; }
  .ptsp-steps { list-style: none; margin: 1.25rem 0 0; padding: 0; display: grid; gap: 1.25rem; }
  .ptsp-step { position: relative; }
  .ptsp-no { display: inline-flex; width: 34px; height: 34px; border-radius: 50%; align-items: center;
             justify-content: center; background: var(--blue); color: #fff; font-weight: 700; margin-bottom: .5rem; }
  .ptsp-step strong { display: block; color: var(--navy); }
  .ptsp-step p { margin: .25rem 0 0; font-size: .9rem; color: var(--muted); line-height: 1.5; }
  .ptsp-tag { display: inline-block; font-size: .72rem; font-style: normal; background: #e8f7ee;
              color: var(--green-dark); padding: .1rem .5rem; border-radius: 999px; margin-top: .3rem; }
  @media (min-width: 768px) {
    .ptsp-steps { grid-template-columns: repeat(4, 1fr); }
    .ptsp-step:not(:last-child)::after { content: ""; position: absolute; top: 17px; left: 44px;
                                         right: -10px; height: 2px; background: var(--line); }
  }

  /* WhatsApp dan bantuan */
  .ptsp-wa { display: flex; align-items: center; gap: 1.25rem; }
  .ptsp-maskot { width: 110px; height: auto; flex-shrink: 0; }
  .ptsp-wa-teks { flex: 1; }
  .ptsp-wa-teks h3 { margin: 0 0 .25rem; font-size: 1.05rem; color: var(--navy); }
  .ptsp-wa-teks p { margin: 0; font-size: .9rem; color: var(--muted); }
  .ptsp-wa-teks .ptsp-wa-jam { margin-top: .5rem; font-size: .88rem; font-weight: 600; color: var(--ink); }
  .ptsp-wa-links { display: flex; gap: 1.25rem; flex-wrap: wrap; margin-top: .6rem; }
  .ptsp-wa-btn { white-space: nowrap; display: inline-flex; align-items: center; gap: .45rem;
                 padding: .7rem 1.3rem; border-radius: 10px; background: #16a34a; color: #fff;
                 font-weight: 700; font-size: .9rem; text-decoration: none; transition: background .2s, transform .2s; }
  .ptsp-wa-btn:hover { background: #15803d; transform: translateY(-2px); }

  @media (max-width: 768px) {
    .ptsp-permohonan-grid { grid-template-columns: 1fr; }
    .ptsp-permohonan { margin-top: -2rem; }
    .ptsp-slide-content { padding: 3.5rem 0 4.5rem; }
    .ptsp-slide-overlay { background: rgba(7,29,73,.7); }
    .ptsp-hero-controls { bottom: 2.8rem; }
    .ptsp-wa { flex-direction: column; align-items: flex-start; }
    .ptsp-maskot { width: 80px; }
  }
  @media (prefers-reduced-motion: reduce) {
    .ptsp-slide, .ptsp-cta, .ptsp-wa-btn { transition: none; }
  }
</style>

<div class="ptsp-page">

  <!-- 1. HERO -->
  <section class="ptsp-hero" id="ptspHero" aria-label="Sorotan layanan">
    <?php foreach ($heroSlides as $idx => $slide): ?>
      <?php $tagJudul = $idx === 0 ? 'h1' : 'h2'; ?>
      <div class="ptsp-slide <?= $idx === 0 ? 'active' : '' ?>" aria-hidden="<?= $idx === 0 ? 'false' : 'true' ?>">
        <div class="ptsp-slide-bg" style="background-image: url('<?= e($slide['gambar']) ?>');"></div>
        <div class="ptsp-slide-overlay"></div>
        <div class="ptsp-container">
          <div class="ptsp-slide-content">
            <<?= $tagJudul ?>><?= e($slide['judul']) ?></<?= $tagJudul ?>>
            <p><?= e($slide['subjudul']) ?></p>
          </div>
        </div>
      </div>
    <?php endforeach; ?>

    <div class="ptsp-hero-controls" id="heroControls">
      <div class="ptsp-dots">
        <?php foreach ($heroSlides as $idx => $_): ?>
          <button type="button" class="ptsp-dot <?= $idx === 0 ? 'active' : '' ?>" data-target="<?= $idx ?>" aria-label="Slide <?= $idx + 1 ?>"></button>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 2. DUA KARTU PERMOHONAN -->
  <section class="ptsp-permohonan">
    <div class="ptsp-container">
      <div class="ptsp-permohonan-grid">
        <?php foreach ($kartuPermohonan as $kartu): ?>
          <article class="ptsp-card is-<?= e($kartu['tipe']) ?>">
            <header class="ptsp-card-head">
              <h2><?= e($kartu['judul']) ?></h2>
              <span class="ptsp-badge"><?= e($kartu['label']) ?></span>
            </header>
            <div class="ptsp-card-body">
              <p><?= e($kartu['ringkas']) ?></p>
              <a href="<?= e($kartu['info'][1]) ?>" class="ptsp-info-link"><?= e($kartu['info'][0]) ?></a>
              <a href="<?= e($kartu['url']) ?>" target="_blank" rel="noopener noreferrer" class="ptsp-cta">
                <?= e($kartu['cta']) ?> ↗
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 3. ALUR PERMOHONAN (TIMELINE RINGKAS) -->
  <section class="ptsp-section">
    <div class="ptsp-container">
      <div class="ptsp-panel">
        <div class="ptsp-alur-head">
          <h2>Alur permohonan data</h2>
          <div class="ptsp-alur-links">
            <a href="formulir-permohonan.php" class="ptsp-link">Berkas yang perlu disiapkan →</a>
            <a href="alur.php" class="ptsp-link">Lihat alur lengkap →</a>
          </div>
        </div>
        <ol class="ptsp-steps">
          <?php foreach ($langkahAlur as $i => $langkah): ?>
            <li class="ptsp-step">
              <span class="ptsp-no"><?= $i + 1 ?></span>
              <strong><?= e($langkah['judul']) ?></strong>
              <?php if ($langkah['khusus'] === 'berbayar'): ?><em class="ptsp-tag">khusus berbayar</em><?php endif; ?>
              <p><?= e($langkah['ringkas']) ?></p>
            </li>
          <?php endforeach; ?>
        </ol>
      </div>
    </div>
  </section>

  <!-- 4. WHATSAPP DAN BANTUAN -->
  <section class="ptsp-section" style="padding-bottom: 3.5rem;">
    <div class="ptsp-container">
      <div class="ptsp-panel ptsp-wa">
        <img class="ptsp-maskot" src="img/simega-live-chat.png" alt="" width="110" height="110" loading="lazy">
        <div class="ptsp-wa-teks">
          <h3>Butuh informasi atau konsultasi data?</h3>
          <p>Hubungi WhatsApp resmi Pelayanan Terpadu Satu Pintu BMKG Provinsi Kalimantan Barat.</p>
          <?php if ($jamLayanan !== ''): ?>
            <p class="ptsp-wa-jam">Jam layanan: <?= e($jamLayanan) ?></p>
          <?php endif; ?>
          <div class="ptsp-wa-links">
            <a href="faq.php" class="ptsp-link">Pertanyaan umum →</a>
            <a href="profil-kontak.php" class="ptsp-link">Alamat dan kontak →</a>
          </div>
        </div>
        <a href="https://wa.me/<?= e($waNomor) ?>" target="_blank" rel="noopener noreferrer" class="ptsp-wa-btn">Hubungi Petugas ↗</a>
      </div>
    </div>
  </section>

</div>

<script>
  (function () {
    const slides = Array.from(document.querySelectorAll('.ptsp-slide'));
    const dots = Array.from(document.querySelectorAll('.ptsp-dot'));
    const controls = document.getElementById('heroControls');
    const hero = document.getElementById('ptspHero');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let current = 0, timer = null;

    if (slides.length < 2) { controls.hidden = true; return; }

    function show(i) {
      current = (i + slides.length) % slides.length;
      slides.forEach((s, n) => {
        s.classList.toggle('active', n === current);
        s.setAttribute('aria-hidden', n === current ? 'false' : 'true');
      });
      dots.forEach((d, n) => d.classList.toggle('active', n === current));
    }
    function stop() { clearInterval(timer); timer = null; }
    function start() { stop(); if (!reduceMotion) timer = setInterval(() => show(current + 1), 6000); }

    dots.forEach(d => d.addEventListener('click', () => { show(Number(d.dataset.target)); start(); }));
    hero.addEventListener('mouseenter', stop);
    hero.addEventListener('mouseleave', start);
    hero.addEventListener('focusin', stop);
    hero.addEventListener('focusout', start);

    start();
  })();
</script>

<?php
if (file_exists(__DIR__ . '/includes/footer.php')) {
    include __DIR__ . '/includes/footer.php';
}
?>