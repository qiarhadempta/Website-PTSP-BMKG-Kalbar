<?php
$pageTitle = 'Survei Kepuasan Masyarakat — PTSP BMKG Kalimantan Barat';
if (file_exists(__DIR__ . '/includes/header.php')) {
    include __DIR__ . '/includes/header.php';
}
if (!function_exists('e')) {
    function e($value): string { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
}

$urlSurvei = 'https://link.bmkg.go.id/ikmsupadio';

$laporanIkm = [
    '2026' => [
        ['judul' => 'Laporan IKM Semester I Tahun 2026',   'file' => 'img/Laporan IKM Semester I Tahun 2026 Supadio.pdf'],
        ['judul' => 'Laporan IKM Triwulan III Tahun 2026', 'file' => 'img/Laporan IKM Triwulan III Tahun 2026 Supadio.pdf'],
        ['judul' => 'Laporan IKM Triwulan II Tahun 2026',  'file' => 'img/Laporan IKM Triwulan II Tahun 2026 Supadio.pdf'],
        ['judul' => 'Laporan IKM Triwulan I Tahun 2026',   'file' => 'img/Laporan IKM Triwulan I Tahun 2026 Supadio.pdf'],
    ],
    '2025' => [
        ['judul' => 'Laporan IKM Semester II Tahun 2025',  'file' => 'img/laporan IKM 2025 Semester II.pdf'],
        ['judul' => 'Laporan IKM Semester I Tahun 2025',   'file' => 'img/laporan IKM 2025 Semester I.pdf'],
        ['judul' => 'Laporan IKM Triwulan IV Tahun 2025',  'file' => 'img/Laporan IKM Triwulan IV Tahun 2025 Supadio.pdf'],
        ['judul' => 'Laporan IKM Triwulan III Tahun 2025', 'file' => 'img/Laporan IKM Triwulan III Tahun 2025 Supadio.pdf'],
        ['judul' => 'Laporan IKM Triwulan II Tahun 2025',  'file' => 'img/Laporan IKM Triwulan II Tahun 2025 Supadio.pdf'],
        ['judul' => 'Laporan IKM Triwulan I Tahun 2025',   'file' => 'img/Laporan IKM Triwulan I Tahun 2025 Supadio.pdf'],
    ],
    '2024' => [
        ['judul' => 'Laporan IKM Tahun 2024',              'file' => 'img/Laporan IKM Tahun 2024 Supadio.pdf'],
        ['judul' => 'Laporan IKM Triwulan IV Tahun 2024',  'file' => 'img/Laporan IKM Triwulan IV Tahun 2024 Supadio.pdf'],
        ['judul' => 'Laporan IKM Triwulan III Tahun 2024', 'file' => 'img/Laporan IKM Triwulan III Tahun 2024 Supadio.pdf'],
        ['judul' => 'Laporan IKM Triwulan II Tahun 2024',  'file' => 'img/Laporan IKM Triwulan II Tahun 2024 Supadio.pdf'],
        ['judul' => 'Laporan IKM Triwulan I Tahun 2024',   'file' => 'img/Laporan IKM Triwulan I Tahun 2024 Supadio.pdf'],
    ],
    '2023' => [
        ['judul' => 'Laporan IKM Tahun 2023',              'file' => 'img/Laporan IKM Tahun 2023 Supadio.pdf'],
        ['judul' => 'Laporan IKM Triwulan IV Tahun 2023',  'file' => 'img/Laporan IKM Triwulan IV Tahun 2023 Supadio.pdf'],
    ],
];
?>

<style>
  .ptsp-page {
    --navy:#071d49; --blue:#1454df; --green:#059669;
    --ink:#15233d; --muted:#64748b; --line:#e2e8f0; --surface:#fff; --bg:#f4f6f9; --radius:18px;
    background: var(--bg); color: var(--ink);
  }
  .ptsp-page *, .ptsp-page *::before, .ptsp-page *::after { box-sizing: border-box; }
  .ptsp-container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

  .ptsp-pagehead { background: var(--navy); color: #fff; padding: 2.25rem 0; }
  .ptsp-pagehead h1 { margin: 0 0 .5rem; font-size: clamp(1.7rem, 3.5vw, 2.4rem); }
  .ptsp-pagehead p { margin: 0; max-width: 680px; color: rgba(255,255,255,.85); line-height: 1.6; text-align: justify; }

  .ptsp-block { padding: 2.5rem 0 0; }
  .ptsp-block-last { padding: 2rem 0 3.5rem; }
  .ptsp-block h2, .ptsp-block-last h2 { margin: 0 0 .35rem; font-size: 1.4rem; color: var(--navy); }
  .ptsp-sub { margin: 0 0 1.25rem; color: var(--muted); line-height: 1.6; max-width: 720px; }

  .ptsp-cta-card { background: var(--surface); border: 1px solid var(--line); border-radius: var(--radius);
                   border-left: 4px solid var(--blue); padding: 1.5rem 1.75rem;
                   display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1.25rem; }
  .ptsp-cta-card h2 { margin: 0 0 .4rem; font-size: 1.2rem; color: var(--navy); }
  .ptsp-cta-card p { margin: 0; color: var(--muted); line-height: 1.6; max-width: 640px; font-size: .95rem; }

  .ptsp-doc-card { background: var(--surface); border: 1px solid var(--line); border-radius: var(--radius);
                   border-top: 4px solid var(--green); padding: 1.25rem 1.4rem; margin-bottom: 1.25rem; }
  .ptsp-doc-card h3 { margin: 0 0 .75rem; font-size: 1.1rem; color: var(--navy); }
  .ptsp-doc-list { list-style: none; margin: 0; padding: 0; }
  .ptsp-doc-row { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
                  gap: 1rem; padding: .8rem 0; border-top: 1px dashed var(--line); }
  .ptsp-doc-row:first-child { border-top: none; }
  .ptsp-doc-judul { font-weight: 600; font-size: .94rem; line-height: 1.4; color: var(--ink); }

  .ptsp-unduh { display: inline-flex; align-items: center; padding: .55rem 1.15rem; border-radius: 999px;
                background: var(--blue); color: #fff; font-weight: 700; font-size: .86rem; text-decoration: none; white-space: nowrap; }
  .ptsp-unduh:hover { filter: brightness(1.08); }
  .ptsp-unduh-hijau { background: var(--green); }

  /* Efek animasi kedat-kedut (pulse + glow) untuk tombol CTA */
  @keyframes ptsp-pulse {
    0% {
      transform: scale(1);
      box-shadow: 0 0 0 0 rgba(20, 84, 223, 0.55);
    }
    50% {
      transform: scale(1.05);
      box-shadow: 0 0 0 10px rgba(20, 84, 223, 0);
    }
    100% {
      transform: scale(1);
      box-shadow: 0 0 0 0 rgba(20, 84, 223, 0);
    }
  }
  .ptsp-btn-pulse {
    animation: ptsp-pulse 1.8s ease-in-out infinite;
    transition: transform .2s ease, filter .2s ease;
  }
  .ptsp-btn-pulse:hover {
    animation: none;
    transform: translateY(-2px) scale(1.04);
    filter: brightness(1.08);
  }
</style>

<div class="ptsp-page">
  <header class="ptsp-pagehead">
    <div class="ptsp-container">
      <h1>Survei Kepuasan Masyarakat</h1>
      <p>Sampaikan penilaian kamu atas pelayanan PTSP BMKG Stasiun Meteorologi Supadio Kalimantan Barat untuk membantu kami terus meningkatkan kualitas layanan.</p>
    </div>
  </header>

  <section class="ptsp-block">
    <div class="ptsp-container">
      <div class="ptsp-cta-card">
        <div>
          <h2>Isi Kuesioner Survei (IKM)</h2>
          <p>Formulir survei dibuka melalui tautan resmi BMKG di tab baru. Pengisian hanya memerlukan beberapa menit.</p>
        </div>
        <a class="ptsp-unduh ptsp-btn-pulse" href="<?= e($urlSurvei) ?>" target="_blank" rel="noopener noreferrer">Isi Survei Sekarang →</a>
      </div>
    </div>
  </section>

  <section class="ptsp-block-last">
    <div class="ptsp-container">
      <h2>Laporan Indeks Kepuasan Masyarakat (IKM)</h2>
      <p class="ptsp-sub">Publikasi hasil survei kepuasan masyarakat per tahun dalam format PDF.</p>

      <?php foreach ($laporanIkm as $tahun => $daftar): ?>
        <article class="ptsp-doc-card">
          <h3>Tahun <?= e($tahun) ?></h3>
          <ul class="ptsp-doc-list">
            <?php foreach ($daftar as $lap): ?>
              <li class="ptsp-doc-row">
                <span class="ptsp-doc-judul"><?= e($lap['judul']) ?></span>
                <a class="ptsp-unduh ptsp-unduh-hijau" href="<?= e($lap['file']) ?>" target="_blank" rel="noopener noreferrer">Unduh PDF ↓</a>
              </li>
            <?php endforeach; ?>
          </ul>
        </article>
      <?php endforeach; ?>
    </div>
  </section>
</div>

<?php
if (file_exists(__DIR__ . '/includes/footer.php')) {
    include __DIR__ . '/includes/footer.php';
}
?>