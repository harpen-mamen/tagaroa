# ARSITEKTUR DAN RANCANGAN SISTEM
# PERS MAHASISWA TAGAROA
## Politeknik Negeri Nusa Utara

**Dokumen:** Arsitektur dan Rancangan Sistem (System Architecture & System Design)  
**Nama sistem:** TAGAROA – Student Press Management System  
**Versi:** 1.0 – Rancangan awal  
**Tanggal:** 12 November 2026  
**Status:** Draft rancangan untuk validasi organisasi dan dasar implementasi

---

## 1. Ringkasan Eksekutif

TAGAROA – Student Press Management System dirancang sebagai sistem informasi terintegrasi untuk mendukung kegiatan jurnalistik dan pengelolaan organisasi Pers Mahasiswa Tagaroa Politeknik Negeri Nusa Utara.

Sistem memiliki dua lingkungan utama yang terhubung melalui satu backend dan basis data:

1. **Portal publik**, yaitu website yang digunakan pembaca untuk mengakses berita, opini, foto, video, podcast, profil penulis, dan informasi Tagaroa.
2. **Panel internal**, yaitu aplikasi yang digunakan pengurus dan anggota untuk mengelola produksi berita, penugasan liputan, multimedia, keanggotaan, kaderisasi, administrasi, keuangan, inventaris, dan pelaporan.

Sistem tidak hanya berfungsi sebagai tempat menerbitkan berita. Sistem juga menjadi sarana kerja redaksi, pengelolaan pengetahuan organisasi, dokumentasi kegiatan, serta kesinambungan data antarperiode kepengurusan.

### 1.1 Tujuan

- Menyediakan portal publikasi digital dengan identitas Tagaroa.
- Membakukan alur kerja jurnalistik dari perencanaan liputan sampai publikasi.
- Memudahkan koordinasi wartawan, editor, dan Pemimpin Redaksi.
- Menyimpan riwayat artikel, revisi, foto, video, dan hasil liputan.
- Mengelola anggota, struktur kepengurusan, kaderisasi, dan alumni.
- Mendukung administrasi, program kerja, keuangan, dan inventaris organisasi.
- Menyediakan informasi statistik untuk evaluasi redaksi dan organisasi.
- Menjaga keamanan, keterlacakan aktivitas, dan keberlanjutan data ketika terjadi pergantian pengurus.

### 1.2 Prinsip desain

1. **Editorial independence:** keputusan editorial mengikuti kewenangan redaksi dan tidak otomatis tunduk pada kepentingan bisnis atau administrasi organisasi.
2. **Role-based access:** setiap pengguna hanya memperoleh akses sesuai tugas dan kewenangannya.
3. **Auditability:** perubahan penting tercatat dan dapat ditelusuri.
4. **Data continuity:** data historis tetap tersedia lintas periode kepengurusan.
5. **Privacy by design:** data internal tidak otomatis menjadi data publik.
6. **Modular architecture:** modul dapat dikembangkan bertahap tanpa membangun ulang keseluruhan sistem.
7. **Responsive design:** portal dan panel dapat digunakan pada komputer maupun perangkat seluler.
8. **Maintainability:** kode, database, dan konfigurasi disusun agar mudah dipelihara dan diuji.

---

## 2. Ruang Lingkup Sistem

### 2.1 Modul utama

| No. | Modul | Cakupan |
|---:|---|---|
| 1 | Portal publik | Beranda, rubrik, artikel, pencarian, penulis, galeri, halaman profil, kontak |
| 2 | Manajemen redaksi | Naskah, draft, penyuntingan, revisi, persetujuan, penjadwalan, publikasi, koreksi |
| 3 | Penugasan liputan | Proyeksi berita, penugasan, tim liputan, tenggat, progres, laporan liputan |
| 4 | Multimedia | Foto, video, podcast, desain grafis, koleksi media, metadata dan hak penggunaan |
| 5 | Keanggotaan | Profil anggota, status, jabatan, divisi, periode, riwayat keanggotaan, alumni |
| 6 | Kaderisasi | Rekrutmen, pendaftaran, seleksi, pelatihan, peserta, evaluasi, sertifikat |
| 7 | Organisasi | Periode kepengurusan, program kerja, agenda, rapat, notulen, evaluasi |
| 8 | Administrasi | Dokumen internal, surat masuk/keluar, keputusan, laporan, dokumen organisasi |
| 9 | Keuangan | Anggaran, pemasukan, pengeluaran, transaksi, bukti, laporan dan mitra |
| 10 | Inventaris | Barang, kondisi, lokasi, peminjaman, pengembalian, pemeliharaan |
| 11 | Analitik dan laporan | Kinerja publikasi, produktivitas, pembaca, kegiatan, keuangan, inventaris |
| 12 | Pengaturan dan keamanan | Pengguna, role, permission, konfigurasi, notifikasi, audit log, backup |

### 2.2 Di luar ruang lingkup versi awal

Hal berikut tidak menjadi kewajiban pada tahap pertama, tetapi dapat dipertimbangkan setelah kebutuhan dan sumber daya tersedia:

- Aplikasi Android/iOS native.
- Integrasi otomatis dengan seluruh platform media sosial.
- Sistem iklan programatik dan pembayaran iklan otomatis.
- Sistem keuangan berbasis perbankan.
- Integrasi dengan sistem akademik kampus.
- Pengiriman newsletter massal melalui layanan eksternal.
- Analitik pembaca tingkat lanjut yang memerlukan layanan pihak ketiga.

### 2.3 Pengguna sistem

- Pengunjung umum.
- Kontributor eksternal.
- Reporter/wartawan.
- Editor/redaktur.
- Pemimpin Redaksi.
- Tim multimedia.
- Ketua Umum.
- Sekretaris.
- Bendahara.
- Pengurus divisi, termasuk PSDM dan perusahaan bila terdapat dalam struktur resmi.
- Administrator sistem.

Daftar jabatan dan divisi final wajib disesuaikan dengan AD/ART dan keputusan organisasi Tagaroa. Rancangan ini tidak menetapkan struktur kepengurusan baru secara sepihak.

---

## 3. Arsitektur Sistem

### 3.1 Arsitektur tingkat tinggi

