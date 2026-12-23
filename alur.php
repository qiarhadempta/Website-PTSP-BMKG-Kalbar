<?php
$pageTitle = 'Alur Pelayanan';
include 'includes/header.php';

// Disalin dari infografis Alur Pelayanan PTSP Online
$langkah = [
    ['Registrasi pelanggan', 'Bagi pelanggan yang belum mempunyai akun, dapat melakukan registrasi terlebih dahulu untuk memperoleh akun agar dapat login.'],
    ['Login aplikasi', 'Bagi pelanggan yang sudah mempunyai akun, dapat langsung login ke aplikasi PTSP.'],
    ['Melengkapi data', 'Bagi pelanggan yang baru pertama login, wajib melengkapi data pribadi agar menu permintaan data di halaman utama dapat tampil.'],
    ['Input permintaan data', 'Pelanggan mengisi jenis kegiatan, jenis permintaan data, dan lokasi data yang dibutuhkan.'],
    ['Unggah syarat', 'Pelanggan melakukan upload berkas yang menjadi syarat dalam permohonan data.'],
    ['Terima invoice', 'Pelanggan yang telah mengunggah berkas syarat permohonan data secara lengkap akan mendapatkan invoice pembayaran jika data atau informasi tersedia.'],
    ['Unggah bukti bayar', 'Pelanggan yang sudah melakukan pembayaran, melakukan upload bukti bayar di aplikasi PTSP dan menunggu verifikasi pembayaran.'],
    ['Permohonan data diproses', 'Setelah pembayaran terverifikasi, permohonan data pelanggan akan diproses.'],
    ['Unduh dokumen', 'Permohonan data selesai diproses, pelanggan dapat mengunduh dokumen berupa surat pengantar, kuitansi, dan data yang dibutuhkan di aplikasi PTSP.'],
    ['Permohonan data selesai', 'Proses permohonan data selesai. Pelanggan selanjutnya dapat mengisi survey IKM.'],
];
?>
  <h1 style="text-align:center; margin-top:32px">Alur Pelayanan</h1>

