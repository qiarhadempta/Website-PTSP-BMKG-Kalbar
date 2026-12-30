<?php
$pageTitle = 'Jaringan UPT BMKG Kalimantan Barat | PTSP BMKG Kalbar';
if (file_exists(__DIR__ . '/includes/header.php')) {
    include __DIR__ . '/includes/header.php';
}
if (!function_exists('e')) {
    function e($value): string { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
}

// Data 8 UPT BMKG Kalimantan Barat
$daftarUpt = [
    [
        'nama'      => 'Stasiun Meteorologi Kelas I Supadio',
        'kota'      => 'Kubu Raya',
        'foto'      => 'img/upt/supadio.jpg',
        'alamat'    => 'Jl. Adi Sucipto Km. 17, Komp. Bandara Supadio, Kubu Raya',
        'koordinat' => '0.0753° LS dan 109.1908° BT', 
        'elevasi'   => '3 meter dpl',
        'telp'      => '(0561) 721142',
        'email'     => 'stamet.supadio@bmkg.go.id',
        'wa'        => '08115711567',
        'map_embed' => 'https://www.google.com/maps?q=Stasiun+Meteorologi+Supadio+Pontianak&output=embed',
        'map_link'  => 'https://maps.google.com/?q=Stasiun+Meteorologi+Supadio+Pontianak',
    ],
    [
        'nama'      => 'Stasiun Klimatologi Kelas II Kalimantan Barat',
        'kota'      => 'Mempawah',
        'foto'      => 'img/upt/mempawah.jpg',
        'alamat'    => 'Jl. Raya Pontianak - Mempawah km. 20,5 Sungai Nipah, Kec. Jongkat, Kab. Mempawah, Kalimantan Barat',
        'koordinat' => '0.0753° LS dan 109.1908° BT',
        'elevasi'   => '2 meter dpl',
        'telp'      => '(0561) 747-141 / 747-845',
        'email'     => 'staklim.mempawah@bmkg.go.id',
        'wa'        => '082157882020',
        'map_embed' => 'https://www.google.com/maps?q=Stasiun+Klimatologi+Kelas+II+Kalimantan+Barat&output=embed',
        'map_link'  => 'https://maps.google.com/?q=Stasiun+Klimatologi+Kelas+II+Kalimantan+Barat',
    ],
    [
        'nama'      => 'Stasiun Meteorologi Kelas III Tebelian',
        'kota'      => 'Sintang',
        'foto'      => 'img/upt/sintang-nu.jpg',
        'alamat'    => 'Manter, Kec. Sungai Tebelian, Kab. Sintang, Kalimantan Barat, 78661',
        'koordinat' => '-0.042685° LS, 111.459653° BT',
        'elevasi'   => '28.96 meter dpl',
        'telp'      => '(0565) 202-3900',
        'email'     => 'stamet.sintang@bmkg.go.id',
        'wa'        => '089654465868',
        'map_embed' => 'https://www.google.com/maps?q=Stasiun+Meteorologi+Tebelian+Sintang&output=embed',
        'map_link'  => 'https://maps.google.com/?q=Stasiun+Meteorologi+Tebelian+Sintang',
    ],
    [
        'nama'      => 'Stasiun Meteorologi Kelas III Rahadi Oesman',
        'kota'      => 'Ketapang',
        'foto'      => 'img/upt/ketapang.jpg',
        'alamat'    => 'Jl. Pattimura No. 11, Desa Kalinilam, Kec. Delta Pawan, Kab. Ketapang, Kalimantan Barat',
        'koordinat' => '01°49′ LS dan 109°57′ BT',
        'elevasi'   => '9 meter dpl',
        'telp'      => '(0534) 32706',
        'email'     => 'stamet.ketapang@bmkg.go.id',
        'wa'        => '08115787121',
        'map_embed' => 'https://www.google.com/maps?q=Stasiun+Meteorologi+Rahadi+Oesman+Ketapang&output=embed',
        'map_link'  => 'https://maps.google.com/?q=Stasiun+Meteorologi+Rahadi+Oesman+Ketapang',
    ],
    [
        'nama'      => 'Stasiun Meteorologi Kelas III Pangsuma',
        'kota'      => 'Kapuas Hulu',
        'foto'      => 'img/upt/putussibau.jpg',
        'alamat'    => 'Jl. Adi Sucipto, Kompleks Bandara Pangsuma Putussibau, Kab. Kapuas Hulu, Kalimantan Barat',
        'koordinat' => '00° 50′ 21″ LU dan 112° 56′ 03″ BT',
        'elevasi'   => '42.5 meter dpl',
        'telp'      => '(0567) 2020-263',
        'email'     => 'stamet.putussibau@bmkg.go.id',
        'wa'        => '085787308413',
        'map_embed' => 'https://www.google.com/maps?q=Stasiun+Meteorologi+Pangsuma+Putussibau&output=embed',
        'map_link'  => 'https://maps.google.com/?q=Stasiun+Meteorologi+Pangsuma+Putussibau',
    ],
    [
        'nama'      => 'Stasiun Meteorologi Kelas III Paloh',
        'kota'      => 'Sambas',
        'foto'      => 'img/upt/paloh.jpg',
        'alamat'    => 'Jl. Bandar Udara Liku, Kec. Paloh, Kab. Sambas, Kalimantan Barat',
        'koordinat' => '01° 44′ 4″ LU 109° 19′ 5″ BT',
        'elevasi'   => '15 meter dpl',
        'telp'      => '(0562) 439-5087',
        'email'     => 'stamet.paloh@bmkg.go.id',
        'wa'        => '081156511000',
        'map_embed' => 'https://www.google.com/maps?q=Stasiun+Meteorologi+Paloh+Sambas&output=embed',
        'map_link'  => 'https://maps.google.com/?q=Stasiun+Meteorologi+Paloh+Sambas',
    ],
    [
        'nama'      => 'Stasiun Meteorologi Kelas III Nanga Pinoh',
        'kota'      => 'Melawi',
        'foto'      => 'img/upt/pinoh.jpg',
        'alamat'    => 'Jl. Juang km 2,5 Kompleks Bandara Nanga Pinoh, Kec. Nanga Pinoh, Kab. Melawi, Kalimantan Barat',
        'koordinat' => '111.75° BT 0.35° LS',
        'elevasi'   => '37 meter dpl',
        'telp'      => '(0568) 21330',
        'email'     => 'stametnangapinoh@yahoo.com',
        'wa'        => '08115666675',
        'map_embed' => 'https://www.google.com/maps?q=Stasiun+Meteorologi+Nanga+Pinoh+Melawi&output=embed',
        'map_link'  => 'https://maps.google.com/?q=Stasiun+Meteorologi+Nanga+Pinoh+Melawi',
    ],
    [
        'nama'      => 'Stasiun Meteorologi Kelas IV Maritim',
        'kota'      => 'Pontianak',
        'foto'      => 'img/upt/stamar.jpg',
        'alamat'    => 'Jl. Pelabuhan (kompleks pelabuhan Dwikora) Kota Pontianak, Kalimantan Barat',
        'koordinat' => '0°01′13.3″LS 109°20′16.0″BT',
        'elevasi'   => '1.5 meter dpl',
        'telp'      => '(0561) 769-906',
        'email'     => 'stamar.pontianak@bmkg.go.id / maritimpontianak@gmail.com',
        'wa'        => '08989111213',
        'map_embed' => 'https://www.google.com/maps?q=Stasiun+Meteorologi+Maritim+Pontianak&output=embed',
        'map_link'  => 'https://maps.google.com/?q=Stasiun+Meteorologi+Maritim+Pontianak',
    ],
];
?>

<style>
  .ptsp-page {
    --navy:#071d49; --blue:#1454df; --ink:#15233d; --muted:#64748b;
    --line:#e2e8f0; --surface:#fff; --bg:#f4f6f9; --radius:18px;
    background: var(--bg); color: var(--ink);
  }
  .ptsp-page *, .ptsp-page *::before, .ptsp-page *::after { box-sizing: border-box; }
  .ptsp-container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

  .ptsp-pagehead { background: var(--navy); color: #fff; padding: 2.25rem 0; }
  .ptsp-pagehead h1 { margin: 0 0 .45rem; font-size: clamp(1.7rem, 3.5vw, 2.3rem); }
  .ptsp-pagehead p { margin: 0; color: rgba(255,255,255,.85); max-width: 680px; line-height: 1.6; text-align: justify; }

  .upt-section { padding: 2.5rem 0 3.5rem; }
  .upt-grid { display: grid; gap: 1.25rem; grid-template-columns: repeat(4, 1fr); }
  @media (max-width: 1024px) { .upt-grid { grid-template-columns: repeat(2, 1fr); } }
  @media (max-width: 560px)  { .upt-grid { grid-template-columns: 1fr; } }

  .upt-card {
    background: var(--surface);
    border: 0;
    border-radius: var(--radius);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    text-align: center;
    padding: 0;
    cursor: pointer;
    font: inherit;
    color: inherit;
    box-shadow: 0 0 0 1px var(--line), 0 6px 18px rgba(7,29,73,.05);
    transition: transform .2s ease, box-shadow .2s ease;
  }
  .upt-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 0 0 1px #bfdbfe, 0 14px 28px rgba(7,29,73,.1);
  }
  .upt-thumb {
    width: 100%;
    aspect-ratio: 16/10;
    object-fit: cover;
    background: #e2e8f0;
    display: block;
    border-radius: var(--radius) var(--radius) 0 0;
  }
  
  .upt-card-body { padding: 1rem 1.1rem 1.25rem; display: flex; flex-direction: column; align-items: center; flex: 1; gap: .3rem; }
  .upt-card-body h2 { margin: 0; font-size: .98rem; line-height: 1.4; color: var(--navy); }
  .upt-kota { font-size: .88rem; color: var(--muted); }
  .upt-more {
    margin-top: auto; padding-top: .85rem; width: 100%;
    font-size: .84rem; font-weight: 700; color: var(--blue);
  }

  /* === MODAL === */
  .upt-modal {
    position: fixed; inset: 0; z-index: 9999; display: none;
    align-items: center; justify-content: center; padding: 20px;
    background: rgba(7,29,73,.6); backdrop-filter: blur(2px);
  }
  .upt-modal.open { display: flex; }
  .upt-modal-dialog {
    background: var(--bg); border-radius: 18px; width: 100%; max-width: 1040px;
    max-height: 90vh; display: flex; flex-direction: column; overflow: hidden;
    box-shadow: 0 24px 60px rgba(7,29,73,.3);
  }
  .upt-modal-head {
    background: var(--surface); padding: 1rem 1.5rem; border-bottom: 1px solid var(--line);
    display: flex; align-items: center; justify-content: space-between; gap: 1rem;
  }
  .upt-modal-head span { font-weight: 700; font-size: 1rem; color: var(--navy); }
  .upt-close-x { border: none; background: transparent; font-size: 1.5rem; line-height: 1;
                 cursor: pointer; color: var(--muted); padding: 0 .25rem; }
  .upt-close-x:hover { color: var(--navy); }

  .upt-modal-body { padding: 1.25rem; overflow-y: auto; }
  .upt-modal-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; align-items: stretch; }
  @media (max-width: 860px) { .upt-modal-grid { grid-template-columns: 1fr; } }

  .upt-col {
    background: var(--surface); border: 1px solid var(--line);
    border-radius: 14px; padding: 1.15rem; display: flex; flex-direction: column; gap: .75rem;
    overflow: hidden;
  }
  .upt-col-foto {
    padding: 0; gap: 0; border: 0; box-shadow: 0 0 0 1px var(--line);
  }
  .upt-col-foto h3 {
    padding: 1.15rem 1.15rem .85rem;
  }
  .upt-col h3 { margin: 0; font-size: 1rem; color: var(--navy); line-height: 1.4; }
  .upt-modal-img {
    width: 100%; flex: 1; min-height: 220px; object-fit: cover; display: block; background: #e2e8f0;
    border-radius: 0 0 14px 14px;
  }

  .upt-info-list { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: .75rem; }
  .upt-info-list li { display: flex; flex-direction: column; gap: .1rem; font-size: .9rem; line-height: 1.5; }
  .upt-info-label { font-size: .75rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .03em; }
  .upt-info-list a { color: var(--blue); text-decoration: none; word-break: break-word; }
  .upt-info-list a:hover { text-decoration: underline; }

  .upt-map-wrap { flex: 1; display: flex; flex-direction: column; gap: .6rem; min-height: 240px; }
  .upt-map-wrap iframe { width: 100%; flex: 1; min-height: 220px; border: 0; border-radius: 10px; }
  .upt-map-link { font-size: .85rem; font-weight: 700; color: var(--blue); text-decoration: none; }
  .upt-map-link:hover { text-decoration: underline; }

  .upt-modal-foot {
    background: var(--surface); padding: .85rem 1.5rem; border-top: 1px solid var(--line);
    display: flex; justify-content: flex-end;
  }
  .upt-close-btn { border: none; background: var(--muted); color: #fff; font-weight: 600;
                   padding: .5rem 1.1rem; border-radius: 8px; cursor: pointer; font-size: .9rem; }
  .upt-close-btn:hover { background: var(--navy); }
