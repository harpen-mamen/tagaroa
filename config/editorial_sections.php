<?php

return [
    'kampus' => [
        ['slug' => 'berita', 'name' => 'Berita', 'description' => 'Kabar kegiatan, kebijakan, layanan, dan prestasi di lingkungan kampus.', 'format' => 'berita'],
        ['slug' => 'liputan-mendalam', 'name' => 'Liputan Mendalam', 'description' => 'Laporan yang mengurai isu kampus dengan konteks, data, dan suara yang berimbang.', 'format' => 'liputan-mendalam'],
    ],
    'nusa-utara' => [
        ['slug' => 'wisata', 'name' => 'Wisata', 'description' => 'Cerita tempat, pengalaman perjalanan, dan potensi wisata di Sangihe, Talaud, dan Sitaro.', 'format' => 'berita', 'tag' => 'wisata'],
        ['slug' => 'seni-budaya', 'name' => 'Seni Budaya', 'description' => 'Tradisi, karya seni, bahasa, dan praktik budaya masyarakat Nusa Utara.', 'format' => 'berita', 'tag' => 'seni-budaya'],
        ['slug' => 'liputan-mendalam', 'name' => 'Liputan Mendalam', 'description' => 'Kisah dan isu Nusa Utara yang membutuhkan peliputan lebih panjang.', 'format' => 'liputan-mendalam'],
    ],
    'suara' => [
        ['slug' => 'opini', 'name' => 'Opini', 'description' => 'Pendapat dan sudut pandang mahasiswa tentang persoalan yang dekat dengan kehidupan mereka.', 'format' => 'opini'],
        ['slug' => 'artikel-ilmiah', 'name' => 'Artikel Ilmiah', 'description' => 'Tulisan berbasis kajian, data, dan rujukan yang disampaikan dengan bahasa yang mudah dipahami.', 'format' => 'artikel-ilmiah'],
        ['slug' => 'esai', 'name' => 'Esai', 'description' => 'Gagasan personal yang reflektif, argumentatif, dan dekat dengan pengalaman pembaca.', 'format' => 'esai'],
        ['slug' => 'surat-pembaca', 'name' => 'Surat Pembaca', 'description' => 'Suara, tanggapan, dan masukan pembaca untuk ruang publik kampus.', 'format' => 'surat-pembaca'],
    ],
    'sosok' => [
        ['slug' => 'profil-mahasiswa', 'name' => 'Profil Mahasiswa', 'description' => 'Cerita mahasiswa, karya, proses belajar, dan kontribusinya.', 'tag' => 'profil-mahasiswa'],
        ['slug' => 'profil-dosen', 'name' => 'Profil Dosen', 'description' => 'Kisah pengajaran, riset, dan pengabdian para dosen.', 'tag' => 'profil-dosen'],
        ['slug' => 'profil-alumni', 'name' => 'Profil Alumni', 'description' => 'Perjalanan alumni setelah kuliah dan pengalaman yang bisa dibagikan.', 'tag' => 'profil-alumni'],
        ['slug' => 'profil-tokoh-inspiratif', 'name' => 'Profil Tokoh Inspiratif', 'description' => 'Cerita tokoh yang memberi dampak dan inspirasi bagi masyarakat.', 'tag' => 'profil-tokoh-inspiratif'],
    ],
    'lensa' => [
        ['slug' => 'foto-cerita', 'name' => 'Foto Cerita', 'description' => 'Rangkaian foto dengan konteks, caption, dan kredit yang jelas.', 'format' => 'foto-cerita'],
        ['slug' => 'video-pendek', 'name' => 'Video Pendek', 'description' => 'Cerita audiovisual ringkas dari lapangan dengan konteks dan sumber yang jelas.', 'format' => 'video-pendek'],
        ['slug' => 'infografis', 'name' => 'Infografis', 'description' => 'Informasi visual dengan ringkasan yang terbaca dan sumber data.', 'format' => 'infografis'],
    ],
];
