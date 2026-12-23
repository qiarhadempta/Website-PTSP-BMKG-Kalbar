<?php
$pageTitle = 'Kontak Kami — PTSP BMKG Kalimantan Barat';
if (file_exists(__DIR__ . '/includes/header.php')) {
    include __DIR__ . '/includes/header.php';
}
if (!function_exists('e')) {
    function e($value): string { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
}

$k = require __DIR__ . '/includes/kontak-data.php';

$punyaFoto = $k['foto'] !== '' && file_exists(__DIR__ . '/' . $k['foto']);
$linkPeta  = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($k['nama'] . ' ' . $k['alamat']);
$linkArah  = ($k['lat'] !== null && $k['lng'] !== null)
    ? 'https://www.google.com/maps/dir/?api=1&destination=' . $k['lat'] . ',' . $k['lng']
    : '';
?>

<style>
  .ptsp-page { --navy:#071d49; --blue:#1454df; --ink:#15233d; --muted:#64748b; --line:#e2e8f0;
               --surface:#fff; --bg:#f4f6f9; --radius:18px; background: var(--bg); color: var(--ink); }
  .ptsp-page *, .ptsp-page *::before, .ptsp-page *::after { box-sizing: border-box; }
  .ptsp-container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

  .ptsp-pagehead { background: var(--navy); color: #fff; padding: 2.25rem 0; }
  .ptsp-pagehead h1 { margin: 0 0 .45rem; font-size: clamp(1.7rem, 3.5vw, 2.3rem); }
  .ptsp-pagehead p { margin: 0; color: rgba(255,255,255,.85); max-width: 640px; line-height: 1.6; }

  .ptsp-kontak { padding: 2rem 0 3.5rem; }
  .ptsp-info-grid { display: grid; gap: 1rem; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); }
  .ptsp-info { display: flex; gap: .9rem; align-items: flex-start; background: var(--surface);
               border: 1px solid var(--line); border-top: 4px solid var(--navy); border-radius: var(--radius);
               padding: 1.15rem 1.25rem; }
  .ptsp-ikon { width: 44px; height: 44px; flex-shrink: 0; border-radius: 50%; background: #eef4ff; color: var(--blue);
               display: flex; align-items: center; justify-content: center; }
  .ptsp-ikon svg { width: 22px; height: 22px; }
  .ptsp-info-label { display: block; font-size: .78rem; font-weight: 700; color: var(--muted);
                     text-transform: uppercase; letter-spacing: .04em; margin-bottom: .2rem; }
  .ptsp-info-nilai { font-size: .98rem; line-height: 1.55; word-break: break-word; }
  .ptsp-info-nilai a { color: var(--blue); text-decoration: none; font-weight: 600; }
  .ptsp-info-nilai a:hover { text-decoration: underline; }

  .ptsp-main { display: grid; gap: 1.25rem; margin-top: 1.25rem; grid-template-columns: 1fr; }
  @media (min-width: 900px) { .ptsp-main { grid-template-columns: 1.4fr 1fr; align-items: start; } }

  .ptsp-box { background: var(--surface); border: 1px solid var(--line); border-radius: var(--radius); padding: 1.25rem; }
  .ptsp-box h2 { margin: 0 0 .85rem; font-size: 1.1rem; color: var(--navy); }
  .ptsp-peta iframe { display: block; width: 100%; height: 420px; border: 0; border-radius: 12px; background: #e2e8f0; }
  .ptsp-peta-aksi { display: flex; flex-wrap: wrap; gap: .6rem; margin-top: .85rem; }
  .ptsp-tombol { display: inline-flex; padding: .6rem 1.1rem; border-radius: 999px; font-weight: 700; font-size: .88rem;
                 text-decoration: none; background: var(--blue); color: #fff; }
  .ptsp-tombol.sekunder { background: #eef4ff; color: var(--blue); }
  .ptsp-tombol:hover { filter: brightness(1.06); }

  .ptsp-gedung img { display: block; width: 100%; aspect-ratio: 4/3; object-fit: cover; border-radius: 12px; background: #e2e8f0; }
  .ptsp-gedung figcaption { margin-top: .6rem; font-size: .85rem; color: var(--muted); }
  .ptsp-gedung { margin: 0; }

  .ptsp-saran p { margin: 0 0 .9rem; color: var(--muted); line-height: 1.6; font-size: .93rem; }
  .ptsp-saran-aksi { display: flex; flex-wrap: wrap; gap: .6rem; }
</style>

<div class="ptsp-page">

  <header class="ptsp-pagehead">
    <div class="ptsp-container">
      <h1>Kontak Kami</h1>
      <p>Hubungi petugas atau kunjungi kantor <?= e($k['nama']) ?>.</p>
    </div>
  </header>

  <section class="ptsp-kontak">
    <div class="ptsp-container">

      <div class="ptsp-info-grid">
        <div class="ptsp-info">
          <span class="ptsp-ikon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></span>
          <div><span class="ptsp-info-label">Alamat</span><span class="ptsp-info-nilai"><?= e($k['alamat']) ?></span></div>
        </div>

        <div class="ptsp-info">
          <span class="ptsp-ikon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></span>
          <div><span class="ptsp-info-label">WhatsApp</span>
            <span class="ptsp-info-nilai"><a href="https://wa.me/<?= e($k['wa']) ?>" target="_blank" rel="noopener noreferrer"><?= e($k['wa_tampil']) ?></a></span></div>
        </div>

        <div class="ptsp-info">
          <span class="ptsp-ikon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></span>
          <div><span class="ptsp-info-label">Email</span>
            <span class="ptsp-info-nilai"><a href="mailto:<?= e($k['email']) ?>"><?= e($k['email']) ?></a></span></div>
        </div>

        <?php if ($k['jam'] !== ''): ?>
        <div class="ptsp-info">
          <span class="ptsp-ikon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></span>
          <div><span class="ptsp-info-label">Jam layanan</span><span class="ptsp-info-nilai"><?= e($k['jam']) ?></span></div>
        </div>
        <?php endif; ?>
      </div>

      <div class="ptsp-main">

        <div class="ptsp-box ptsp-peta">
          <h2>Lokasi kantor</h2>
          <?php if ($k['map_embed'] !== ''): ?>
            <iframe src="<?= e($k['map_embed']) ?>" title="Peta lokasi <?= e($k['nama']) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
          <?php endif; ?>
          <div class="ptsp-peta-aksi">
            <a class="ptsp-tombol" href="<?= e($linkPeta) ?>" target="_blank" rel="noopener noreferrer">Buka di Google Maps ↗</a>
            <?php if ($linkArah !== ''): ?>
              <a class="ptsp-tombol sekunder" href="<?= e($linkArah) ?>" target="_blank" rel="noopener noreferrer">Petunjuk arah ↗</a>
            <?php endif; ?>
          </div>
        </div>

        <div style="display:grid; gap:1.25rem;">
          <?php if ($punyaFoto): ?>
            <div class="ptsp-box">
              <figure class="ptsp-gedung">
                <img src="<?= e($k['foto']) ?>" alt="Tampak depan kantor <?= e($k['nama']) ?>" loading="lazy">
              </figure>
            </div>
          <?php endif; ?>

          <div class="ptsp-box ptsp-saran">
            <h2>Punya saran atau pengaduan?</h2>
            <p>Sampaikan masukan atau keluhan Anda lewat halaman berikut.</p>
            <div class="ptsp-saran-aksi">
              <a class="ptsp-tombol" href="saran.php">Kirim saran →</a>
              <a class="ptsp-tombol sekunder" href="pengaduan.php">Sampaikan pengaduan →</a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

</div>

<?php
if (file_exists(__DIR__ . '/includes/footer.php')) {
    include __DIR__ . '/includes/footer.php';
}
?>