```mermaid
flowchart TB
    U1[Pengunjung / Pembaca]
    U2[Anggota / Reporter / Editor]
    U3[Pengurus Organisasi]
    U4[Administrator Sistem]

    subgraph CLIENT["Lapisan Antarmuka"]
      PUB[Portal Publik<br/>Laravel Blade + Tailwind]
      ADM[Panel Internal<br/>Filament]
    end

    subgraph APP["Lapisan Aplikasi Laravel"]
      AUTH[Authentication & Authorization]
      CMS[Content & Editorial Management]
      NEWS[Assignment & Newsroom]
      ORG[Organization & Membership]
      OPS[Administration, Finance & Inventory]
      MEDIA[Media Management]
      REPORT[Analytics & Reporting]
      NOTIF[Notification Service]
      AUDIT[Audit & Activity Logging]
    end

    subgraph DATA["Lapisan Data"]
      DB[(MySQL)]
      FILES[(Private & Public File Storage)]
      BACKUP[(Backup Storage)]
    end

    U1 --> PUB
    U2 --> ADM
    U3 --> ADM
    U4 --> ADM
    PUB --> CMS
    ADM --> AUTH
    ADM --> CMS
    ADM --> NEWS
    ADM --> ORG
    ADM --> OPS
    ADM --> MEDIA
    ADM --> REPORT
    CMS --> DB
    NEWS --> DB
    ORG --> DB
    OPS --> DB
    MEDIA --> DB
    REPORT --> DB
    AUTH --> DB
    AUDIT --> DB
    NOTIF --> DB
    MEDIA --> FILES
    DB --> BACKUP
    FILES --> BACKUP
```

### 3.2 Pola arsitektur

Gunakan **modular monolith** berbasis Laravel untuk tahap awal. Artinya, aplikasi berada dalam satu proyek dan satu deployment, tetapi kode dipisahkan berdasarkan domain/modul. Pendekatan ini lebih sederhana untuk dikelola oleh tim kecil daripada langsung menggunakan microservices.

Batas modul harus jelas agar suatu saat modul tertentu dapat dikembangkan atau dipisahkan tanpa mengubah keseluruhan aplikasi.

### 3.3 Lapisan aplikasi

| Lapisan | Tanggung jawab |
|---|---|
| Presentation | Halaman publik Blade, komponen Tailwind, panel Filament |
| Routing | URL publik, route internal, middleware |
| Application | Use case dan alur proses bisnis |
| Domain | Aturan redaksi, organisasi, keuangan, inventaris |
| Data access | Eloquent models, query, repository bila diperlukan |
| Infrastructure | Storage, email, queue, cache, logging, backup |

Controller dan Filament Resource tidak boleh menjadi tempat penumpukan seluruh aturan bisnis. Aturan penting sebaiknya ditempatkan dalam service/action atau kelas domain yang dapat diuji.

### 3.4 Rekomendasi struktur proyek

```text
app/
├── Actions/
│   ├── Editorial/
│   ├── Assignment/
│   ├── Membership/
│   └── Finance/
├── Enums/
├── Filament/
│   ├── Admin/
│   ├── Editorial/
│   └── Organization/
├── Http/
│   ├── Controllers/
│   │   └── Public/
│   ├── Middleware/
│   └── Requests/
├── Models/
├── Policies/
├── Services/
│   ├── Editorial/
│   ├── Media/
│   ├── Organization/
│   └── Reporting/
└── Notifications/

database/
├── migrations/
├── factories/
└── seeders/

resources/
├── views/
│   ├── layouts/
│   ├── components/
│   ├── public/
│   └── articles/
└── css/

routes/
├── web.php
└── console.php

tests/
├── Feature/
├── Unit/
└── Authorization/
```

Struktur ini adalah rekomendasi awal. Penamaan folder dapat disesuaikan dengan versi Laravel dan Filament yang dipilih.

---

## 4. Rancangan Portal Publik

### 4.1 Struktur navigasi

```text
Beranda
├── Kampus
├── Nusa Utara
├── Suara
├── Sosok
├── Lensa
├── Multimedia
│   ├── Foto
│   ├── Video
│   └── Podcast
├── Tentang Tagaroa
├── Tim Redaksi
├── Pedoman Media Siber
├── Kontak
└── Pencarian
```

Rubrik Kampus, Nusa Utara, Suara, Sosok, dan Lensa merupakan rancangan identitas awal yang perlu divalidasi oleh redaksi. Administrator berwenang mengelola kategori tanpa mengubah struktur kode.

### 4.2 Halaman beranda

Komponen yang direkomendasikan:

1. Header berisi logo, navigasi, dan tombol pencarian.
2. Headline atau berita utama.
3. Berita terbaru.
4. Berita pilihan redaksi.
5. Daftar artikel berdasarkan rubrik.
6. Area opini dan tulisan kontributor.
7. Galeri foto.
8. Konten video/podcast.
9. Informasi tentang Tagaroa.
10. Footer berisi kontak, media sosial, kebijakan, dan identitas penerbit.

### 4.3 Halaman detail artikel

Informasi minimal:

- Judul.
- Subjudul/ringkasan.
- Rubrik dan tag.
- Nama penulis.
- Nama editor bila kebijakan redaksi menghendaki.
- Waktu terbit dan waktu pembaruan.
- Gambar utama dan keterangan foto.
- Isi artikel.
- Sumber atau referensi sesuai kebutuhan.
- Artikel terkait.
- Tombol berbagi.
- Catatan koreksi bila ada.

### 4.4 SEO dan aksesibilitas

- Slug artikel harus unik dan stabil.
- Sediakan meta title, meta description, canonical URL, dan Open Graph.
- Gunakan sitemap XML dan robots.txt.
- Gambar memiliki alt text.
- Kontras warna dan ukuran huruf harus mudah dibaca.
- Navigasi dapat digunakan melalui keyboard.
- Gunakan struktur heading yang konsisten.
- Terapkan data terstruktur artikel bila sesuai.

### 4.5 Status publikasi

Artikel hanya dapat tampil di portal publik jika memenuhi seluruh syarat publikasi, antara lain status telah disetujui, waktu publikasi telah tercapai, dan tidak berada dalam status ditarik atau dibatalkan.

---

## 5. Rancangan Manajemen Redaksi