</style>

<div class="ptsp-page">
  <header class="ptsp-pagehead">
    <div class="ptsp-container">
      <h1>Jaringan UPT BMKG Kalimantan Barat</h1>
      <p>Pilih Unit Pelaksana Teknis (UPT) di bawah ini untuk melihat profil, alamat lengkap, titik koordinat, kontak layanan, dan lokasi peta.</p>
    </div>
  </header>

  <section class="upt-section">
    <div class="ptsp-container">
      <div class="upt-grid">
        <?php foreach ($daftarUpt as $upt):
          $fotoPath = __DIR__ . '/' . $upt['foto'];
          $fotoUrl  = $upt['foto'] . (file_exists($fotoPath) ? '?v=' . filemtime($fotoPath) : '');
        ?>
          <button type="button" class="upt-card"
            data-nama="<?= e($upt['nama']) ?>"
            data-kota="<?= e($upt['kota']) ?>"
            data-foto="<?= e($fotoUrl) ?>"
            data-alamat="<?= e($upt['alamat']) ?>"
            data-koordinat="<?= e($upt['koordinat']) ?>"
            data-elevasi="<?= e($upt['elevasi']) ?>"
            data-telp="<?= e($upt['telp']) ?>"
            data-email="<?= e($upt['email']) ?>"
            data-wa="<?= e($upt['wa']) ?>"
            data-map-embed="<?= e($upt['map_embed']) ?>"
            data-map-link="<?= e($upt['map_link']) ?>">
            <img src="<?= e($fotoUrl) ?>" alt="<?= e($upt['nama']) ?>" class="upt-thumb" loading="lazy">
            <div class="upt-card-body">
              <h2><?= e($upt['nama']) ?></h2>
              <span class="upt-kota"><?= e($upt['kota']) ?></span>
              <span class="upt-more">Lihat detail &amp; lokasi →</span>
            </div>
          </button>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</div>

