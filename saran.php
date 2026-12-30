<?php
$pageTitle = 'Saran dan Kritik — PTSP BMKG Kalimantan Barat';
if (file_exists(__DIR__ . '/includes/header.php')) {
    include __DIR__ . '/includes/header.php';
}
if (!function_exists('e')) {
    function e($value): string { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
}

$urlForm     = 'https://docs.google.com/forms/d/e/1FAIpQLSc3m8YEKB2ZspR4i3h8ergNxLeco6dfL1JOGqix4Mw3c6PBRg/viewform';
$urlEmbed    = $urlForm . '?embedded=true';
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

  .ptsp-block-last { padding: 2.5rem 0 3.5rem; }

  .ptsp-form-wrap {
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: var(--radius);
    border-top: 4px solid var(--green);
    padding: 1rem;
    max-width: 780px;
    margin: 0 auto;
    overflow: hidden;
  }
  .ptsp-form-wrap iframe {
    width: 100%;
    min-height: 620px;
    border: 0;
    display: block;
  }

  .ptsp-note {
    max-width: 780px;
    margin: 1.25rem auto 0;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: var(--radius);
    padding: 1.1rem 1.4rem;
    font-size: .92rem;
    line-height: 1.6;
    color: var(--ink);
  }
  .ptsp-note a { color: var(--blue); font-weight: 600; }
</style>

<div class="ptsp-page">
  <header class="ptsp-pagehead">
    <div class="ptsp-container">
      <h1>Saran / Kritik</h1>
      <p>Silakan menuliskan saran ataupun kritik kepada kami demi peningkatan kualitas pelayanan PTSP BMKG Stasiun Meteorologi Supadio kepada masyarakat.</p>
    </div>
  </header>

  <section class="ptsp-block-last">
    <div class="ptsp-container">
      <div class="ptsp-form-wrap">
        <iframe
          src="<?= e($urlEmbed) ?>"
          title="Formulir Saran dan Kritik PTSP BMKG Kalimantan Barat"
          loading="lazy">
          Memuat formulir…
        </iframe>
      </div>

      <div class="ptsp-note">
        Formulir tidak tampil? <a href="<?= e($urlForm) ?>" target="_blank" rel="noopener noreferrer">Buka formulir di tab baru →</a><br>
        Ingin melaporkan ketidaksesuaian layanan? Silakan kunjungi <a href="pengaduan.php">Pengaduan Layanan</a> atau isi <a href="survei-kepuasan.php">Survei Kepuasan Masyarakat</a>.
      </div>
    </div>
  </section>
</div>

<?php
if (file_exists(__DIR__ . '/includes/footer.php')) {
    include __DIR__ . '/includes/footer.php';
}
?>