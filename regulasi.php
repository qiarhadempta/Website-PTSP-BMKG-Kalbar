<?php
$pageTitle = 'Regulasi dan Dokumen — PTSP BMKG Kalimantan Barat';
if (file_exists(__DIR__ . '/includes/header.php')) {
    include __DIR__ . '/includes/header.php';
}
if (!function_exists('e')) {
    function e($value): string { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
}

// Murni regulasi, tarif, panduan, dan gratifikasi (3 formulir penelitian dipusatkan di formulir-permohonan.php)
$dokumen = [
    [
        'kategori' => 'Peraturan & Dasar Hukum',
        'warna'    => '',
        'item'     => [
            [
                'judul' => 'Jenis dan Tarif atas Jenis PNBP yang Berlaku pada BMKG (PP No. 47 Tahun 2018)',
                'tahun' => '2018',
                'jenis' => 'Tarif / Peraturan',
                'file'  => 'docs/jenis-tarif-pnbp-2018.pdf',
            ],
            [
                'judul' => 'Kebijakan Pengaksesan Data (Perban No. 4 Tahun 2022)',
                'tahun' => '2022',
                'jenis' => 'Peraturan',
                'file'  => 'docs/kebijakan-pengaksesan-data-2022.pdf',
            ],
            [
                'judul' => 'Peraturan Pelayanan Terpadu Satu Pintu (PTSP) BMKG',
                'tahun' => '2019',
                'jenis' => 'Peraturan',
                'file'  => 'docs/peraturan-ptsp-2019.pdf',
            ],
            [
                'judul' => 'Syarat dan Tata Cara Pengenaan Tarif Rp 0,00 (Tahun 2019)',
                'tahun' => '2019',
                'jenis' => 'Peraturan',
                'file'  => 'docs/syarat-tata-cara-rp0-2019.pdf',
            ],
            [
                'judul' => 'Syarat dan Tata Cara Pengenaan Tarif Rp 0,00 (Tahun 2013)',
                'tahun' => '2013',
                'jenis' => 'Peraturan',
                'file'  => 'docs/syarat-tata-cara-rp0-2013.pdf',
            ],
        ],
    ],
    [
        'kategori' => 'Panduan & Informasi Tarif PNBP',
        'warna'    => 'kuning',
        'item'     => [
            [
                'judul' => 'Tarif PNBP Layanan BMKG',
                'tahun' => '—',
                'jenis' => 'Tarif',
                'file'  => 'docs/tarif-pnbp.pdf',
            ],
            [
                'judul' => 'Cara Pembayaran PNBP',
                'tahun' => '—',
                'jenis' => 'Panduan',
                'file'  => 'docs/cara-pembayaran-pnbp.pdf',
            ],
        ],
    ],
    [
        'kategori' => 'Formulir Pelaporan Gratifikasi',
        'warna'    => 'hijau',
        'item'     => [
            [
                'judul' => 'Formulir Penerimaan Gratifikasi (PDF)',
                'tahun' => '—',
                'jenis' => 'Formulir',
                'file'  => 'docs/form-penerimaan-gratifikasi.pdf',
            ],
            [
                'judul' => 'Formulir Penerimaan Gratifikasi (Word / DOCX)',
                'tahun' => '—',
                'jenis' => 'Formulir',
                'file'  => 'docs/form-penerimaan-gratifikasi.docx',
            ],
        ],
    ],
];
?>

<style>
  .ptsp-page {
    --navy:#071d49; --blue:#1454df; --green:#059669; --amber:#d97706;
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
                   border-top: 4px solid var(--blue); padding: 1.25rem 1.4rem; margin-bottom: 1.5rem; }
  .ptsp-doc-card.hijau { border-top-color: var(--green); }
  .ptsp-doc-card.kuning { border-top-color: var(--amber); }
  .ptsp-doc-card h2 { margin: 0 0 .75rem; font-size: 1.15rem; color: var(--navy); }

  .ptsp-doc-list { list-style: none; margin: 0; padding: 0; }
  .ptsp-doc-row { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
                  gap: 1rem; padding: .9rem 0; border-top: 1px dashed var(--line); }
  .ptsp-doc-row:first-child { border-top: none; }
  .ptsp-doc-info { flex: 1 1 320px; }
  .ptsp-doc-judul { font-weight: 600; font-size: .95rem; line-height: 1.4; color: var(--ink); display: block; }
  .ptsp-doc-meta { font-size: .82rem; color: var(--muted); margin-top: .25rem; display: flex; gap: .75rem; flex-wrap: wrap; }
  .ptsp-badge { background: #eef4ff; color: var(--navy); font-weight: 600; padding: .15rem .55rem; border-radius: 999px; font-size: .78rem; }

  .ptsp-unduh { display: inline-flex; align-items: center; padding: .55rem 1.1rem; border-radius: 999px;
                background: var(--blue); color: #fff; font-weight: 700; font-size: .86rem; text-decoration: none; white-space: nowrap; }
  .ptsp-unduh:hover { filter: brightness(1.08); }

  .ptsp-note { margin-top: 1.5rem; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: var(--radius);
               padding: 1.15rem 1.4rem; font-size: .92rem; line-height: 1.6; color: var(--ink); }
  .ptsp-note a { color: var(--blue); font-weight: 600; }
</style>

<div class="ptsp-page">
  <header class="ptsp-pagehead">
    <div class="ptsp-container">
      <h1>Regulasi dan Dokumen</h1>
      <p>Kumpulan peraturan, dasar hukum tarif PNBP, serta panduan pembayaran layanan PTSP BMKG Stasiun Meteorologi Supadio Kalimantan Barat.</p>
    </div>
  </header>

  <section class="ptsp-block">
    <div class="ptsp-container">
      <?php foreach ($dokumen as $grup): ?>
        <article class="ptsp-doc-card <?= e($grup['warna']) ?>">
          <h2><?= e($grup['kategori']) ?></h2>
          <ul class="ptsp-doc-list">
            <?php foreach ($grup['item'] as $doc): ?>
              <li class="ptsp-doc-row">
                <div class="ptsp-doc-info">
                  <span class="ptsp-doc-judul"><?= e($doc['judul']) ?></span>
                  <div class="ptsp-doc-meta">
                    <span class="ptsp-badge"><?= e($doc['jenis']) ?></span>
                    <?php if ($doc['tahun'] !== '—'): ?>
                      <span>Tahun <?= e($doc['tahun']) ?></span>
                    <?php endif; ?>
                  </div>
                </div>
                <a class="ptsp-unduh" href="<?= e($doc['file']) ?>" target="_blank" rel="noopener noreferrer">Unduh ↓</a>
              </li>
            <?php endforeach; ?>
          </ul>
        </article>
      <?php endforeach; ?>

      <div class="ptsp-note">
        Mencari formulir permohonan data Rp 0 atau template surat penelitian? Silakan unduh di halaman
        <a href="formulir-permohonan.php">Formulir Permohonan</a>.
      </div>
    </div>
  </section>
</div>

<?php
if (file_exists(__DIR__ . '/includes/footer.php')) {
    include __DIR__ . '/includes/footer.php';
}
?>