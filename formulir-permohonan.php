<?php
$pageTitle = 'Formulir Permohonan Data — PTSP BMKG Kalimantan Barat';
if (file_exists(__DIR__ . '/includes/header.php')) {
    include __DIR__ . '/includes/header.php';
}
if (!function_exists('e')) {
    function e($value): string { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
}

$formulir = [
    [
        'judul'     => 'Formulir Permohonan Data Rp 0',
        'deskripsi' => 'Formulir resmi pengajuan permohonan data dan informasi BMKG dengan tarif Rp 0 (penelitian, pendidikan, atau kegiatan non-komersial).',
        'file'      => 'docs/formulir-permohonan-data-rp0.pdf',
    ],
    [
        'judul'     => 'Surat Pengantar Tertulis untuk Penelitian Perorangan',
        'deskripsi' => 'Template surat pengantar bagi pemohon perorangan (mahasiswa atau peneliti) yang mengajukan data untuk keperluan penelitian.',
        'file'      => 'docs/surat-pengantar-penelitian-perorangan.pdf',
    ],
    [
        'judul'     => 'Surat Pernyataan Tidak Digunakan untuk Kepentingan Lain & Kesediaan Menyerahkan Salinan Hasil Penelitian',
        'deskripsi' => 'Surat pernyataan komitmen penggunaan data sesuai tujuan serta kesediaan menyerahkan salinan hasil penelitian kepada BMKG.',
        'file'      => 'docs/surat-pernyataan-penelitian.pdf',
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

  .ptsp-block { padding: 2.5rem 0 3.5rem; }
  .ptsp-doc-card { background: var(--surface); border: 1px solid var(--line); border-radius: var(--radius);
                   border-top: 4px solid var(--green); padding: 1.25rem 1.4rem; }
  .ptsp-doc-list { list-style: none; margin: 0; padding: 0; }
  .ptsp-doc-row { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
                  gap: 1rem; padding: 1rem 0; border-top: 1px dashed var(--line); }
  .ptsp-doc-row:first-child { border-top: none; }
  .ptsp-doc-info { flex: 1 1 360px; }
  .ptsp-doc-judul { font-weight: 700; font-size: .98rem; line-height: 1.4; color: var(--navy); display: block; margin-bottom: .25rem; }
  .ptsp-doc-desc { font-size: .9rem; color: var(--muted); line-height: 1.55; margin: 0; }

  .ptsp-unduh { display: inline-flex; align-items: center; padding: .55rem 1.2rem; border-radius: 999px;
                background: var(--blue); color: #fff; font-weight: 700; font-size: .88rem; text-decoration: none; white-space: nowrap; }
  .ptsp-unduh:hover { filter: brightness(1.08); }

  .ptsp-note { margin-top: 1.5rem; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: var(--radius);
               padding: 1.15rem 1.4rem; font-size: .92rem; line-height: 1.6; color: var(--ink); }
  .ptsp-note a { color: var(--blue); font-weight: 600; }
</style>

<div class="ptsp-page">
  <header class="ptsp-pagehead">
    <div class="ptsp-container">
      <h1>Formulir Permohonan</h1>
      <p>Unduh berkas formulir dan template surat yang dibutuhkan untuk mengajukan permohonan data di PTSP BMKG Stasiun Meteorologi Supadio.</p>
    </div>
  </header>

  <section class="ptsp-block">
    <div class="ptsp-container">
      <article class="ptsp-doc-card">
        <ul class="ptsp-doc-list">
          <?php foreach ($formulir as $item): ?>
            <li class="ptsp-doc-row">
              <div class="ptsp-doc-info">
                <span class="ptsp-doc-judul"><?= e($item['judul']) ?></span>
                <p class="ptsp-doc-desc"><?= e($item['deskripsi']) ?></p>
              </div>
              <a class="ptsp-unduh" href="<?= e($item['file']) ?>" target="_blank" rel="noopener noreferrer">Buka / Unduh PDF ↓</a>
            </li>
          <?php endforeach; ?>
        </ul>
      </article>

      <div class="ptsp-note">
        Untuk melihat peraturan, dasar tarif PNBP, dan panduan pembayaran, silakan buka halaman
        <a href="regulasi.php">Regulasi dan Dokumen</a>.
      </div>
    </div>
  </section>
</div>

<?php
if (file_exists(__DIR__ . '/includes/footer.php')) {
    include __DIR__ . '/includes/footer.php';
}
?>