<!-- MODAL DETAIL UPT -->
<div class="upt-modal" id="uptModal" role="dialog" aria-modal="true" aria-labelledby="uptModalTitle">
  <div class="upt-modal-dialog">
    <div class="upt-modal-head">
      <span>Profil UPT BMKG Kalbar</span>
      <button type="button" class="upt-close-x" id="uptCloseX" aria-label="Tutup">&times;</button>
    </div>

    <div class="upt-modal-body">
      <div class="upt-modal-grid">
        <!-- Kolom 1: Nama & Foto -->
        <div class="upt-col upt-col-foto">
          <h3 id="uptModalTitle"></h3>
          <img id="uptModalImg" src="" alt="" class="upt-modal-img">
        </div>

        <!-- Kolom 2: Kontak & Info Teknis -->
        <div class="upt-col">
          <h3>Kontak Kami:</h3>
          <ul class="upt-info-list">
            <li><span class="upt-info-label">Alamat</span><span id="uptAlamat"></span></li>
            <li><span class="upt-info-label">Koordinat</span><span id="uptKoordinat"></span></li>
            <li><span class="upt-info-label">Elevasi</span><span id="uptElevasi"></span></li>
            <li><span class="upt-info-label">Telepon</span><span id="uptTelp"></span></li>
            <li><span class="upt-info-label">Email</span><a id="uptEmail" href="#"></a></li>
            <li><span class="upt-info-label">WhatsApp</span><a id="uptWa" href="#" target="_blank" rel="noopener noreferrer"></a></li>
          </ul>
        </div>

        <!-- Kolom 3: Peta -->
        <div class="upt-col">
          <h3>Cek Lokasi Kami:</h3>
          <div class="upt-map-wrap">
            <iframe id="uptMapFrame" src="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Peta Lokasi UPT"></iframe>
            <a id="uptMapLink" href="#" target="_blank" rel="noopener noreferrer" class="upt-map-link">Buka di Google Maps ↗</a>
          </div>
        </div>
      </div>
    </div>

    <div class="upt-modal-foot">
      <button type="button" class="upt-close-btn" id="uptCloseBtn">Tutup</button>
    </div>
  </div>
