<?php
$pageTitle = 'Alur Pelayanan';
include 'includes/header.php';

// Format tiap langkah: judul, isi, ikon
$jalur = [
    // Jalur online untuk permohonan data Rp 0 (kolom kiri)
    'gratis' => [
        ['Mengisi Formulir Permohonan', 'Pemohon mengisi formulir permohonan data secara online.', 'pencil-square-o'],
        ['Pemeriksaan Dokumen', 'Petugas memeriksa kelengkapan dokumen dan ketersediaan data.', 'search'],
        ['Pengolahan Data', 'Petugas memproses dan menganalisis data sesuai permintaan pemohon.', 'cogs'],
        ['Penerimaan Data', 'Pemohon menerima dokumen/informasi data meteorologi yang diminta.', 'download'],
        ['Pengisian Form IKM', 'Pemohon mengisi survei Indeks Kepuasan Masyarakat (IKM).', 'bar-chart'],
    ],
    // Jalur online untuk permohonan data berbayar (kolom kanan)
    'berbayar' => [
        ['Mengisi Formulir Permohonan', 'Pemohon mengisi formulir permohonan data secara online.', 'pencil-square-o'],
        ['Pemeriksaan Dokumen', 'Petugas memeriksa kelengkapan dokumen, ketersediaan data, serta rincian biaya.', 'search'],
        ['Pengiriman Kode Billing', 'Petugas mengirimkan rincian tarif beserta kode billing PNBP sebagai nomor rekening pembayaran.', 'file-text-o'],
        ['Kirim Bukti Transfer', 'Pemohon melakukan pembayaran sesuai tarif dan mengirimkan bukti transfer.', 'upload'],
        ['Pengolahan Data', 'Petugas memproses dan menganalisis data sesuai permintaan pemohon.', 'cogs'],
        ['Penerimaan Data', 'Pemohon menerima dokumen/informasi data meteorologi yang diminta.', 'download'],
        ['Pengisian Form IKM', 'Pemohon mengisi survei Indeks Kepuasan Masyarakat (IKM).', 'bar-chart'],
    ],
    // Jalur offline untuk permohonan data Rp.0,- (kolom kiri)
    'offline_gratis' => [
        ['Datang ke Loket PTSP', 'Pemohon datang langsung ke loket PTSP BMKG Kalimantan Barat.', 'building-o'],
        ['Pemeriksaan Dokumen', 'Petugas memeriksa kelengkapan berkas dan ketersediaan data.', 'search'],
        ['Konfirmasi & Proses', 'Petugas memproses permintaan data pemohon.', 'cogs'],
        ['Penyerahan Data', 'Pemohon menerima dokumen/informasi data meteorologi.', 'archive'],
        ['Pengisian Form IKM', 'Pemohon mengisi formulir Indeks Kepuasan Masyarakat (IKM).', 'check-square-o'],
    ],
    // Jalur offline untuk permohonan data berbayar (kolom kanan)
    'offline_berbayar' => [
        ['Datang ke Loket PTSP', 'Pemohon datang langsung ke loket PTSP BMKG Kalimantan Barat.', 'building-o'],
        ['Pemeriksaan Dokumen', 'Petugas memeriksa kelengkapan berkas, ketersediaan data, serta rincian biaya.', 'search'],
        ['Pembayaran & Bukti Transfer', 'Pemohon melakukan pembayaran dan menunjukkan bukti transfer kepada petugas.', 'money'],
        ['Konfirmasi & Proses', 'Petugas mengonfirmasi pembayaran dan memproses permintaan data pemohon.', 'cogs'],
        ['Penyerahan Data', 'Pemohon menerima dokumen/informasi data meteorologi.', 'archive'],
        ['Pengisian Form IKM', 'Pemohon mengisi formulir Indeks Kepuasan Masyarakat (IKM).', 'check-square-o'],
    ],
];
?>
<style>
  .banner-alur { background: #071d49; color: #fff; padding: 2.25rem 0; }
  .banner-alur .isi { display: flex; align-items: center; justify-content: space-between; gap: 1.5rem; box-sizing: border-box; max-width: 1200px; margin: 0 auto; padding: 0 24px; }
  .banner-alur h1 { margin: 0 0 .5rem; color: #fff; font-size: clamp(1.7rem, 3.5vw, 2.4rem); }
  .banner-alur p { margin: 0; max-width: 680px; color: rgba(255,255,255,.85); line-height: 1.6; }
  .banner-alur img { width: 150px; height: auto; flex-shrink: 0; }
  @media (max-width: 640px) { .banner-alur img { display: none; } }

  .alur { max-width: 1000px; margin: 32px auto; padding: 0 16px; }
  .alur .pilihan { display: flex; width: max-content; max-width: 100%; margin: 0 auto 32px; padding: 5px; gap: 4px; border-radius: 999px; background: #e2e8f0; }
  .alur .pilihan button { padding: 10px 22px; border: 0; border-radius: 999px; background: transparent; color: #64748b; font: inherit; font-weight: 700; cursor: pointer; }
  .alur .pilihan button[aria-pressed="true"] { background: #fff; color: #1454df; box-shadow: 0 3px 10px rgba(15, 23, 42, .12); }
  .alur .pilihan .fa { margin-right: 8px; }
  .alur h2 { margin: 0 0 16px; color: #0f172a; font-size: 1.25rem; }
  .alur ol { list-style: none; margin: 0; padding: 0; display: grid; gap: 16px; }
  .alur .kartu { background: #fff; color: #44546a; border: 1px solid #dde3ee; border-radius: 16px; padding: 20px; box-shadow: 0 4px 14px rgba(20, 84, 223, .08); transition: transform .25s, border-color .25s; }
  .alur .kartu:hover { transform: translateY(-3px); border-color: #1454df; }
  .alur .atas { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; }
  .alur .no { width: 40px; height: 40px; line-height: 40px; border-radius: 50%; background: #1454df; color: #fff; font-weight: 700; text-align: center; }
  .alur .atas .fa { color: #94a3b8; font-size: 26px; }
  .alur h3 { margin: 0 0 8px; font-size: 1.1rem; color: #0f172a; }
  .alur p { margin: 0; line-height: 1.6; }
  .alur .tautan { display: inline-block; margin-top: 10px; color: #1454df; font-weight: 700; }
  @media (prefers-reduced-motion: reduce) { .alur .kartu { transition: none; } }

  /* Warna pembeda: hijau = gratis, oranye = berbayar, biru = loket */
  .alur .kolom { --warna: #1454df; --muda: #e6f0ff; }
  .alur .gratis, .alur .offline_gratis { --warna: #047857; --muda: #d1fae5; }
  .alur .berbayar, .alur .offline_berbayar { --warna: #b45309; --muda: #fef3c7; }
  .alur .panel { display: grid; grid-template-columns: minmax(0, 1fr) 48px minmax(0, 1fr); gap: 16px; }
  .alur .panel[hidden] { display: none; }
  .alur .panel.tunggal { grid-template-columns: minmax(0, 480px); justify-content: center; }
  .alur .kolom { transition: opacity .25s; }
  .alur .judul { text-align: center; margin-bottom: 20px; }
  .alur .judul h2 { margin: 0 0 8px; color: var(--warna); font-size: 1.35rem; }
  .alur .kartu { border-top: 4px solid var(--warna); }
  .alur .kartu:hover { border-color: var(--warna); }
  .alur .no { background: var(--warna); }
  .alur h3, .alur .tautan { color: var(--warna); }

  .alur .pembatas { position: relative; }
  @media (max-width: 700px) {
    .alur .panel, .alur .panel.tunggal { grid-template-columns: minmax(0, 1fr); }
    .alur .pembatas { height: 48px; }
  }

  /* Desain card: putih polos, nomor di pojok, ikon di kanan */
  .alur ol { gap: 24px; }
  .alur .kartu { position: relative; display: grid; grid-template-columns: minmax(0, 1fr) 40px; column-gap: 16px; align-content: start; padding: 30px 22px 22px; border: 0; border-radius: 18px; background: #fff; box-shadow: 0 6px 22px rgba(15, 23, 42, .1); transition: transform .25s, box-shadow .25s; }
  .alur .kartu:hover, .alur .kartu:focus, .alur .kartu:active { z-index: 2; transform: scale(1.05); box-shadow: 0 18px 40px rgba(15, 23, 42, .18); }
  .alur .kartu:focus-visible { outline: 3px solid var(--warna); outline-offset: 3px; }
  .alur .atas { display: contents; }
  .alur .no { position: absolute; top: -12px; left: -10px; width: 40px; height: 40px; line-height: 40px; border-radius: 50%; background: var(--warna); color: #fff; font-size: .95rem; box-shadow: 0 4px 10px rgba(15, 23, 42, .2); }
  .alur .atas .fa { grid-column: 2; grid-row: 1 / span 2; align-self: center; justify-self: center; color: var(--warna); font-size: 30px; }
  .alur .kartu h3, .alur .kartu p, .alur .kartu .tautan { grid-column: 1; }
  .alur .kartu h3 { margin: 0 0 6px; font-size: 1.05rem; line-height: 1.35; }
  .alur .kartu p { font-size: .92rem; color: #64748b; }
  .alur .kartu .tautan { justify-self: start; margin-top: 12px; font-size: .9rem; text-decoration: none; }
  @media (prefers-reduced-motion: reduce) { .alur .kartu { transition: none; } }

  /* Catatan konfirmasi WhatsApp */
  .alur .konfirmasi { display: flex; flex-wrap: wrap; align-items: center; gap: 16px; margin: 0 0 32px; padding: 16px 20px; border: 1px solid #a7f3d0; border-radius: 16px; background: #ecfdf5; color: #064e3b; }
  .alur .konfirmasi .fa { color: #059669; font-size: 30px; }
  .alur .konfirmasi[hidden] { display: none; }
  .alur .konfirmasi p { flex: 1 1 320px; }
  .alur .konfirmasi a { padding: 10px 18px; border-radius: 999px; background: #047857; color: #fff; font-weight: 700; font-size: .9rem; text-decoration: none; }
  .alur .kartu { box-sizing: border-box; min-height: 132px; }
</style>

<header class="banner-alur">
  <div class="isi">
    <div>
      <h1>Alur Pelayanan</h1>
      <p>Langkah permohonan data di PTSP Online BMKG Provinsi Kalimantan Barat, dari registrasi sampai dokumen diterima.</p>
    </div>
    <img src="img/simega-live-chat.png" alt="Maskot PTSP melambaikan tangan">
  </div>
</header>

<section class="alur">
  <div class="pilihan" role="group" aria-label="Pilih jalur pelayanan">
    <button type="button" data-jalur="online" aria-pressed="true"><i class="fa fa-globe" aria-hidden="true"></i>Jalur Online</button>
    <button type="button" data-jalur="offline" aria-pressed="false"><i class="fa fa-building" aria-hidden="true"></i>Jalur Offline (Loket)</button>
  </div>

  <?php
  // Nomor WA diambil dari data halaman Kontak
  $berkasKontak = __DIR__ . '/includes/kontak-data.php';
  $k = file_exists($berkasKontak) ? require $berkasKontak : [];
  $linkWa = !empty($k['wa']) ? 'https://wa.me/' . $k['wa'] : 'profil-kontak.php';
  ?>
  <div class="konfirmasi" role="note">
    <i class="fa fa-whatsapp" aria-hidden="true"></i>
    <p><strong>Penting:</strong> Untuk layanan <strong>Rp.0,-</strong> maupun <strong>berbayar</strong>, pemohon wajib mengonfirmasi permohonan melalui WhatsApp yang tertera setelah mengunggah data atau berkas persyaratan secara online.</p>
    <a href="<?= htmlspecialchars($linkWa) ?>" target="_blank" rel="noopener noreferrer">Konfirmasi via WhatsApp<?= !empty($k['wa_tampil']) ? ' (' . htmlspecialchars($k['wa_tampil']) . ')' : '' ?></a>
  </div>

  <?php
  $info = [
      'gratis'   => ['Permohonan Data Rp.0,-', 'GRATIS'],
      'berbayar' => ['Permohonan Data Berbayar', 'BERBAYAR'],
      'offline_gratis'   => ['Permohonan Data Rp.0,-', 'GRATIS'],
      'offline_berbayar' => ['Permohonan Data Berbayar', 'BERBAYAR'],
  ];
  $panel = ['online' => ['gratis', 'berbayar'], 'offline' => ['offline_gratis', 'offline_berbayar']];
  ?>
  <?php foreach ($panel as $mode => $daftarKolom): ?>
    <div class="panel<?= count($daftarKolom) === 1 ? ' tunggal' : '' ?>" data-jalur="<?= $mode ?>"<?= $mode === 'online' ? '' : ' hidden' ?>>
      <?php foreach ($daftarKolom as $urut => $kode): ?>
        <?php if ($urut === 1): ?>
          <div class="pembatas" aria-hidden="true"></div>
        <?php endif; ?>
        <div class="kolom <?= $kode ?>" data-kolom="<?= $kode ?>">
          <div class="judul">
            <h2><?= $info[$kode][0] ?></h2>
          </div>
          <ol>
            <?php foreach ($jalur[$kode] as $i => [$judul, $isi, $ikon]): ?>
              <li class="kartu" tabindex="0">
                <div class="atas">
                  <span class="no" aria-hidden="true"><?= sprintf('%02d', $i + 1) ?></span>
                  <i class="fa fa-<?= $ikon ?>" aria-hidden="true"></i>
                </div>
                <h3><?= htmlspecialchars($judul) ?></h3>
                <p><?= htmlspecialchars($isi) ?></p>
                <?php if ($mode === 'online' && $i === 0): ?>
                  <a class="tautan" href="formulir-permohonan.php">Akses Formulir Permohonan Data <i class="fa fa-external-link" aria-hidden="true"></i></a>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ol>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endforeach; ?>
</section>

<script>
(function () {
  const tombol = document.querySelectorAll('.alur .pilihan button');
  tombol.forEach(t => t.addEventListener('click', () => {
    tombol.forEach(x => x.setAttribute('aria-pressed', x === t));
    document.querySelectorAll('.alur .panel').forEach(p => p.hidden = p.dataset.jalur !== t.dataset.jalur);
    document.querySelector('.alur .konfirmasi').hidden = t.dataset.jalur !== 'online';
  }));

})();
</script>
<?php include 'includes/footer.php'; ?>