### 5.1 Alur editorial

```mermaid
flowchart TD
    A[Reporter membuat draft] --> B[Reporter mengajukan naskah]
    B --> C[Editor menerima naskah]
    C --> D{Pemeriksaan editor}
    D -->|Perlu perbaikan| E[Editor memberi catatan revisi]
    E --> F[Reporter memperbaiki naskah]
    F --> B
    D -->|Lolos penyuntingan| G[Menunggu persetujuan Pemred]
    G --> H{Keputusan Pemred}
    H -->|Dikembalikan| E
    H -->|Disetujui| I[Siap terbit / dijadwalkan]
    I --> J[Artikel dipublikasikan]
    J --> K[Monitoring dan koreksi bila diperlukan]
```

Alur di atas merupakan alur default. Organisasi dapat menetapkan apakah artikel tertentu memerlukan persetujuan Pemimpin Redaksi, redaktur pelaksana, atau pejabat editorial lain berdasarkan kebijakan resmi.

### 5.2 Status artikel

| Status | Makna | Pihak yang dapat melakukan tindakan utama |
|---|---|---|
| Draft | Naskah sedang disusun | Penulis |
| Submitted | Naskah diajukan | Penulis |
| In Review | Sedang diperiksa | Editor |
| Revision Required | Perlu revisi | Editor mengembalikan; penulis memperbaiki |
| Editorial Approved | Lolos penyuntingan | Editor |
| Pending Editor-in-Chief | Menunggu keputusan Pemred | Pemimpin Redaksi |
| Scheduled | Dijadwalkan | Pengguna editorial berwenang |
| Published | Telah terbit | Sistem/pengguna berwenang |
| Rejected | Tidak diteruskan | Editor/Pemred sesuai kewenangan |
| Retracted | Ditarik dari publikasi | Pemred/pihak yang diberi wewenang |

Nama status dapat disesuaikan, tetapi perubahan status harus divalidasi di backend dan dicatat dalam riwayat.

### 5.3 Fitur editorial

- Editor naskah dan penyimpanan draft.
- Penentuan rubrik, tag, penulis, dan editor.
- Upload gambar utama dan media pendukung.
- Catatan penyuntingan.
- Pengembalian naskah untuk revisi.
- Riwayat versi naskah.
- Perbandingan versi bila memungkinkan.
- Persetujuan dan penolakan dengan alasan.
- Penjadwalan publikasi.
- Koreksi artikel yang telah terbit.
- Penarikan artikel dengan alasan dan jejak persetujuan.
- Riwayat seluruh perubahan status.

### 5.4 Aturan versi artikel

- Setiap pengajuan atau revisi penting menghasilkan versi baru.
- Versi sebelumnya tidak ditimpa secara permanen.
- Sistem menyimpan pengguna, waktu, dan ringkasan perubahan.
- Versi yang telah disetujui dapat ditandai sebagai versi yang menjadi dasar publikasi.
- Koreksi setelah publikasi harus tercatat dan dapat ditampilkan sesuai kebijakan koreksi redaksi.

---

## 6. Rancangan Penugasan Liputan

### 6.1 Data penugasan

Setiap penugasan minimal mempunyai:

- Nomor/kode penugasan.
- Judul atau topik.
- Latar belakang dan tujuan liputan.
- Rubrik.
- Lokasi.
- Narasumber atau pihak terkait.
- Reporter dan anggota tim.
- Editor penanggung jawab.
- Tanggal penugasan.
- Tenggat waktu.
- Prioritas.
- Status.
- Catatan dan lampiran.
- Hasil atau tautan artikel terkait.

### 6.2 Status penugasan

`Planned → Assigned → In Progress → Submitted → Completed`

Status tambahan dapat berupa `On Hold` atau `Cancelled`. Penugasan yang dibatalkan harus menyimpan alasan.

### 6.3 Kalender editorial

Sediakan tampilan kalender dan daftar yang menampilkan:

- Jadwal rapat redaksi.
- Proyeksi berita.
- Deadline liputan.
- Deadline pengumpulan naskah.
- Target editing.
- Jadwal publikasi.

---

## 7. Rancangan Multimedia

### 7.1 Jenis media

- Foto jurnalistik.
- Video liputan.
- Audio dan podcast.
- Desain grafis.
- Ilustrasi.
- Dokumen pendukung.

### 7.2 Metadata media

- Nama file asli.
- Nama file penyimpanan.
- MIME type.
- Ukuran file.
- Dimensi gambar/video bila tersedia.
- Keterangan/caption.
- Alt text.
- Pembuat atau fotografer.
- Tanggal pembuatan.
- Lokasi umum bila relevan dan aman untuk dipublikasikan.
- Sumber atau pemilik hak.
- Lisensi/izin penggunaan.
- Status publik atau privat.
- Relasi dengan artikel, penugasan, atau koleksi.

### 7.3 Pengamanan file

File internal harus disimpan pada private storage dan diakses melalui pemeriksaan otorisasi. Jangan menyimpan dokumen sensitif di folder publik atau hanya mengandalkan URL yang sulit ditebak.

---

## 8. Rancangan Manajemen Organisasi

### 8.1 Periode kepengurusan

Sistem perlu mendukung lebih dari satu periode kepengurusan. Data periode lama tetap disimpan sebagai riwayat.

Informasi periode:

- Nama/nomor periode.
- Tanggal mulai dan selesai.
- Status aktif atau selesai.
- Dokumen keputusan kepengurusan.
- Daftar pengurus.
- Riwayat pergantian jabatan.

### 8.2 Keanggotaan

Data anggota minimal:

- Nomor anggota internal.
- Nama.
- Identitas akun yang terhubung.
- Kontak organisasi.
- Divisi.
- Jabatan.
- Angkatan atau tahun bergabung jika diperlukan.
- Tanggal bergabung.
- Status keanggotaan.
- Riwayat jabatan dan periode.
- Kompetensi atau pelatihan yang telah diikuti.

Hindari mengumpulkan data pribadi yang tidak diperlukan. Akses terhadap alamat, nomor pribadi, dan informasi sensitif dibatasi.

### 8.3 Status anggota

Contoh status yang dapat dikonfigurasi:

- Calon anggota.
- Peserta pendidikan/magang.
- Anggota aktif.
- Cuti/nonaktif.
- Demisioner.
- Alumni.

Status final mengikuti AD/ART dan kebijakan organisasi.

### 8.4 Kaderisasi dan rekrutmen

- Periode open recruitment.
- Formulir pendaftaran.
- Dokumen persyaratan.
- Tahap seleksi.
- Jadwal wawancara.
- Hasil seleksi.
- Program pendidikan dasar.
- Pelatihan spesialisasi.
- Kehadiran peserta.
- Evaluasi dan sertifikat.

Data pendaftar harus diperlakukan sebagai data terbatas dan memiliki masa retensi yang ditentukan organisasi.

### 8.5 Program kerja dan kegiatan

- Periode program kerja.
- Divisi penanggung jawab.
- Nama kegiatan.
- Tujuan dan indikator keberhasilan.
- Jadwal.
- Anggaran rencana.
- Status pelaksanaan.
- Dokumentasi.
- Laporan pertanggungjawaban.

### 8.6 Rapat dan notulen

- Agenda rapat.
- Waktu dan lokasi.
- Peserta.
- Pokok pembahasan.
- Keputusan.
- Penanggung jawab tindak lanjut.
- Tenggat tindak lanjut.
- Lampiran notulen.

---

## 9. Rancangan Administrasi, Keuangan, dan Inventaris

### 9.1 Administrasi

Fitur:

- Dokumen organisasi.
- Surat masuk dan surat keluar.
- Nomor surat.
- Tanggal surat.
- Pengirim/penerima.
- Perihal.
- Penanggung jawab.
- File dokumen.
- Status tindak lanjut.
- Klasifikasi akses.

Dokumen AD/ART, keputusan organisasi, laporan, dan dokumen internal harus dapat dibatasi berdasarkan peran.

### 9.2 Keuangan

Fitur:

- Periode pembukuan.
- Kategori transaksi.
- Anggaran program kerja.
- Pemasukan.
- Pengeluaran.
- Tanggal transaksi.
- Nominal.
- Uraian.
- Sumber dana atau penerima.
- Bukti transaksi.
- Pencatat dan pemeriksa.
- Laporan per periode dan kategori.

Rekomendasi kontrol:

- Pencatat transaksi tidak otomatis menjadi satu-satunya pihak yang menyetujui transaksi.
- Perubahan transaksi yang sudah diverifikasi harus melalui mekanisme koreksi.
- Bukti transaksi disimpan dengan akses terbatas.
- Laporan dapat diekspor oleh pengguna berwenang.
- Saldo dihitung dari transaksi tervalidasi, bukan diubah manual tanpa jejak.

### 9.3 Inventaris

Data barang:

- Kode inventaris.
- Nama barang.
- Kategori.
- Merek/tipe.
- Tanggal perolehan.
- Sumber perolehan.
- Nilai perolehan bila diperlukan.
- Kondisi.
- Lokasi penyimpanan.
- Penanggung jawab.
- Status ketersediaan.

Peminjaman mencatat peminjam, barang, waktu pinjam, rencana kembali, kondisi saat keluar, kondisi saat kembali, dan petugas pemeriksa.

---

## 10. Analitik dan Pelaporan

### 10.1 Dashboard redaksi

- Jumlah artikel berdasarkan status.
- Artikel terbit per periode.
- Artikel per rubrik.
- Penugasan berjalan dan selesai.
- Rata-rata waktu proses editorial.
- Jumlah revisi.
- Produktivitas tim berdasarkan data yang relevan.

### 10.2 Dashboard organisasi

- Jumlah anggota berdasarkan status.
- Anggota per divisi/periode.
- Program kerja berdasarkan status.
- Kegiatan yang akan datang.
- Rekap pelatihan dan kaderisasi.
- Ringkasan administrasi.
- Ringkasan keuangan.
- Kondisi inventaris.

### 10.3 Analitik pembaca

Jika pengukuran kunjungan diaktifkan:

- Jumlah tampilan artikel.
- Artikel populer.
- Performa rubrik.
- Tren kunjungan berdasarkan waktu.
- Sumber kunjungan jika tersedia secara sah.

Analitik harus memperhatikan privasi. Jangan menyimpan identitas pembaca yang tidak diperlukan. Tentukan kebijakan cookie, retensi, dan pemberitahuan privasi sesuai metode pengukuran yang dipilih.

### 10.4 Laporan

Sediakan ekspor PDF/Excel/CSV untuk laporan yang diizinkan, misalnya:

- Rekap publikasi.
- Rekap penugasan.
- Data anggota.
- Rekap pelatihan.
- Program kerja.
- Laporan keuangan.
- Inventaris.
- Riwayat kegiatan.

---

## 11. Role dan Permission

### 11.1 Prinsip

Gunakan Role-Based Access Control (RBAC) dengan permission yang spesifik. Role adalah kumpulan izin, bukan sekadar label tampilan.

Contoh role awal:

| Role | Ruang kewenangan utama |
|---|---|
| Super Admin | Konfigurasi teknis dan pengelolaan akses sistem |
| Ketua Umum | Pengelolaan organisasi sesuai kewenangan |
| Pemimpin Redaksi | Kebijakan dan persetujuan editorial |
| Editor/Redaktur | Pemeriksaan dan penyuntingan artikel |
| Reporter | Draft, revisi, dan penugasan miliknya |
| Multimedia | Media dan aset visual |
| Sekretaris | Administrasi dan dokumen |
| Bendahara | Keuangan |
| Pengurus Divisi | Modul divisi yang menjadi tanggung jawabnya |
| Kontributor | Mengirim tulisan sesuai kebijakan |
| Pembaca | Akses portal publik |

Role final harus diselaraskan dengan struktur AD/ART. Satu orang dapat memiliki lebih dari satu role bila disetujui organisasi, tetapi aktivitas harus tetap tercatat berdasarkan akun pengguna.

### 11.2 Contoh matriks kewenangan

Keterangan: **Kelola** = membuat/mengubah; **Review** = memeriksa; **Approve** = menyetujui; **Baca** = melihat sesuai cakupan; **—** = tidak diberikan secara default.