</div>

<script>
  (function () {
    const modal = document.getElementById('uptModal');
    const closeX = document.getElementById('uptCloseX');
    const closeBtn = document.getElementById('uptCloseBtn');
    const mapFrame = document.getElementById('uptMapFrame');

    function openModal(card) {
      const d = card.dataset;
      document.getElementById('uptModalTitle').textContent = d.nama + ', ' + d.kota;
      const img = document.getElementById('uptModalImg');
      img.src = d.foto;
      img.alt = d.nama;

      document.getElementById('uptAlamat').textContent = d.alamat;
      document.getElementById('uptKoordinat').textContent = d.koordinat;
      document.getElementById('uptElevasi').textContent = d.elevasi;
      document.getElementById('uptTelp').textContent = d.telp;

      const emailEl = document.getElementById('uptEmail');
      emailEl.textContent = d.email;
      emailEl.href = 'mailto:' + d.email;

      const waEl = document.getElementById('uptWa');
      waEl.textContent = d.wa;
      waEl.href = 'https://wa.me/' + d.wa.replace(/^0/, '62').replace(/\D/g, '');

      mapFrame.src = d.mapEmbed;
      document.getElementById('uptMapLink').href = d.mapLink;

      modal.classList.add('open');
      document.body.style.overflow = 'hidden';
    }

    function closeModal() {
      modal.classList.remove('open');
      document.body.style.overflow = '';
      mapFrame.src = '';
    }

    document.querySelectorAll('.upt-card').forEach(card => {
      card.addEventListener('click', () => openModal(card));
    });
    closeX.addEventListener('click', closeModal);
    closeBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', e => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && modal.classList.contains('open')) closeModal(); });
  })();
</script>

<?php
if (file_exists(__DIR__ . '/includes/footer.php')) {
    include __DIR__ . '/includes/footer.php';
}
?>