<?php
$pageTitle = 'Standar Layanan PTSP';
include 'includes/header.php';

// Disalin dari gambar Standar Pelayanan PTSP Online
$layanan = [
    ['Informasi Meteorologi', 'cloud', ['Informasi Cuaca Khusus', 'Klaim Asuransi', 'Informasi Lainnya']],
    ['Informasi Klimatologi', 'sun-o', ['Prakiraan Musim', 'Analisis Hujan Bulanan', 'Informasi Lainnya']],
    ['Informasi Geofisika', 'globe', ['Peta Kegempaan', 'Kejadian Petir', 'Informasi Lainnya']],
];
?>
<style>
  .standar { max-width: 1000px; margin: 32px auto; padding: 0 16px; color: #44546a; }
  .standar h1 { text-align: center; margin: 0 0 32px; }
  .standar h2 { color: #0f172a; font-size: 1.3rem; margin: 40px 0 16px; }
  .standar .baris { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; }
  .standar .kartu { display: block; width: 100%; padding: 0 0 20px; overflow: hidden; font: inherit; color: inherit; text-align: left; cursor: pointer; background: #fff; border: 3px solid transparent; border-radius: 18px; box-shadow: 0 8px 22px rgba(15, 23, 42, .1); transition: transform .25s, border-color .25s; }
  .standar .kartu:hover { transform: translateY(-4px); }
  .standar .kartu:focus-visible { outline: 3px solid #1454df; outline-offset: 3px; }
  .standar .kartu[aria-pressed="true"] { transform: scale(1.04); box-shadow: 0 14px 30px rgba(15, 23, 42, .18); }
  .standar .kepala { display: block; padding: 24px 16px 40px; text-align: center; color: #fff; background: #1454df; border-radius: 0 0 50% 50% / 0 0 28px 28px; }
  .standar .kartu:nth-child(2) .kepala { background: #059669; }
  .standar .kartu:nth-child(3) .kepala { background: #087fcb; }
  .standar .kepala .fa { display: block; font-size: 44px; margin-bottom: 10px; }
  .standar .nama { font-weight: 700; font-size: 1.05rem; }
  .standar .waktu { display: block; margin-top: 16px; text-align: center; font-size: 2.4rem; font-weight: 800; color: #0f172a; }
  .standar .ket { display: block; margin: 0 20px 12px; text-align: center; font-size: .85rem; line-height: 1.5; }
  .standar .item { display: block; padding: 6px 20px; }
  .standar .item .fa { color: #059669; margin-right: 8px; }
  .standar .jadwal { overflow: hidden; text-align: center; background: #fff; border: 0; border-radius: 18px; box-shadow: 0 8px 22px rgba(15, 23, 42, .08); padding-bottom: 20px; }
  .standar .jadwal h3 { margin: 0; padding: 14px; color: #fff; background: #1454df; font-size: 1.1rem; }
  .standar .jadwal.hari-ini h3 { background: #059669; }
  .standar .penanda { display: block; min-height: 1.4em; margin-top: 12px; font-size: .85rem; font-weight: 700; color: #047857; }
  .standar .jam { font-size: 1.6rem; font-weight: 800; color: #0f172a; margin: 4px 8px 12px; }
  .standar .rehat { display: inline-block; margin: 0; padding: 8px 14px; border-radius: 999px; background: #e6f0ff; color: #0f172a; font-size: .9rem; }
  .standar .rehat .fa { color: #1454df; margin-right: 8px; font-size: 1.1rem; vertical-align: -1px; }
  @media (prefers-reduced-motion: reduce) { .standar .kartu { transition: none; } }
  .standar .tunggu { opacity: 0; }
  .standar .naik { animation: naik .7s ease-out backwards; }
  @keyframes naik { from { opacity: 0; transform: translateY(60px); } }
  .standar .samping { display: flex; align-items: center; gap: 24px; }
  .standar .samping .baris { flex: 1; min-width: 0; }
  .standar .maskot { width: 240px; height: auto; flex-shrink: 0; }
  @media (max-width: 800px) {
    .standar .samping { flex-direction: column; }
    .standar .samping .baris { flex: none; width: 100%; }
    .standar .maskot { width: 130px; }
    .standar .samping { gap: 12px; }
  }
<<<<<<< Updated upstream
  .banner-standar { background: #071d49; color: #fff; padding: 2.25rem 0; }
  .banner-standar .isi { box-sizing: border-box; max-width: 1200px; margin: 0 auto; padding: 0 24px; }
  .banner-standar h1 { margin: 0 0 .5rem; color: #fff; font-size: clamp(1.7rem, 3.5vw, 2.4rem); }
  .banner-standar p { margin: 0; max-width: 680px; color: rgba(255,255,255,.85); line-height: 1.6; }

  /* Tampilan baru jadwal */
  .standar .jadwal { position: relative; padding-bottom: 24px; border-radius: 24px; border: 1px solid #e2e8f0; }
  .standar .jadwal h3 { position: relative; overflow: hidden; padding: 24px; font-size: 1.3rem;
                        background: linear-gradient(135deg, #0b2a6b, #1454df); }
  .standar .jadwal h3::after { content: ""; position: absolute; right: -28px; top: -42px; width: 100px; height: 100px;
                               border-radius: 50%; border: 18px solid rgba(255,255,255,.14); }
  .standar .jadwal.hari-ini { border-color: #10b981; box-shadow: 0 0 0 4px rgba(16,185,129,.18), 0 18px 36px rgba(5,150,105,.2); }
  .standar .jadwal.hari-ini h3 { background: linear-gradient(135deg, #047857, #10b981); }
  .standar .penanda { min-height: 30px; margin-top: 16px; }
  .standar .penanda:not(:empty) { width: max-content; margin-left: auto; margin-right: auto; padding: 4px 16px;
                                  line-height: 22px; border-radius: 999px; background: #d1fae5; }
  .standar .jam { font-size: clamp(1.5rem, 4vw, 2.1rem); margin: 8px 8px 16px; }

=======
  .banner-standar { background: #061d49; color: #fff; padding: 40px 0; }
  .banner-standar .isi { display: flex; align-items: center; justify-content: space-between; gap: 24px; width: 100%; padding: 0 clamp(18px, 4vw, 48px); box-sizing: border-box; margin: 0 auto; }
  .banner-standar h1 { margin: 0 0 .5rem; color: #fff; font-size: clamp(1.7rem, 3.5vw, 2.4rem); line-height: 1.2; }
  .banner-standar p { margin: 0; max-width: 620px; line-height: 1.6; color: #dbe3ef; text-align: justify; }
  .banner-standar img { width: 180px; height: auto; flex-shrink: 0; }
  @media (max-width: 700px) {
    .banner-standar { padding: 28px 0; }
    .banner-standar img { width: 96px; }
  }
>>>>>>> Stashed changes
</style>

<header class="banner-standar">
  <div class="isi">
    <div>
      <h1>Standar Layanan PTSP</h1>
      <p>Waktu pengerjaan dan jadwal pelayanan PTSP Online BMKG Provinsi Kalimantan Barat.</p>
    </div>
  </div>
</header>

<section class="standar">
  <h2>Waktu pengerjaan</h2>
  <div class="baris">
    <?php foreach ($layanan as [$nama, $ikon, $daftar]): ?>
      <button type="button" class="kartu" aria-pressed="false">
        <span class="kepala">
          <i class="fa fa-<?= $ikon ?>" aria-hidden="true"></i>
          <span class="nama"><?= htmlspecialchars($nama) ?></span>
        </span>
        <span class="waktu">60 Menit</span>
        <span class="ket">Untuk setiap satu analisis dan satu lokasi kejadian</span>
        <?php foreach ($daftar as $d): ?>
          <span class="item"><i class="fa fa-check-circle" aria-hidden="true"></i><?= htmlspecialchars($d) ?></span>
        <?php endforeach; ?>
      </button>
    <?php endforeach; ?>
  </div>

  <h2>Jadwal pelayanan</h2>
  <div class="samping">
  <div class="baris">
    <div class="jadwal" data-hari="1,2,3,4">
      <h3>Senin - Kamis</h3>
      <span class="penanda"></span>
      <p class="jam">08.00 - 15.00 WIB</p>
      <p class="rehat"><i class="fa fa-clock-o" aria-hidden="true"></i>Istirahat 12.00 - 13.00 WIB</p>
    </div>
    <div class="jadwal" data-hari="5">
      <h3>Jumat</h3>
      <span class="penanda"></span>
      <p class="jam">08.00 - 15.30 WIB</p>
      <p class="rehat"><i class="fa fa-clock-o" aria-hidden="true"></i>Istirahat 11.30 - 13.00 WIB</p>
    </div>
  </div>
  </div>
</section>

<script>
(function () {
  const kartu = document.querySelectorAll('.standar .kartu');
  kartu.forEach(k => k.addEventListener('click', () => {
    kartu.forEach(x => x.setAttribute('aria-pressed', x === k));
  }));

  function cekJadwal() {
    // Geser ke WIB (UTC+7), apa pun zona waktu pengunjung
    const wib = new Date(Date.now() + 7 * 3600000);
    const hari = wib.getUTCDay();
    document.querySelectorAll('.standar .jadwal').forEach(j => {
      const sekarang = j.dataset.hari.split(',').includes(String(hari));
      j.classList.toggle('hari-ini', sekarang);
      j.querySelector('.penanda').textContent = sekarang ? 'Hari ini' : '';
    });
  }

  // Card meluncur naik saat mulai terlihat di layar
  if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const pengamat = new IntersectionObserver(daftar => {
      daftar.filter(d => d.isIntersecting).forEach((d, i) => {
        d.target.style.animationDelay = (i * 0.15) + 's';
        d.target.classList.replace('tunggu', 'naik');
        d.target.addEventListener('animationend', () => d.target.classList.remove('naik'), { once: true });
        pengamat.unobserve(d.target);
      });
    }, { threshold: 0.15 });
    document.querySelectorAll('.standar .kartu, .standar .jadwal, .standar .maskot').forEach(el => {
      el.classList.add('tunggu');
      pengamat.observe(el);
    });
  }

  cekJadwal();
  setInterval(cekJadwal, 60000);
})();
</script>
<?php include 'includes/footer.php'; ?>