| Fitur | Reporter | Editor | Pemred | Ketua Umum | Sekretaris | Bendahara |
|---|---|---|---|---|---|---|
| Draft artikel sendiri | Kelola | Baca | Baca | — | — | — |
| Review artikel | — | Review | Review | — | — | — |
| Persetujuan terbit | — | Sesuai delegasi | Approve | — | — | — |
| Penugasan liputan | Baca | Kelola | Kelola | — | — | — |
| Data anggota | Terbatas | Terbatas | Terbatas | Baca/Kelola sesuai aturan | Kelola sesuai aturan | — |
| Dokumen organisasi | — | — | Terbatas | Baca/Kelola | Kelola | Terbatas |
| Keuangan | — | — | — | Baca sesuai aturan | Terbatas | Kelola |
| Inventaris | Baca bila terkait | Baca bila terkait | Baca bila terkait | Baca/Kelola sesuai aturan | Kelola bila ditugaskan | — |
| Pengaturan sistem | — | — | — | — | — | — |

Matriks ini contoh awal. Permission harus dirinci hingga tindakan `view`, `create`, `update`, `delete`, `submit`, `review`, `approve`, `publish`, `export`, dan `manage`.

### 11.3 Pemisahan kewenangan

- Hak mengelola akun teknis tidak otomatis memberi hak menyetujui berita.
- Ketua Umum tidak otomatis dapat mengubah naskah atau membatalkan keputusan editorial.
- Pemimpin Redaksi tidak otomatis dapat mengubah transaksi keuangan.
- Bendahara tidak otomatis dapat melihat dokumen keanggotaan yang bersifat rahasia.
- Akses darurat administrator harus dibatasi dan dicatat.

---

## 12. Rancangan Database

### 12.1 Prinsip database

- Gunakan MySQL dengan InnoDB dan foreign key.
- Gunakan primary key yang konsisten.
- Gunakan indeks untuk kolom pencarian dan foreign key.
- Gunakan `created_at` dan `updated_at` pada tabel yang relevan.
- Gunakan transaksi database untuk proses yang mengubah beberapa tabel sekaligus.
- Gunakan soft delete secara selektif; jangan menggunakannya untuk menyembunyikan kebutuhan audit.
- Data historis yang penting tidak boleh dihapus secara sembarangan.
- Gunakan enum aplikasi atau tabel referensi yang dapat dikonfigurasi sesuai kebutuhan.
- Tetapkan aturan retensi data dan backup.

### 12.2 Kelompok tabel

#### A. Pengguna dan akses

| Tabel | Kegunaan |
|---|---|
| users | Akun pengguna |
| roles | Role |
| permissions | Hak akses |
| model_has_roles | Relasi role ke pengguna |
| model_has_permissions | Permission langsung jika diperlukan |
| role_has_permissions | Relasi role dan permission |
| user_sessions (opsional) | Informasi sesi sesuai kebutuhan keamanan |

#### B. Organisasi dan keanggotaan

| Tabel | Kegunaan |
|---|---|
| organization_periods | Periode kepengurusan |
| divisions | Divisi organisasi |
| positions | Jabatan |
| members | Profil anggota |
| member_period_assignments | Penempatan anggota pada periode/divisi/jabatan |
| membership_histories | Riwayat status anggota |
| alumni_profiles (opsional) | Data alumni yang disetujui untuk disimpan |

#### C. Redaksi dan publikasi

| Tabel | Kegunaan |
|---|---|
| articles | Data utama artikel |
| categories | Rubrik |
| tags | Tag artikel |
| article_tag | Relasi artikel dan tag |
| article_versions | Riwayat versi naskah |
| editorial_reviews | Catatan pemeriksaan |
| article_revisions | Permintaan revisi |
| article_status_histories | Riwayat status |
| article_corrections | Catatan koreksi setelah terbit |
| article_authors | Relasi artikel dan penulis bila multi-penulis |

#### D. Penugasan liputan

| Tabel | Kegunaan |
|---|---|
| assignments | Data penugasan |
| assignment_members | Anggota tim liputan |
| assignment_reports | Hasil laporan penugasan |
| assignment_status_histories | Riwayat status penugasan |

#### E. Multimedia

| Tabel | Kegunaan |
|---|---|
| media_files | Metadata file |
| media_collections | Koleksi media |
| media_collection_items | Relasi koleksi dan file |
| media_licenses (opsional) | Informasi izin/lisensi |

#### F. Kaderisasi

| Tabel | Kegunaan |
|---|---|
| recruitment_periods | Periode rekrutmen |
| applicants | Data pendaftar |
| applicant_documents | Dokumen pendaftar |
| selection_stages | Tahap seleksi |
| applicant_stage_results | Hasil tahap seleksi |
| trainings | Data pelatihan |
| training_participants | Peserta pelatihan |
| training_attendances | Kehadiran |
| training_assessments | Evaluasi peserta |
| certificates (opsional) | Sertifikat |

#### G. Organisasi dan administrasi

| Tabel | Kegunaan |
|---|---|
| work_programs | Program kerja |
| activities | Kegiatan |
| meetings | Rapat |
| meeting_participants | Peserta rapat |
| meeting_minutes | Notulen |
| action_items | Tindak lanjut rapat |
| organization_documents | Dokumen organisasi |
| incoming_letters | Surat masuk |
| outgoing_letters | Surat keluar |

#### H. Keuangan dan inventaris

| Tabel | Kegunaan |
|---|---|
| budget_periods | Periode anggaran |
| budget_items | Rincian anggaran |
| finance_categories | Kategori transaksi |
| financial_transactions | Transaksi |
| transaction_approvals | Persetujuan transaksi |
| transaction_attachments | Bukti transaksi |
| inventory_categories | Kategori barang |
| inventory_items | Barang |
| inventory_loans | Peminjaman |
| inventory_loan_items | Rincian barang pinjaman |
| inventory_maintenance | Pemeliharaan barang |

#### I. Sistem dan audit

| Tabel | Kegunaan |
|---|---|
| notifications | Notifikasi |
| activity_logs | Aktivitas pengguna |
| audit_logs | Perubahan data penting |
| settings | Konfigurasi aplikasi |
| article_views | Statistik kunjungan bila diaktifkan |

### 12.3 ERD konseptual inti

