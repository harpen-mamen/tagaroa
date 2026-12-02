# Sistem Informasi Pers Mahasiswa Tagaroa

Fondasi portal redaksi Tagaroa berbasis Laravel 11 (PHP 8.2+). Aplikasi memisahkan rubrik, format, topik, wilayah, revisi kerja, dan revisi terbit sehingga draf tidak bocor ke situs publik.

## Menjalankan di XAMPP

```powershell
Copy-Item .env.example .env
C:\xampp62\php\php.exe -c C:\xampp62\php\php.ini C:\ProgramData\ComposerSetup\bin\composer.phar install
C:\xampp62\php\php.exe -c C:\xampp62\php\php.ini artisan key:generate
```

Atur koneksi MySQL pada `.env`, buat databasenya melalui phpMyAdmin, lalu jalankan:

```powershell
C:\xampp62\php\php.exe -c C:\xampp62\php\php.ini artisan migrate --seed
C:\xampp62\php\php.exe -c C:\xampp62\php\php.ini artisan storage:link
.\serve-tagaroa.ps1
```

Jangan gunakan `migrate:fresh` pada database produksi. Seeder taksonomi aman dijalankan ulang dan tidak menduplikasi lima rubrik resmi.

Untuk database pengembangan, isi seluruh subbagian dengan artikel dan data contoh melalui seeder terpisah:

```powershell
C:\xampp62\php\php.exe -c C:\xampp62\php\php.ini artisan db:seed --class=Database\Seeders\DemoContentSeeder
```

Seeder ini tidak dipanggil otomatis oleh `migrate --seed`. Data contoh memakai awalan `[Contoh]` dan slug `contoh-`, sehingga dapat dibedakan dari konten redaksi asli.

Jika PowerShell melarang skrip, jalankan server secara langsung:

```powershell
Set-Location public
C:\xampp62\php\php.exe -c C:\xampp62\php\php.ini -S 127.0.0.1:8000 ..\vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php
```

Hentikan dahulu server `artisan serve` lama sebelum memakai port 8000. Perintah `artisan serve` membuat proses PHP baru yang dapat memakai konfigurasi PHP Windows tanpa ekstensi `mbstring`.

## Yang sudah tersedia

- Lima rubrik resmi, sembilan format konten, tiga wilayah, tanggung jawab jabatan, serta target editorial.
- Artikel berversi dengan revisi kerja terpisah dari revisi terbit.
- Snapshot caption, kredit, dan alt text pada media per revisi.
- Struktur kalender, penugasan rubrik, semester akademik, dan edisi khusus.
- Portal responsif: beranda, rubrik, artikel, edisi khusus, dan kondisi kosong.
- Formulir kirim tulisan Suara dengan consent, validasi, rate limit, dan kontak privat.
- Konversi kiriman diterima ke draf secara transaksional dan satu kali.
- Validator format Lensa dan allowlist URL video YouTube/Vimeo.
- Zona aplikasi `Asia/Makassar`; waktu publik ditandai WITA.

## Subbagian rubrik publik

| Rubrik | Subbagian |
| --- | --- |
| Kampus | Berita |
| Nusa Utara | Wisata, Seni Budaya |
| Suara | Opini, Artikel Ilmiah |
| Sosok | Profil Mahasiswa, Profil Dosen, Profil Alumni, Profil Tokoh Inspiratif |
| Lensa | Foto Cerita, Infografis |

Setiap subbagian tersedia di `/rubrik/{rubrik}/{subbagian}`. Format seperti Opini dan Infografis diambil dari format **revisi yang diterbitkan**. Wisata, Seni Budaya, dan jenis profil menggunakan tag artikel. Subbagian tidak membuat rubrik utama tambahan. Jalankan `artisan db:seed --class=EditorialTaxonomySeeder` pada instalasi yang sudah ada untuk menambahkan format Artikel Ilmiah dan tag baru. Halaman kosong berisi pengantar redaksi; sistem tidak membuat berita atau profil fiktif.

## Panel admin Filament

Panel tersedia di `http://127.0.0.1:8000/admin`. Setelah `migrate --seed`, buat akun admin pertama melalui terminal interaktif:

```powershell
C:\xampp62\php\php.exe -c C:\xampp62\php\php.ini artisan tagaroa:make-admin
```

Masukkan nama, email, dan kata sandi minimal 12 karakter. Akun biasa tidak dapat membuka panel. Jangan menaruh kata sandi di kode atau `.env`. Jalankan `artisan storage:link` agar gambar yang diunggah ke pustaka media terlihat di situs publik.

Panel menyediakan dashboard statistik redaksi, pengelolaan artikel dan revisi, kiriman mahasiswa, rencana editorial, edisi khusus, media, lima rubrik, format, tag, wilayah, jabatan, penugasan editor, semester, target, dan akun. Di halaman edit artikel, simpan draf dahulu, kemudian gunakan aksi **Kirim untuk review**, **Setujui revisi**, dan **Terbitkan**. Untuk artikel yang sudah terbit, revisi baru tetap tersembunyi sampai disetujui dan diterbitkan. Alamat URL artikel terbit dipertahankan saat membuat revisi.

Peran `super_admin` mengelola seluruh rubrik, akun, jabatan, penugasan, dan pengaturan. Peran `rubric_admin` hanya melihat serta mengelola artikel, rencana editorial, dan kiriman pada rubrik yang ditugaskan melalui **Penugasan Editor Rubrik**. Admin rubrik tidak dapat membuka menu pengaturan tersebut.

Lima akun admin rubrik dapat dibuat atau dilengkapi dengan:

```powershell
C:\xampp62\php\php.exe -c C:\xampp62\php\php.ini artisan db:seed --class=Database\Seeders\RubricAdminSeeder
```

Perubahan peran dan penugasan dilakukan oleh super admin di menu **Users**, **Appointments**, dan **Category Editor Assignments**. Kalender visual, upload privat, dan notifikasi otomatis masih dapat dikembangkan bila dibutuhkan.

## Pengujian

Instalasi `php` global pada mesin pengembangan ini rusak. Gunakan executable XAMPP:

```powershell
C:\xampp62\php\php.exe -c C:\xampp62\php\php.ini vendor\bin\phpunit
C:\xampp62\php\php.exe -c C:\xampp62\php\php.ini vendor\bin\pint --test
```
