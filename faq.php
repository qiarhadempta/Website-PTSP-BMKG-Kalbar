<?php
$pageTitle = 'FAQ — PTSP BMKG Kalimantan Barat';
if (file_exists(__DIR__ . '/includes/header.php')) {
    include __DIR__ . '/includes/header.php';
}
if (!function_exists('e')) {
    function e($value): string { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
}

$daftarFaq = [
    [
        'tanya' => 'Mengapa beberapa stasiun tidak muncul pada peta tren, meskipun plot time seri tersedia?',
        'jawab' => '<p>Untuk nilai tren yang dihitung, stasiun harus memiliki sedikitnya 80% dari periode yang akan dihitung trennya. Sebagai contoh, untuk jangka waktu tren 1901–1999 (99 tahun), minimal 80 tahun data yang valid harus dimiliki. Juga, hasil uji homogenitas untuk seri yang mendasari harus \'berguna\' atau \'diragukan\' untuk periode ini. Jika hasil tes adalah \'tersangka\' atau kurang dari 80% dari tren periode data indeks yang valid, tren untuk stasiun tersebut tidak dihitung dan karena itu tidak diplot pada peta tren. Time seri plot dihasilkan jika data indeks yang valid tersedia untuk stasiun yang bersangkutan, dengan batasan nilai indeks untuk tahun yang bersangkutan hanya dihitung jika data yang hilang tidak lebih dari 3%.</p>',
    ],
    [
        'tanya' => 'Bagaimana cara mengajukan permohonan layanan informasi di kantor PTSP BMKG Kalbar?',
        'jawab' => '<p>Cara mengajukan permohonan layanan informasi di kantor PTSP BMKG Kalbar adalah sebagai berikut:</p>
            <ol>
                <li>Datang langsung ke Gedung Pelayanan Terpadu Satu Pintu (PTSP) BMKG Kalbar di Jalan Adi Sucipto Km. 9.2, Desa Parit Baru, Kec. Sungai Raya, Kab. Kubu Raya, Kalimantan Barat, kirim email ke <strong>stamet.supadio@bmkg.go.id</strong>, atau hubungi WhatsApp <strong>0811-5711-567</strong> dengan membawa: Surat Permohonan yang ditandatangani (jika dari perusahaan, dibubuhkan stempel perusahaan), Surat tugas (jika dari perusahaan menugaskan orang lain untuk mengurus permohonan ke BMKG), dan Fotokopi KTP pemohon.</li>
                <li>Petugas PTSP membuatkan formulir permohonan dari PTSP yang akan ditandatangani oleh pemohon.</li>
                <li>Melakukan pembayaran (khusus untuk permohonan analisa cuaca, pembayaran dilakukan di awal masuk berkas permohonan), dengan cara: pembayaran tunai ke bendahara penerima yang bertugas di PTSP, atau transfer ke rek. Bendahara Penerima BMKG Kalbar (jika sudah melakukan transfer harus mengirimkan bukti transfernya ke PTSP).</li>
                <li>Jika berkas permohonan sudah lengkap, permohonan akan diproses dalam waktu kurang lebih 14 hari kerja, khusus analisa cuaca pengerjaannya kurang lebih 14 hari kerja per lokasi per harinya.</li>
                <li>Jika hasil sudah ada, petugas PTSP akan segera menghubungi pemohon melalui telepon atau email untuk mengambil hasil di kantor Pelayanan Terpadu Satu Pintu (PTSP) BMKG Kalbar.</li>
                <li>Pembayaran khusus untuk kalibrasi alat Meteorologi, Klimatologi, dan Geofisika: membayar sesuai total tagihan kalibrasi alat yang akan diambil pemohon berdasarkan nomor order alat yang diperoleh dari lab. kalibrasi BMKG, bayar langsung/tunai di PTSP, berkas lengkap sebagai dasar untuk pengambilan alat dan sertifikat di lab. kalibrasi.</li>
            </ol>',
    ],
    [
        'tanya' => 'Bagaimana cara mengajukan permohonan layanan bagi mahasiswa?',
        'jawab' => '<p>Mahasiswa diberlakukan tarif nol rupiah dengan syarat kelengkapan sebagai berikut:</p>
            <ol>
                <li>Surat pengantar (sesuai contoh A), dapat diunduh di halaman <a href="formulir-permohonan.php">Formulir Permohonan</a>.</li>
                <li>Surat pernyataan (sesuai contoh B), dapat diunduh di halaman <a href="formulir-permohonan.php">Formulir Permohonan</a>.</li>
                <li>Surat permohonan (sesuai contoh C), dapat diunduh di halaman <a href="formulir-permohonan.php">Formulir Permohonan</a>.</li>
                <li>Proposal penelitian yang sudah disetujui dosen pembimbing atau promotor terhadap satu jenis informasi yang diminta pada satu judul penelitian yang dilengkapi dengan cakupan wilayah tertentu paling banyak 3 (tiga) lokasi dan periode waktu paling lama 5 (lima) tahun.</li>
                <li>Fotokopi KTM atau KTP.</li>
            </ol>
            <p>Untuk keterangan lebih lanjut dapat melihat pada Peraturan BMKG pada <a href="docs/kebijakan-pengaksesan-data-2022.pdf" target="_blank" rel="noopener noreferrer"><strong>tautan berikut</strong></a>.</p>',
    ],
[
        'tanya' => 'Bagaimanakah jam pelayanan PTSP BMKG Kalbar?',
        'jawab' => '<ul>
                <li><strong>Senin – Kamis:</strong> 08.00 – 15.00 WIB (Istirahat: 12.00 – 13.00 WIB)</li>
                <li><strong>Jumat:</strong> 08.00 – 15.30 WIB (Istirahat: 11.30 – 13.00 WIB)</li>
            </ul>',
    ],
    [
        'tanya' => 'Melalui apa saja pelanggan dapat mengontak PTSP BMKG Kalbar?',
        'jawab' => '<p>Pelanggan dapat mengontak PTSP BMKG Kalbar melalui Online Chat di website resmi <a href="https://kalbar.bmkg.go.id/ptsp/" target="_blank" rel="noopener noreferrer">kalbar.bmkg.go.id/ptsp/</a>, WhatsApp <strong>0811-5711-567</strong>, atau email <strong>stamet.supadio@bmkg.go.id</strong>.</p>',
    ],
    [
        'tanya' => 'Apakah pemohon bisa mengajukan permohonan tanpa harus datang ke PTSP?',
        'jawab' => '<p>Bisa. Pelanggan dapat menggunakan web resmi PTSP BMKG Kalbar untuk melakukan transaksi. Pelanggan harus melampirkan berkas permohonan yang lengkap dan sudah ditandatangani dalam bentuk PDF. Apabila mengalami kesulitan dalam menggunakan aplikasi, pelanggan dapat mengirimkannya melalui email ke <strong>stamet.supadio@bmkg.go.id</strong> atau WhatsApp <strong>0811-5711-567</strong>.</p>',
    ],
    [
        'tanya' => 'Apakah data bisa diperoleh dalam bentuk softcopy?',
        'jawab' => '<p>Bisa untuk beberapa hasil tertentu.</p>',
    ],
];
?>

<style>
  .ptsp-page {
    --navy:#071d49; --blue:#1454df;
    --ink:#15233d; --muted:#64748b; --line:#e2e8f0; --surface:#fff; --bg:#f4f6f9; --radius:18px;
    background: var(--bg); color: var(--ink);
  }
  .ptsp-page *, .ptsp-page *::before, .ptsp-page *::after { box-sizing: border-box; }
  .ptsp-container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

  .ptsp-pagehead { background: var(--navy); color: #fff; padding: 2.25rem 0; }
  .ptsp-pagehead h1 { margin: 0 0 .5rem; font-size: clamp(1.7rem, 3.5vw, 2.4rem); }
  .ptsp-pagehead p { margin: 0; max-width: 680px; color: rgba(255,255,255,.85); line-height: 1.6; text-align: justify; }

  .ptsp-block { padding: 2.5rem 0 3.5rem; }

  .ptsp-faq-card {
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: var(--radius);
    border-top: 4px solid var(--blue);
    padding: 1.25rem 1.5rem;
  }

  .ptsp-faq-item {
    border-top: 1px dashed var(--line);
    padding: 1rem 0;
  }
  .ptsp-faq-item:first-of-type { border-top: none; }

  .ptsp-faq-item summary {
    cursor: pointer;
    list-style: none;
    font-weight: 600;
    font-size: .98rem;
    color: var(--ink);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    user-select: none;
  }
  .ptsp-faq-item summary::-webkit-details-marker { display: none; }
  .ptsp-faq-item summary::after {
    content: '+';
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--blue);
    line-height: 1;
    flex-shrink: 0;
  }
  .ptsp-faq-item[open] summary::after { content: '−'; }
  .ptsp-faq-item[open] summary { color: var(--blue); }

  .ptsp-faq-answer {
    margin: .75rem 0 0;
    color: var(--muted);
    font-size: .94rem;
    line-height: 1.65;
    padding-right: 1rem;
  }
  .ptsp-faq-answer p { margin: 0 0 .65rem; }
  .ptsp-faq-answer p:last-child { margin-bottom: 0; }
  .ptsp-faq-answer ol { margin: .4rem 0 .65rem 1.25rem; padding: 0; } 
  .ptsp-faq-answer ul { margin: .4rem 0 .65rem 1.25rem; padding: 0; }
  .ptsp-faq-answer li { margin-bottom: .45rem; }
  .ptsp-faq-answer a { color: var(--blue); font-weight: 600; }

  .ptsp-note {
    margin-top: 1.5rem;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: var(--radius);
    padding: 1.15rem 1.4rem;
    font-size: .92rem;
    line-height: 1.6;
    color: var(--ink);
  }
  .ptsp-note a { color: var(--blue); font-weight: 600; }
</style>

<div class="ptsp-page">
  <header class="ptsp-pagehead">
    <div class="ptsp-container">
      <h1>Pertanyaan yang Sering Diajukan (FAQ)</h1>
      <p>Temukan jawaban seputar prosedur permohonan data, layanan mahasiswa tarif Rp 0, jam pelayanan, serta kontak resmi PTSP BMKG Stasiun Meteorologi Supadio.</p>
    </div>
  </header>

  <section class="ptsp-block">
    <div class="ptsp-container">
      <article class="ptsp-faq-card">
        <?php foreach ($daftarFaq as $idx => $faq): ?>
          <details class="ptsp-faq-item" name="faq-ptsp" <?= $idx === 0 ? 'open' : '' ?>>
            <summary><?= e($faq['tanya']) ?></summary>
            <div class="ptsp-faq-answer"><?= $faq['jawab'] ?></div>
          </details>
        <?php endforeach; ?>
      </article>

      <div class="ptsp-note">
        Masih memiliki pertanyaan lain? Silakan kunjungi halaman
        <a href="profil-kontak.php">Kontak Kami</a> atau sampaikan melalui halaman
        <a href="saran.php">Saran / Kritik</a>.
      </div>
    </div>
  </section>
</div>

<?php
if (file_exists(__DIR__ . '/includes/footer.php')) {
    include __DIR__ . '/includes/footer.php';
}
?>