```mermaid
erDiagram
    USERS ||--o{ ARTICLES : authors
    ARTICLES ||--o{ ARTICLE_VERSIONS : has
    ARTICLES ||--o{ EDITORIAL_REVIEWS : reviewed_by
    ARTICLES ||--o{ ARTICLE_STATUS_HISTORIES : tracks
    ARTICLES }o--|| CATEGORIES : belongs_to
    ARTICLES ||--o{ ARTICLE_AUTHORS : has
    USERS ||--o{ ARTICLE_AUTHORS : writes

    ASSIGNMENTS ||--o{ ASSIGNMENT_MEMBERS : has
    USERS ||--o{ ASSIGNMENT_MEMBERS : joins
    ASSIGNMENTS ||--o{ ASSIGNMENT_REPORTS : produces
    ASSIGNMENTS o|--o| ARTICLES : may_result_in

    ORGANIZATION_PERIODS ||--o{ MEMBER_PERIOD_ASSIGNMENTS : contains
    MEMBERS ||--o{ MEMBER_PERIOD_ASSIGNMENTS : assigned
    DIVISIONS ||--o{ MEMBER_PERIOD_ASSIGNMENTS : groups
    POSITIONS ||--o{ MEMBER_PERIOD_ASSIGNMENTS : defines
    USERS o|--o| MEMBERS : linked_account

    TRAININGS ||--o{ TRAINING_PARTICIPANTS : includes
    MEMBERS ||--o{ TRAINING_PARTICIPANTS : attends

    WORK_PROGRAMS ||--o{ ACTIVITIES : contains
    MEETINGS ||--o{ MEETING_MINUTES : records

    FINANCIAL_TRANSACTIONS ||--o{ TRANSACTION_APPROVALS : requires
    INVENTORY_ITEMS ||--o{ INVENTORY_LOAN_ITEMS : loaned
    INVENTORY_LOANS ||--o{ INVENTORY_LOAN_ITEMS : contains

    USERS ||--o{ AUDIT_LOGS : performs
```

ERD ini bersifat konseptual, bukan migration final. Kardinalitas dan kolom harus ditinjau kembali saat spesifikasi rinci dibuat.

### 12.4 Relasi dan aturan data penting

- `users` adalah akun login; `members` adalah data keanggotaan. Tidak semua kontributor harus menjadi anggota organisasi.
- Seorang anggota dapat mempunyai beberapa penempatan jabatan pada periode yang berbeda.
- Artikel dapat memiliki lebih dari satu penulis.
- Artikel mempunyai banyak versi dan riwayat status.
- Artikel dapat berhubungan dengan satu atau lebih file media.
- Penugasan dapat melibatkan beberapa anggota dan menghasilkan satu atau lebih laporan.
- Satu program kerja dapat memiliki beberapa kegiatan.
- Transaksi keuangan dapat memiliki bukti dan catatan persetujuan.
- Satu transaksi tidak boleh dihapus diam-diam setelah diverifikasi; gunakan koreksi atau pembatalan tercatat.

---

## 13. Rancangan Antarmuka dan Identitas Visual

### 13.1 Identitas visual

Palet awal yang direkomendasikan:

| Warna | Kode | Penggunaan |
|---|---|---|
| Navy | `#102B49` | Header, sidebar, elemen utama |
| Aqua | `#36A6B8` | Aksen dan interaksi |
| Gold | `#C5A04D` | Aksen identitas |
| Cream | `#F4EEDF` | Latar alternatif |
| White | `#FFFFFF` | Permukaan konten |
| Charcoal | `#263238` | Teks utama |

Warna dan logo final harus mengikuti identitas visual resmi Tagaroa.

### 13.2 Prinsip UI

- Portal publik memakai tata letak editorial, bukan tampilan dashboard.
- Panel internal memakai sidebar, topbar, breadcrumb, tabel, filter, dan dashboard sesuai role.
- Form panjang dibagi ke beberapa bagian yang logis.
- Status menggunakan label konsisten.
- Tabel menyediakan pencarian, filter, sorting, dan pagination.
- Aksi berisiko seperti hapus, tarik artikel, dan koreksi transaksi memerlukan konfirmasi.
- Tampilan harus responsif.
- Hindari terlalu banyak grafik dekoratif yang tidak mendukung keputusan.

### 13.3 Dashboard berdasarkan role

**Pemimpin Redaksi**
- Artikel menunggu pemeriksaan.
- Artikel menunggu persetujuan.
- Artikel perlu revisi.
- Penugasan berjalan.
- Kalender publikasi.
- Statistik produksi redaksi.

**Ketua Umum**
- Jumlah anggota aktif.
- Program kerja.
- Agenda organisasi.
- Ringkasan divisi.
- Ringkasan administrasi dan keuangan sesuai kewenangan.

**Reporter**
- Penugasan saya.
- Draft saya.
- Naskah yang dikembalikan.
- Deadline.
- Riwayat publikasi saya.

**Editor**
- Antrean naskah.
- Naskah berdasarkan prioritas.
- Catatan revisi.
- Kalender publikasi.

**Sekretaris**
- Surat masuk/keluar.
- Dokumen yang perlu ditindaklanjuti.
- Agenda rapat.
- Notulen.

**Bendahara**
- Ringkasan pemasukan dan pengeluaran.
- Anggaran.
- Transaksi menunggu pemeriksaan.
- Laporan keuangan.

---

## 14. Keamanan dan Tata Kelola Data

### 14.1 Autentikasi dan otorisasi

- Gunakan autentikasi Laravel yang terpelihara.
- Terapkan RBAC dan policy/gate pada backend.
- Jangan mengandalkan penyembunyian tombol di frontend sebagai pengamanan.
- Terapkan pembatasan percobaan login.
- Gunakan verifikasi email jika diperlukan.
- Terapkan pengelolaan sesi yang aman.
- Nonaktifkan atau cabut akses akun yang tidak lagi berwenang.

### 14.2 Proteksi data

- Validasi semua input di server.
- Gunakan CSRF protection.
- Gunakan escaping output untuk mencegah XSS.
- Gunakan Eloquent/query binding untuk mengurangi risiko SQL injection.
- Validasi MIME type, ekstensi, dan ukuran upload.
- Berikan nama file acak saat penyimpanan.
- Pisahkan file publik dan privat.
- Batasi akses dokumen berdasarkan policy.
- Jangan menyimpan password dalam bentuk teks biasa.
- Jangan memasukkan secret key ke Git.