<style>
  .alur { max-width: 900px; margin: 32px auto; padding: 0 16px; }
  .alur ol { list-style: none; margin: 0; padding: 0; position: relative; }
  .alur ol::before { content: ""; position: absolute; top: 24px; bottom: var(--sisa, 0px); left: 50%; width: 2px; margin-left: -1px; background: #059669; }
  .alur li { position: relative; width: 50%; margin-left: 50%; padding: 0 0 32px 48px; box-sizing: border-box; }
  .alur li:nth-child(odd) { margin-left: 0; padding: 0 48px 32px 0; text-align: left; }
  .alur .no { position: absolute; top: 4px; left: -20px; width: 40px; height: 40px; line-height: 40px; border-radius: 50%; background: #1454df; color: #fff; font-weight: 700; text-align: center; }
  .alur li:nth-child(odd) .no { left: auto; right: -20px; }
  .alur li:nth-child(2) .no { background: #059669; }
  .alur .kartu { background: #fff; color: #44546a; border: 1px solid #dde3ee; border-radius: 12px; padding: 20px; box-shadow: 0 4px 14px rgba(20, 84, 223, .08); }
  .alur h3 { margin: 0 0 8px; font-size: 1.1rem; color: #0f172a; }
  .alur p { margin: 0; line-height: 1.6; }

  @media (max-width: 700px) {
    .alur ol::before { left: 20px; }
    .alur li, .alur li:nth-child(odd) { width: 100%; margin-left: 0; padding: 0 0 24px 56px; text-align: left; }
    .alur .no, .alur li:nth-child(odd) .no { left: 0; right: auto; }
  }
  .alur li.garis { position: absolute; top: 24px; left: 50%; width: 4px; height: 0; margin: 0 0 0 -2px; padding: 0; border-radius: 4px; background: #10b981; transition: height .15s linear; }
  .alur .no { z-index: 1; transition: transform .25s, background .25s, box-shadow .25s; }
  .alur li.lewat .no { background: #10b981; }
  .alur li.pilih .no { transform: scale(1.2); box-shadow: 0 0 0 7px rgba(16, 185, 129, .2); }
  .alur .kartu { cursor: pointer; transition: transform .25s, border-color .25s, box-shadow .25s; }
  .alur .kartu:hover, .alur li.pilih .kartu { transform: translateY(-4px); box-shadow: 0 10px 24px rgba(5, 150, 105, .18); }
  .alur .kartu:focus-visible { outline: 3px solid #1454df; outline-offset: 3px; }
  @media (max-width: 700px) { .alur li.garis { width: 4px; margin: 0 0 0 -2px; padding: 0; left: 20px; } }
  @media (prefers-reduced-motion: reduce) { .alur .garis, .alur .no, .alur .kartu { transition: none; } }
  @media (max-width: 700px) {
    .alur li:not(.garis) { padding-bottom: 12px; }
    .alur .kartu { padding: 14px; }
    .alur h3 { font-size: 1rem; }
    .alur p { font-size: .875rem; line-height: 1.5; }
  }
  .alur li.pilih .kartu { background: #ecfdf5; border-color: #10b981; }
  .alur .ikon { display: inline-block; width: 40px; height: 40px; line-height: 40px; margin-right: 10px; border-radius: 10px; background: #e6f0ff; color: #1454df; font-size: 18px; text-align: center; vertical-align: middle; transition: background .25s, color .25s, transform .25s; }
  .alur .atas { display: flex; align-items: center; gap: 12px; margin-bottom: 12px; }
  .alur .atas .ikon { flex-shrink: 0; margin: 0; }
  .alur .atas h3 { margin: 0; }
  .alur .kartu:hover .ikon { transform: scale(1.12) rotate(-6deg); }
  .alur li.pilih .ikon { background: #059669; color: #fff; }
  @media (prefers-reduced-motion: reduce) { .alur .ikon { transition: none; } }
</style>

<?php $ikon = ['user-plus', 'sign-in', 'address-card-o', 'pencil-square-o', 'upload', 'file-text-o', 'credit-card', 'hourglass-half', 'download', 'check-circle']; ?>
<section class="alur">
  <ol>
    <li class="garis" aria-hidden="true"></li>
    <?php foreach ($langkah as $i => [$judul, $isi]): ?>
      <li>
        <span class="no" aria-hidden="true"><?= $i + 1 ?></span>
        <div class="kartu" tabindex="0">
          <div class="atas">
            <i class="ikon fa fa-<?= $ikon[$i] ?? 'circle' ?>" aria-hidden="true"></i>
            <h3><?= htmlspecialchars($judul) ?></h3>
          </div>
          <p><?= htmlspecialchars($isi) ?></p>
        </div>
      </li>
    <?php endforeach; ?>
  </ol>
</section>

<script>
(function () {
  const daftar = document.querySelector('.alur ol');
  const garis = daftar.querySelector('.garis');
  const item = daftar.querySelectorAll('li:not(.garis)');

  function isiGaris() {
    const kotak = daftar.getBoundingClientRect();
    const mentok = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 2;
    const tinggi = mentok ? kotak.height : Math.max(0, Math.min(kotak.height, window.innerHeight * 0.6 - kotak.top));
    const akhir = item[item.length - 1].offsetTop + 24; // tengah bulatan terakhir
    garis.style.height = Math.max(0, Math.min(tinggi, akhir) - 24) + 'px';
    daftar.style.setProperty('--sisa', (kotak.height - akhir) + 'px');
    item.forEach(li => li.classList.toggle('lewat', li.offsetTop + 24 <= tinggi));
  }

  item.forEach(li => {
    const kartu = li.querySelector('.kartu');
    const pilih = () => item.forEach(x => x.classList.toggle('pilih', x === li));
    kartu.addEventListener('click', pilih);
    kartu.addEventListener('focus', pilih);
  });

  window.addEventListener('scroll', isiGaris, { passive: true });
  window.addEventListener('resize', isiGaris);
  isiGaris();
})();
</script>
<?php include 'includes/footer.php'; ?>