<?php
$pageTitle = 'Profil PTSP — BMKG Provinsi Kalimantan Barat';
if (file_exists(__DIR__ . '/includes/header.php')) {
    include __DIR__ . '/includes/header.php';
}
if (!function_exists('e')) {
    function e($value): string { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
}

// 1. MOTTO
$motto = 'Pelayanan Informasi Meteorologi, Klimatologi, dan Geofisika Secara Luas, Cepat, Tepat, Akurat, dan Mudah Dipahami';

// 2. VISI
$visi = 'Mewujudkan BMKG yang handal, tanggap dan mampu dalam rangka mendukung keselamatan masyarakat serta keberhasilan pembangunan nasional, dan berperan aktif di tingkat Internasional.';

// 3. MISI (singkat = judul pendek card, judul = kalimat misi resmi)
$misi = [
    [
        'singkat' => '1. Mengamati',
        'judul'   => 'Mengamati dan memahami fenomena meteorologi, klimatologi, kualitas udara, dan geofisika.',
    ],
    [
        'singkat' => '2. Menyediakan data',
        'judul'   => 'Menyediakan data, informasi, dan jasa yang handal dan terpercaya.',
    ],
    [
        'singkat' => '3. Mengkoordinasikan',
        'judul'   => 'Mengkoordinasikan dan memfasilitasi kegiatan di bidang meteorologi, klimatologi, kualitas udara, dan geofisika.',
    ],
    [
        'singkat' => '4. Berperan internasional',
        'judul'   => 'Berpartisipasi aktif dalam kegiatan internasional di bidang meteorologi, klimatologi, kualitas udara, dan geofisika.',
    ],
];

// 4. TUGAS POKOK & 18 FUNGSI
$tugasPokok = 'BMKG merupakan Lembaga Pemerintah Non Departemen (LPND) yang dipimpin oleh seorang Kepala Badan, dengan tugas melaksanakan tugas pemerintahan di bidang Meteorologi, Klimatologi, Kualitas Udara, dan Geofisika (MKG) sesuai ketentuan perundang-undangan yang berlaku.';

$fungsiKelompok = [
    [
        'judul' => 'Kebijakan & Koordinasi',
        'nomor' => '01',
        'poin' => [
            'Perumusan kebijakan nasional dan kebijakan umum di bidang MKG.',
            'Perumusan kebijakan teknis di bidang MKG.',
            'Koordinasi kebijakan, perencanaan, dan program di bidang MKG.',
            'Penyampaian laporan, saran, dan pertimbangan di bidang MKG.',
        ],
    ],
    [
        'judul' => 'Observasi, Data & Pelayanan Informasi',
        'nomor' => '02',
        'poin' => [
            'Pelaksanaan, pembinaan, dan pengendalian observasi serta pengolahan data dan informasi MKG.',
            'Pelayanan data dan informasi di bidang MKG.',
            'Penyampaian informasi perubahan iklim kepada instansi terkait dan masyarakat.',
            'Penyampaian informasi dan peringatan dini bencana akibat faktor MKG.',
            'Pelaksanaan manajemen data di bidang MKG.',
        ],
    ],
    [
        'judul' => 'Instrumentasi, Kalibrasi & Jaringan',
        'nomor' => '03',
        'poin' => [
            'Pelaksanaan, pembinaan, dan pengendalian instrumentasi, kalibrasi, dan jaringan komunikasi MKG.',
            'Koordinasi dan kerja sama instrumentasi, kalibrasi, dan jaringan komunikasi MKG.',
        ],
    ],
    [
        'judul' => 'Riset, Pendidikan & Kerja Sama',
        'nomor' => '04',
        'poin' => [
            'Pelaksanaan kerja sama internasional di bidang MKG.',
            'Pelaksanaan penelitian, pengkajian, dan pengembangan di bidang MKG.',
            'Pelaksanaan pendidikan dan pelatihan keahlian dan manajemen pemerintahan di bidang MKG.',
            'Pelaksanaan pendidikan profesional di bidang MKG.',
        ],
    ],
    [
        'judul' => 'Administrasi & Pengawasan',
        'nomor' => '05',
        'poin' => [
            'Pembinaan dan koordinasi pelaksanaan tugas administrasi di lingkungan BMKG.',
            'Pengelolaan barang milik/kekayaan negara yang menjadi tanggung jawab BMKG.',
            'Pengawasan atas pelaksanaan tugas di lingkungan BMKG.',
        ],
    ],
];

// 5. IKON (SVG outline, urutan mengikuti $misi dan $fungsiKelompok)
$ikonMisi = [
    '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>',
    '<ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/>',
    '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
    '<circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
];
$ikonFungsi = [
    '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>',
    '<path d="M18 10h-1.26A8 8 0 1 0 9 20h9a5 5 0 0 0 0-10z"/>',
    '<line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/>',
    '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>',
    '<path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/>',
];
function ikonSvg(string $isi): string {
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $isi . '</svg>';
}
?>

<style>
  html { scroll-behavior: smooth; }
  .ptsp-page {
    --navy:#071d49; --blue:#1454df; --blue-soft:#eef4ff; --ink:#15233d; --muted:#64748b;
    --line:#e2e8f0; --surface:#fff; --bg:#f4f6f9; --radius:18px;
    background: var(--bg); color: var(--ink);
    font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
    overflow-x: hidden;
  }
  .ptsp-page *, .ptsp-page *::before, .ptsp-page *::after { box-sizing: border-box; }
  .ptsp-page section[id] { scroll-margin-top: 90px; }
  .ptsp-container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

  /* Header + Maskot di Samping */
  .ptsp-pagehead {
    background: var(--navy); color: #fff; padding: 2.25rem 0;
  }
  .ptsp-head-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 2rem;
  }
  .ptsp-head-text {
    max-width: 620px;
  }
  .ptsp-pagehead h1 { margin: 0 0 .5rem; font-size: clamp(1.85rem, 3.8vw, 2.5rem); }
  .ptsp-pagehead p { margin: 0; color: rgba(255,255,255,.85); line-height: 1.65; text-align: justify; }
  .ptsp-head-mascot {
    flex-shrink: 0;
    width: 155px;
    height: auto;
    display: block;
    filter: drop-shadow(0 12px 24px rgba(0, 0, 0, .28));
    animation: mascotFloat 3.5s ease-in-out infinite;
  }
  @keyframes mascotFloat {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-6px); }
  }

  .ptsp-bagian { padding: 2.75rem 0 0; }
  .ptsp-bagian:last-of-type { padding-bottom: 4.25rem; }
  .ptsp-bagian h2 {
    margin: 0 0 1rem; font-size: 1.35rem; color: var(--navy);
    display: flex; align-items: center; gap: .6rem;
  }
  .ptsp-bagian h2::before {
    content: ''; width: 4px; height: 22px; background: var(--blue); border-radius: 4px; display: inline-block;
  }

  /* Motto */
  .ptsp-motto-card {
    background: linear-gradient(135deg, #071d49 0%, #1454df 100%);
    color: #fff; border-radius: var(--radius); padding: 2.25rem 2rem;
    text-align: center; box-shadow: 0 12px 28px rgba(7,29,73,.14);
  }
  .ptsp-motto-card p {
    margin: 0; font-size: clamp(1.15rem, 2.5vw, 1.45rem);
    font-weight: 700; line-height: 1.5; font-style: italic;
  }

  /* Visi */
  .ptsp-isi {
    background: var(--surface); border: 1px solid var(--line); border-radius: var(--radius);
    padding: 1.6rem 1.85rem; line-height: 1.7; box-shadow: 0 6px 20px rgba(7,29,73,.04);
  }
  .visi-text {
    font-size: 1.08rem; font-weight: 600; color: var(--navy); margin: 0; line-height: 1.65;
  }
  .sub-label {
    font-size: .78rem; font-weight: 700; text-transform: uppercase;
    letter-spacing: .08em; color: var(--blue); margin: 0 0 .45rem;
  }

  /* Grid 4 Kartu Misi */
  .misi-grid {
    display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 1.15rem; margin-top: 1.15rem;
  }
  .misi-card {
    background: var(--surface); border: 1px solid var(--line); border-radius: 16px;
    padding: 1.35rem 1.45rem; display: flex; flex-direction: column;
    box-shadow: 0 6px 18px rgba(7,29,73,.04);
  }
  .misi-ikon {
    width: 42px; height: 42px; border-radius: 12px;
    background: var(--blue-soft); color: var(--blue);
    display: inline-flex; align-items: center; justify-content: center;
    margin-bottom: .85rem;
  }
  .misi-ikon svg { width: 22px; height: 22px; }
  .misi-card h3 {
    margin: 0 0 .5rem; font-size: 1.08rem; color: var(--navy); line-height: 1.35;
  }
  .misi-card p {
    margin: 0; font-size: .92rem; color: var(--muted); line-height: 1.65;
  }

  /* Grid Fungsi Kelompok */
  .fungsi-grid {
    display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
    gap: 1.15rem; margin-top: 1.25rem;
  }
  .fungsi-card {
    background: var(--surface); border: 1px solid var(--line); border-radius: 16px;
    padding: 1.35rem 1.5rem; box-shadow: 0 6px 18px rgba(7,29,73,.04);
  }
  .fungsi-card-head {
    display: flex; align-items: center; gap: .65rem;
    margin-bottom: .85rem; padding-bottom: .65rem; border-bottom: 1px solid var(--line);
  }
  .fungsi-ikon {
    width: 36px; height: 36px; flex-shrink: 0; border-radius: 10px;
    background: var(--blue-soft); color: var(--blue);
    display: inline-flex; align-items: center; justify-content: center;
  }
  .fungsi-ikon svg { width: 19px; height: 19px; }
  .fungsi-card h3 {
    margin: 0; font-size: 1.02rem; color: var(--navy);
  }
  .fungsi-card ul {
    margin: 0; padding-left: 1.15rem; font-size: .91rem;
    color: var(--muted); line-height: 1.6;
  }
  .fungsi-card li + li { margin-top: .45rem; }

  /* === ANIMASI SCROLL REVEAL === */
  .reveal {
    opacity: 0;
    transform: translateY(28px);
    transition: opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1),
                transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
    will-change: opacity, transform;
  }
  .reveal.is-visible {
    opacity: 1;
    transform: translateY(0);
  }

  /* Hormati preferensi aksesibilitas pengguna yang mematikan animasi */
  @media (prefers-reduced-motion: reduce) {
    .reveal { opacity: 1; transform: none; transition: none; }
    .ptsp-head-mascot { animation: none; }
  }

  @media (max-width: 700px) {
    .ptsp-head-inner {
      flex-direction: column;
      text-align: center;
      gap: 1.25rem;
    }
    .ptsp-head-mascot { width: 120px; }
    .ptsp-motto-card { padding: 1.75rem 1.25rem; }
    .ptsp-isi { padding: 1.25rem 1.3rem; }
  }