### 14.3 Audit log

Catat minimal:

- Pengguna.
- Waktu.
- Jenis tindakan.
- Jenis dan ID data.
- Nilai sebelum/sesudah untuk perubahan penting jika aman disimpan.
- Alasan perubahan untuk tindakan sensitif.
- Alamat IP dan user agent jika diperlukan dan sesuai kebijakan privasi.

Audit log harus terlindungi dari perubahan oleh pengguna biasa.

### 14.4 Backup dan pemulihan

- Backup database secara berkala.
- Backup file media dan dokumen.
- Simpan salinan backup terpisah dari komputer server utama.
- Enkripsi backup yang berisi data sensitif.
- Batasi akses backup.
- Uji proses restore secara berkala.
- Tetapkan target pemulihan (RPO/RTO) sesuai kemampuan organisasi.

### 14.5 Kebijakan data

Sebelum penggunaan resmi, organisasi perlu menetapkan:

- Klasifikasi dokumen publik, internal, terbatas, dan rahasia.
- Siapa yang boleh melihat dan mengunduh setiap kategori.
- Retensi data anggota dan pendaftar.
- Mekanisme koreksi dan penarikan berita.
- Kebijakan penggunaan foto dan karya.
- Prosedur pergantian kepengurusan.
- Prosedur penonaktifan akun.
- Penanggung jawab backup dan pemulihan.

---

## 15. Notifikasi dan Aktivitas

Notifikasi internal dapat diberikan untuk:

- Penugasan baru.
- Perubahan deadline.
- Naskah diajukan.
- Naskah dikembalikan untuk revisi.
- Naskah disetujui.
- Artikel dijadwalkan atau diterbitkan.
- Dokumen menunggu tindak lanjut.
- Agenda rapat.
- Peminjaman inventaris mendekati tanggal pengembalian.
- Transaksi menunggu pemeriksaan.

Notifikasi dapat dimulai melalui database notification dan email bila konfigurasi email tersedia. Pengiriman notifikasi tidak boleh menggantikan validasi izin pada saat pengguna membuka data.

---

## 16. Rekomendasi Teknologi dan Lingkungan

### 16.1 Stack utama

| Komponen | Rekomendasi |
|---|---|
| Backend | Laravel |
| Admin panel | Filament |
| Frontend publik | Blade + Tailwind CSS |
| Database | MySQL |
| Authorization | Spatie Laravel Permission atau mekanisme RBAC yang setara |
| File storage | Laravel Filesystem |
| Queue | Database queue untuk tahap awal |
| Cache | File/database pada lokal; Redis bila dibutuhkan di server |
| Testing | Pest atau PHPUnit |
| Version control | Git |
| Local environment | XAMPP, PHP, Composer, Node.js dan npm |

Versi Laravel, Filament, PHP, MySQL, dan paket harus dipilih sebagai kombinasi yang kompatibel pada saat instalasi. Jangan memaksakan versi paket tanpa memeriksa persyaratan resminya.

### 16.2 Lingkungan pengembangan lokal

1. Instal XAMPP dengan versi PHP yang kompatibel.
2. Pastikan ekstensi PHP yang dibutuhkan Laravel aktif.
3. Instal Composer.
4. Instal Node.js dan npm.
5. Buat database MySQL khusus Tagaroa.
6. Buat proyek Laravel.
7. Konfigurasi `.env`.
8. Instal Filament dan paket permission.
9. Jalankan migration dan seeder.
10. Jalankan pengujian sebelum digunakan.

### 16.3 Lingkungan produksi

Ketika siap dipublikasikan:

- Gunakan hosting/VPS yang memenuhi kebutuhan Laravel.
- Gunakan HTTPS.
- Arahkan document root ke folder `public`.
- Aktifkan konfigurasi produksi.
- Jalankan queue worker dan scheduler bila dibutuhkan.
- Simpan file sensitif di luar direktori publik.
- Terapkan backup otomatis.
- Gunakan deployment terkontrol dan migrasi database yang diuji.

XAMPP direkomendasikan untuk pengembangan lokal, bukan sebagai konfigurasi server produksi publik.

---

## 17. Tahapan Implementasi

### Tahap 0 – Validasi kebutuhan

- Periksa AD/ART Tagaroa.
- Validasi struktur jabatan dan divisi.
- Tetapkan proses editorial.
- Tetapkan kebijakan publikasi dan koreksi.
- Tetapkan klasifikasi data dan dokumen.
- Tetapkan kebutuhan laporan.

**Hasil:** SRS dan matriks kewenangan yang disetujui.

### Tahap 1 – Fondasi aplikasi

- Setup Laravel.
- Setup Filament.
- Setup MySQL.
- Autentikasi.
- Role dan permission.
- Pengaturan periode organisasi.
- Layout portal dan panel.
- Audit log dasar.

**Hasil:** aplikasi dasar dengan akses yang benar.

### Tahap 2 – Portal dan redaksi

- Beranda publik.
- Rubrik dan tag.
- Artikel dan penulis.
- Draft dan versi artikel.
- Review, revisi, approval.
- Penjadwalan dan publikasi.
- Media library.
- SEO dasar.

**Hasil:** Tagaroa dapat memproduksi dan menerbitkan berita melalui alur resmi.

### Tahap 3 – Operasional newsroom

- Penugasan liputan.
- Tim liputan.
- Laporan penugasan.
- Kalender editorial.
- Notifikasi.
- Dashboard redaksi.

**Hasil:** kegiatan redaksi dapat dikelola dalam satu sistem.

### Tahap 4 – Organisasi

- Anggota dan periode.
- Divisi dan jabatan.
- Kaderisasi dan rekrutmen.
- Program kerja.
- Kegiatan dan rapat.
- Administrasi dan surat.

**Hasil:** data dan kegiatan organisasi terkelola.

### Tahap 5 – Keuangan dan inventaris

- Anggaran.
- Transaksi.
- Persetujuan dan bukti.
- Laporan keuangan.
- Inventaris.
- Peminjaman dan pengembalian.

