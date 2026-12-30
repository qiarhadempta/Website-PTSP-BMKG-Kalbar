<?php
$pageTitle = 'Jenis Layanan dan Tarif — PTSP BMKG Kalimantan Barat';
if (file_exists(__DIR__ . '/includes/header.php')) {
    include __DIR__ . '/includes/header.php';
}
if (!function_exists('e')) {
    function e($value): string { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
}
if (!function_exists('rupiah')) {
    function rupiah(int $n): string { return 'Rp ' . number_format($n, 0, ',', '.'); }
}

$data        = require __DIR__ . '/includes/tarif-data.php';
<<<<<<< Updated upstream
$berkasTarif = 'docs/pp-47-2018-jenis-dan-tarif-pnbp-bmkg.pdf';

// Ikon card layanan gratis, dicocokkan dengan judul card
$ikonGratis = [
    // topi wisuda
    'Pendidikan dan penelitian nonkomersial' => '<path d="M22 10L12 5 2 10l10 5 10-5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>',
    // segitiga peringatan
    'Penanggulangan bencana' => '<path d="M10.3 3.9L1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/>',
    // hati
    'Kegiatan sosial dan keagamaan' => '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21.2l8.8-8.8a5.5 5.5 0 0 0 0-7.8z"/>',
    // perisai
    'Pertahanan dan keamanan' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
    // gedung pemerintah
    'Pemerintah atau pemerintah daerah' => '<path d="M3 21h18M5 21V10M10 21V10M14 21V10M19 21V10M2 10l10-7 10 7z"/>',
    // bola dunia
    'Kewajiban atau komitmen internasional' => '<circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20 15 15 0 0 1 0-20z"/>',
];
$ikonDefault = '<circle cx="12" cy="12" r="10"/><path d="M8 12l3 3 5-6"/>';
=======
$berkasTarif = 'docs/tarif-pnbp.pdf';
>>>>>>> Stashed changes
?>

<style>
  .ptsp-page {
    --navy:#071d49; --blue:#1454df; --green:#059669; --amber:#d97706;
    --ink:#15233d; --muted:#64748b; --line:#e2e8f0; --surface:#fff; --bg:#f4f6f9; --radius:18px;
    background: var(--bg); color: var(--ink);
  }
  .ptsp-page *, .ptsp-page *::before, .ptsp-page *::after { box-sizing: border-box; }
  .ptsp-page section[id] { scroll-margin-top: 90px; }
  .ptsp-container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

  .ptsp-pagehead { background: var(--navy); color: #fff; padding: 2.25rem 0; }
  .ptsp-pagehead .ptsp-container { display: flex; align-items: center; justify-content: space-between; gap: 1.5rem; }
  .ptsp-pagehead h1 { margin: 0 0 .5rem; font-size: clamp(1.7rem, 3.5vw, 2.4rem); }
  .ptsp-pagehead p { margin: 0; max-width: 680px; color: rgba(255,255,255,.85); line-height: 1.6; text-align: justify; }
  .ptsp-maskot { width: 120px; height: auto; flex-shrink: 0; }
  @media (max-width: 640px) { .ptsp-maskot { display: none; } }

  .ptsp-block { padding: 2.5rem 0 0; }
  .ptsp-block h2 { margin: 0 0 .35rem; font-size: 1.4rem; color: var(--navy); }
  .ptsp-sub { margin: 0 0 1.5rem; color: var(--muted); line-height: 1.6; max-width: 720px; }

  .ptsp-tarif-grid { display: grid; gap: 1.25rem; grid-template-columns: 1fr; align-items: start; }
  @media (min-width: 900px) { .ptsp-tarif-grid { grid-template-columns: repeat(3, 1fr); } }
  .ptsp-tarif-card { background: var(--surface); border: 1px solid var(--line); border-radius: var(--radius);
                     border-top: 4px solid var(--blue); padding: 1.25rem 1.4rem 1rem; }
  .ptsp-tarif-card.hijau { border-top-color: var(--green); }
  .ptsp-tarif-card.kuning { border-top-color: var(--amber); }
  .ptsp-tarif-card h3 { margin: 0 0 .75rem; font-size: 1.05rem; color: var(--navy); }
  .ptsp-tarif-list { list-style: none; margin: 0; padding: 0; }
  .ptsp-tarif-row { display: flex; justify-content: space-between; gap: 1rem; padding: .8rem 0;
                    border-top: 1px dashed var(--line); }
  .ptsp-tarif-row:first-child { border-top: none; }
  .ptsp-tarif-nama { font-weight: 600; font-size: .93rem; line-height: 1.4; }
  .ptsp-tarif-satuan { display: block; font-size: .8rem; font-weight: 400; color: var(--muted); margin-top: .15rem; }
  .ptsp-harga { white-space: nowrap; font-weight: 700; font-size: .9rem; color: var(--navy);
                background: #eef4ff; padding: .25rem .65rem; border-radius: 999px; align-self: flex-start; }

  .ptsp-catatan { margin: 1.25rem 0 0; padding: 0 0 0 1.1rem; font-size: .88rem; color: var(--muted); line-height: 1.65; }
  .ptsp-unduh { display: inline-flex; margin-top: 1rem; padding: .7rem 1.3rem; border-radius: 999px;
                background: var(--blue); color: #fff; font-weight: 700; font-size: .92rem; text-decoration: none; }
  .ptsp-unduh:hover { filter: brightness(1.08); }

  .ptsp-gratis-grid { display: grid; gap: 1.25rem; grid-template-columns: 1fr; }
  @media (min-width: 700px) { .ptsp-gratis-grid { grid-template-columns: repeat(2, 1fr); } }
  @media (min-width: 1000px) { .ptsp-gratis-grid { grid-template-columns: repeat(3, 1fr); } }
  .ptsp-gratis-card { background: var(--surface); border: 1px solid var(--line); border-radius: var(--radius);
                      border-left: 4px solid var(--green); padding: 1.15rem 1.3rem; }
  .ptsp-gratis-ikon { width: 46px; height: 46px; margin-bottom: .8rem; border-radius: 12px; background: #ecfdf5;
                      color: var(--green); display: flex; align-items: center; justify-content: center; }
  .ptsp-gratis-ikon svg { width: 24px; height: 24px; }
  .ptsp-gratis-card h3 { margin: 0 0 .4rem; font-size: 1rem; color: var(--navy); }
  .ptsp-gratis-card p { margin: 0; font-size: .92rem; line-height: 1.6; color: var(--muted); }
  .ptsp-gratis-card p + p { margin-top: .5rem; }

  .ptsp-syarat { margin-top: 1.5rem; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: var(--radius);
                 padding: 1.25rem 1.5rem; }
  .ptsp-syarat h3 { margin: 0 0 .5rem; font-size: 1rem; color: var(--navy); }
  .ptsp-syarat ul { margin: 0; padding-left: 1.1rem; line-height: 1.8; font-size: .93rem; }
  .ptsp-syarat a { color: var(--blue); font-weight: 600; }
  .ptsp-cta-wrap { padding: 2rem 0 3.5rem; }
</style>

<div class="ptsp-page">

  <header class="ptsp-pagehead">
    <div class="ptsp-container">
      <div>
        <h1>Jenis Layanan dan Tarif</h1>
        <p>Tarif Penerimaan Negara Bukan Pajak (PNBP) layanan data dan informasi BMKG mengikuti Peraturan Pemerintah Nomor 47 Tahun 2018.</p>
      </div>
      <img class="ptsp-maskot" src="img/simega-katalog-pelayanan.png" alt="" width="120" height="120">
    </div>
  </header>

  <section class="ptsp-block" id="tarif">
    <div class="ptsp-container">
      <h2>Tarif layanan berbayar</h2>
      <p class="ptsp-sub">Berikut tarif untuk layanan yang paling sering diminta. Daftar lengkap tersedia pada berkas peraturan.</p>

      <div class="ptsp-tarif-grid">
        <?php foreach ($data['tarif'] as $kelompok): ?>
          <article class="ptsp-tarif-card <?= e($kelompok['warna']) ?>">
            <h3><?= e($kelompok['judul']) ?></h3>
            <ul class="ptsp-tarif-list">
              <?php foreach ($kelompok['item'] as [$nama, $satuan, $harga]): ?>
                <li class="ptsp-tarif-row">
                  <span class="ptsp-tarif-nama">
                    <?= e($nama) ?>
                    <span class="ptsp-tarif-satuan"><?= e($satuan) ?></span>
                  </span>
                  <span class="ptsp-harga"><?= e(rupiah($harga)) ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
          </article>
        <?php endforeach; ?>
      </div>

      <ul class="ptsp-catatan">
        <li>Tarif informasi dan jasa konsultasi belum termasuk biaya konsumsi, transportasi, dan akomodasi, yang dibebankan kepada pemohon (PP 47/2018 Pasal 4).</li>
        <li>Layanan informasi dan konsultasi di luar daftar tarif dapat dilaksanakan berdasarkan kontrak kerja sama, dengan tarif sesuai nilai dalam kontrak (Pasal 2).</li>
        <li>Untuk perhitungan resmi, hubungi petugas PTSP.</li>
      </ul>

      <a class="ptsp-unduh" href="<?= e($berkasTarif) ?>" target="_blank" rel="noopener noreferrer">Unduh daftar tarif lengkap (PDF) ↓</a>
    </div>
  </section>

  <section class="ptsp-block" id="gratis">
    <div class="ptsp-container">
      <h2>Layanan tanpa biaya (Rp 0)</h2>
      <p class="ptsp-sub">Tarif Rp 0 dapat diberikan untuk kegiatan tertentu berikut, sesuai PP 47/2018 Pasal 5.</p>

      <div class="ptsp-gratis-grid">
        <?php foreach ($data['gratis'] as [$judul, $keterangan, $contoh]): ?>
          <article class="ptsp-gratis-card">
            <span class="ptsp-gratis-ikon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $ikonGratis[$judul] ?? $ikonDefault ?></svg>
            </span>
            <h3><?= e($judul) ?></h3>
            <p><?= e($keterangan) ?></p>
            <?php if ($contoh !== ''): ?><p><?= e($contoh) ?></p><?php endif; ?>
          </article>
        <?php endforeach; ?>
      </div>

      <?php if (!empty($data['persyaratan'])): ?>
        <div class="ptsp-syarat">
          <h3>Dokumen yang perlu disiapkan</h3>
          <ul>
            <?php foreach ($data['persyaratan'] as [$teks, $berkas]): ?>
              <li><?= e($teks) ?> — <a href="<?= e($berkas) ?>" target="_blank" rel="noopener noreferrer">unduh contoh</a></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <div class="ptsp-cta-wrap">
    <div class="ptsp-container">
      <a class="ptsp-unduh" href="formulir-permohonan.php">Ajukan permohonan data →</a>
    </div>
  </div>

</div>

<?php
if (file_exists(__DIR__ . '/includes/footer.php')) {
    include __DIR__ . '/includes/footer.php';
}
?>