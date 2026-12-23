<?php
return [

    'tarif' => [
        [
            'judul' => 'Informasi Khusus MKG',
            'warna' => 'biru',
            'item'  => [
                ['Informasi Cuaca untuk Pelayaran',                      'per route per hari',              250000],
                ['Informasi Cuaca untuk Pelabuhan',                      'per lokasi per hari',             225000],
                ['Informasi Cuaca untuk Pengeboran Lepas Pantai',        'per dokumen per lokasi per hari', 330000],
                ['Analisis dan Prakiraan Hujan Bulanan (Agro Industri)', 'per buku',                         65000],
                ['Prakiraan Musim Kemarau / Hujan',                      'per buku',                        230000],
                ['Informasi Meteorologi untuk Klaim Asuransi',           'per lokasi per hari',             175000],
                ['Informasi Geofisika untuk Klaim Asuransi',             'per lokasi per hari',             185000], // tambahan, hapus bila tidak perlu
            ],
        ],
        [
            'judul' => 'Informasi Sesuai Permintaan',
            'warna' => 'hijau',
            'item'  => [
                ['Cuaca Khusus untuk Kegiatan Olah Raga',                'per lokasi per hari',             100000],
                ['Cuaca Khusus Kegiatan Komersial Outdoor / Indoor',     'per lokasi per hari',             100000],
                ['Radar Cuaca (per 10 menit)',                           'per data per lokasi',              70000],
            ],
        ],
        [
            'judul' => 'Jasa Konsultasi MKG',
            'warna' => 'kuning',
            'item'  => [
                ['Konsultasi Meteorologi (proyek, survei, dan penelitian komersial)', 'per lokasi',           3750000],
                ['Konsultasi Klimatologi (analisis iklim)',              'per lokasi',                       9500000],
                ['Konsultasi Geofisika (informasi pendahuluan, proyek, survei, dan penelitian komersial)', 'per lokasi', 12300000], // tambahan
            ],
        ],
    ],

    // Dasar: PP 47/2018 Pasal 5 ayat (2).
    // Format: [judul kartu, keterangan lengkap, contoh (opsional), frasa ringkas untuk beranda]
    'gratis' => [
        ['Pendidikan dan penelitian nonkomersial', 'Kegiatan pendidikan dan penelitian yang tidak bersifat komersial.', '', 'pendidikan dan penelitian nonkomersial'],
        ['Penanggulangan bencana',                 'Kegiatan penanggulangan bencana.', '', 'penanggulangan bencana'],
        ['Kegiatan sosial dan keagamaan',          'Kegiatan sosial dan kegiatan keagamaan.', '', 'kegiatan sosial dan keagamaan'],
        ['Pertahanan dan keamanan',                'Kegiatan pertahanan dan keamanan.', '', 'pertahanan dan keamanan'],
        ['Pemerintah atau pemerintah daerah',      'Kegiatan Pemerintah atau pemerintah daerah atas kerja sama dengan BMKG.', '', 'kegiatan pemerintah atau pemerintah daerah atas kerja sama dengan BMKG'],
        ['Kewajiban atau komitmen internasional',  'Kegiatan untuk memenuhi kewajiban atau komitmen internasional.', 'Misalnya pertukaran data dalam kerangka World Meteorological Organization.', 'komitmen internasional'],
    ],

    // Dokumen persyaratan Rp 0. Baca isi PDF dahulu sebelum memastikan daftar ini.
    'persyaratan' => [
        ['Surat pengantar dari sekolah, kampus, atau instansi', 'docs/surat-pengantar-penelitian-perorangan.pdf'],
        ['Surat pernyataan data tidak digunakan untuk kepentingan lain dan kesediaan menyerahkan salinan hasil penelitian', 'docs/surat-pernyataan-penggunaan-data-penelitian.pdf'],
    ],
];