**Hasil:** pengelolaan sumber daya organisasi lebih tertib.

### Tahap 6 – Analitik, pengujian, dan rilis

- Dashboard dan laporan.
- Pengujian fungsional.
- Pengujian permission.
- Pengujian keamanan.
- Pengujian backup/restore.
- Uji penerimaan pengguna.
- Dokumentasi penggunaan.
- Deployment.

**Hasil:** sistem siap digunakan sesuai hasil uji dan persetujuan organisasi.

---

## 18. Kebutuhan Pengujian

### 18.1 Pengujian fungsional

- Pengguna dapat login dan logout.
- Pengguna hanya melihat menu sesuai hak akses.
- Reporter dapat membuat dan mengajukan draft.
- Editor dapat memberikan catatan dan meminta revisi.
- Reporter dapat memperbaiki dan mengajukan ulang.
- Pemred dapat menyetujui atau menolak sesuai kewenangan.
- Artikel yang belum disetujui tidak muncul di portal publik.
- Artikel terjadwal terbit sesuai waktu yang ditentukan.
- Versi lama tetap dapat ditelusuri.
- File privat tidak dapat diakses tanpa izin.
- Data periode lama tetap tersedia setelah periode baru dibuat.
- Transaksi dan perubahan inventaris tercatat.

### 18.2 Pengujian otorisasi

Uji setiap role terhadap tindakan:

- Melihat data.
- Membuat data.
- Mengubah data.
- Menghapus atau mengarsipkan data.
- Mengajukan.
- Memeriksa.
- Menyetujui.
- Menerbitkan.
- Mengunduh.
- Mengekspor.

Pengujian harus dilakukan pada route, policy, action, dan endpoint backend, bukan hanya tampilan antarmuka.

### 18.3 Kriteria penerimaan awal

Sistem dapat dinyatakan memenuhi tahap awal jika:

1. Portal publik dapat menampilkan artikel yang sah untuk diterbitkan.
2. Proses draft sampai publikasi berjalan sesuai alur yang disepakati.
3. Role dan permission bekerja sesuai matriks.
4. Riwayat artikel dan aktivitas penting tersimpan.
5. Data organisasi dapat dipisahkan berdasarkan periode.
6. File internal terlindungi.
7. Backup dan restore telah diuji.
8. Pengguna perwakilan redaksi dan pengurus telah melakukan uji penerimaan.

---

## 19. Risiko dan Mitigasi

| Risiko | Dampak | Mitigasi |
|---|---|---|
| Struktur role tidak sesuai AD/ART | Hak akses salah | Validasi struktur sebelum implementasi |
| Sistem terlalu besar untuk tim kecil | Proyek tertunda | Implementasi bertahap |
| Semua pengguna memiliki akses luas | Kebocoran dan perubahan data | RBAC, policy, dan uji otorisasi |
| Naskah lama tertimpa | Riwayat jurnalistik hilang | Versioning dan audit log |
| File internal dapat diakses publik | Kebocoran dokumen | Private storage dan signed/authorized access |
| Pengurus berganti | Akun dan data tidak terkelola | Periode kepengurusan dan prosedur handover |
| Backup tidak dapat dipulihkan | Kehilangan data | Uji restore berkala |
| Ketergantungan pada satu administrator | Operasional terhenti | Dokumentasi, lebih dari satu admin tepercaya, dan prosedur pemulihan |
| Sponsor memengaruhi keputusan berita | Independensi terganggu | Pemisahan permission dan proses editorial |

---

## 20. Keputusan yang Harus Divalidasi Sebelum Coding

Rancangan ini menyediakan fondasi teknis, tetapi beberapa hal harus disepakati bersama organisasi:

1. Struktur jabatan dan divisi yang benar menurut AD/ART.
2. Apakah seluruh artikel harus disetujui Pemimpin Redaksi atau ada delegasi.
3. Siapa yang dapat menerbitkan, mengoreksi, dan menarik artikel.
4. Apakah kontributor eksternal boleh mengirim tulisan tanpa menjadi anggota.
5. Status keanggotaan dan mekanisme pergantian periode.
6. Kategori dokumen yang boleh diakses setiap jabatan.
7. Mekanisme pencatatan dan persetujuan transaksi.
8. Data anggota dan pendaftar yang benar-benar diperlukan.
9. Identitas visual dan rubrik final.
10. Target penggunaan: lokal terlebih dahulu atau langsung disiapkan untuk hosting.

---

## 21. Rekomendasi Prioritas

Untuk menghindari proyek terlalu luas dan sulit diuji, urutan implementasi yang direkomendasikan adalah:

**Prioritas 1:** fondasi, autentikasi, role/permission, portal publik, artikel, kategori, media, dan alur editorial.

**Prioritas 2:** penugasan liputan, kalender redaksi, keanggotaan, periode kepengurusan, dan dashboard.

**Prioritas 3:** kaderisasi, program kerja, rapat, administrasi, dan dokumen.

**Prioritas 4:** keuangan, inventaris, analitik lanjutan, dan integrasi tambahan.

Keempat prioritas tersebut tetap berada dalam satu rancangan sistem lengkap. Pembagian ini hanya mengatur urutan pembangunan agar setiap tahap dapat diuji dan digunakan sebelum tahap berikutnya dimulai.

---

## 22. Penutup

TAGAROA – Student Press Management System dirancang sebagai infrastruktur digital jangka panjang bagi Pers Mahasiswa Tagaroa Politeknik Negeri Nusa Utara. Sistem mengintegrasikan publikasi jurnalistik, kerja redaksi, pengelolaan anggota, kaderisasi, administrasi, keuangan, inventaris, dan pelaporan dalam satu aplikasi modular.

Keberhasilan sistem tidak hanya diukur dari banyaknya fitur, tetapi dari kemampuannya mendukung kerja jurnalistik yang bertanggung jawab, menjaga independensi redaksi, melindungi data, mempermudah koordinasi, serta mempertahankan pengetahuan organisasi lintas generasi kepengurusan.

**Dokumen ini merupakan rancangan awal.** Sebelum implementasi, validasikan struktur organisasi, AD/ART, kewenangan, dan SOP Tagaroa agar sistem benar-benar mencerminkan tata kelola organisasi yang berlaku.