</style>

<div class="ptsp-page">
  <header class="ptsp-pagehead">
    <div class="ptsp-container ptsp-head-inner">
      <div class="ptsp-head-text">
        <h1>Profil PTSP</h1>
        <p>Motto pelayanan, visi dan misi, serta tugas pokok dan fungsi Pelayanan Terpadu Satu Pintu BMKG Provinsi Kalimantan Barat.</p>
      </div>
      <img src="img/visi.png" alt="Maskot Simega BMKG" class="ptsp-head-mascot">
    </div>
  </header>

  <div class="ptsp-container">
    <!-- 1. MOTTO -->
    <?php if ($motto !== ''): ?>
    <section class="ptsp-bagian" id="motto">
      <h2 class="reveal">Motto Pelayanan</h2>
      <div class="ptsp-motto-card reveal">
        <p>“<?= e($motto) ?>”</p>
      </div>
    </section>
    <?php endif; ?>

    <!-- 2. VISI & MISI -->
    <section class="ptsp-bagian" id="visi-misi">
      <h2 class="reveal">Visi dan Misi</h2>
      <div class="ptsp-isi reveal">
        <div class="sub-label">Visi</div>
        <p class="visi-text"><?= e($visi) ?></p>
      </div>

      <div class="misi-grid">
        <?php foreach ($misi as $i => $m): ?>
          <article class="misi-card reveal" style="transition-delay: <?= $i * 90 ?>ms;">
            <span class="misi-ikon"><?= ikonSvg($ikonMisi[$i] ?? '') ?></span>
            <h3><?= e($m['singkat']) ?></h3>
            <p><?= e($m['judul']) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- 3. TUGAS POKOK & FUNGSI -->
    <section class="ptsp-bagian" id="tugas-pokok">
      <h2 class="reveal">Tugas Pokok &amp; Fungsi</h2>
      <div class="ptsp-isi reveal">
        <div class="sub-label">Tugas Utama</div>
        <p style="margin:0; line-height:1.7; color:var(--ink);"><?= e($tugasPokok) ?></p>
      </div>

      <div class="fungsi-grid">
        <?php foreach ($fungsiKelompok as $idx => $kel): ?>
          <article class="fungsi-card reveal" style="transition-delay: <?= $idx * 80 ?>ms;">
            <div class="fungsi-card-head">
              <span class="fungsi-ikon"><?= ikonSvg($ikonFungsi[$idx] ?? '') ?></span>
              <h3><?= e($kel['judul']) ?></h3>
            </div>
            <ul>
              <?php foreach ($kel['poin'] as $poin): ?>
                <li><?= e($poin) ?></li>
              <?php endforeach; ?>
            </ul>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const items = document.querySelectorAll('.reveal');
    if (!('IntersectionObserver' in window)) {
      items.forEach(el => el.classList.add('is-visible'));
      return;
    }

    const observer = new IntersectionObserver((entries, obs) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          obs.unobserve(entry.target);
        }
      });
    }, {
      threshold: 0.15,
      rootMargin: '0px 0px -40px 0px'
    });

    items.forEach(el => observer.observe(el));
  });
</script>

<?php
if (file_exists(__DIR__ . '/includes/footer.php')) {
    include __DIR__ . '/includes/footer.php';
}
?>