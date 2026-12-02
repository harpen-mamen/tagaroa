# TAGAROA — Project Audit

**Tanggal audit:** 12 November 2026  
**Acuan utama:** `docs/Arsitektur_dan_Rancangan_Sistem_Tagaroa.md`  
**Acuan tata kelola:** `docs/NEW AD_ART_UKM_Pers_Mahasiswa_Tagaroa (2).docx`  
**Status:** Fase 1 selesai; fondasi editorial, newsroom, organisasi, keuangan, dan inventaris sudah berjalan dan diuji

## 1. Kesimpulan eksekutif

Project saat ini adalah fondasi portal publik dan workflow editorial sederhana berbasis Laravel + Filament. Fondasi tersebut sudah dapat menampilkan artikel terbit, kategori, edisi khusus, halaman informasi, dan menerima kiriman tulisan. Panel internal memiliki resource untuk artikel, media, kategori, taksonomi editorial, rencana editorial, dan akun admin.

Project belum dapat dianggap sebagai implementasi TAGAROA penuh karena kaderisasi, structured data lanjutan, related content, analitik, backup/restore, dan CI masih tersisa. Namun fondasi yang sebelumnya kosong sekarang sudah ditambahkan: RBAC granular berbasis AD/ART, audit/status history, private storage, workflow approval Pemimpin Redaksi, koreksi publik, penugasan newsroom, keanggotaan lintas periode, program kerja, rapat/notulen, dokumen organisasi privat, keuangan, inventaris, attachment privat, publikasi terjadwal, pencarian publik, dan SEO dasar.

**Keputusan audit:** jangan membangun modul baru sebelum fondasi akses, data, storage, editorial workflow, dan testing distabilkan.

## 2. Stack dan environment

| Komponen | Kondisi terdeteksi | Status |
|---|---|---|
| PHP CLI | 8.3.33 (WinGet) | Kompatibel dengan `^8.2` |
| PHP XAMPP | 8.2.12, tetapi extension mengarah ke PHP 8.3 dan menghasilkan ABI mismatch | Perlu diperbaiki |
| Laravel | 11.57.0 terpasang; requirement `^11.31` | Kompatibel |
| Filament | 5.11.0 terpasang; requirement `^5.0` | Kompatibel |
| Tailwind | `^3.4.13` dideklarasikan | Belum terpasang di workspace |
| Database aktif | MySQL/MariaDB XAMPP pada `127.0.0.1:3306`, database `tagaroa` | Sesuai target lokal |
| Queue/cache/session | Database driver | Layak untuk lokal |
| Frontend publik | Blade + CSS/Tailwind asset | Parsial |
| Admin panel | Filament di `/admin` | Tersedia |
| Version control | `.git` tidak ditemukan di `C:\pers` | Belum memenuhi standar Git |
| Frontend lockfile | `package-lock.json` tidak ditemukan | Tidak reproducible |

`composer validate` berhasil. Pemeriksaan outdated/security Composer gagal menghubungi Packagist, sehingga status CVE dependency belum dapat disimpulkan dari audit online.

## 3. Hasil verifikasi

### 3.1 Automated tests

Perintah `php artisan test --without-tty` menghasilkan:

```text
Initial snapshot: 9 passed, 2 failed, 99 assertions.

Setelah implementasi bertahap: **29 passed, 226 assertions**.
```

Kegagalan initial snapshot berhubungan dengan kontrak `ArticleEditor`. Kontrak tersebut kemudian diselaraskan dengan test/seeder dan section inference yang tervalidasi.

File terdampak:

- `app/Services/Editorial/ArticleEditor.php`
- `tests/Feature/AdminPanelTest.php`
- `tests/Feature/RubricAuthorizationTest.php`
- `database/seeders/DemoContentSeeder.php`

### 3.2 Static checks

- PHP syntax lint: seluruh file yang diperiksa, **0 syntax error**.
- `php artisan migrate:status`: seluruh migration MySQL berstatus **Ran**, termasuk finance/inventory dan organization operations batch 4.
- Pint: **passed**.
- Frontend build: belum dijalankan karena `node_modules` dan `package-lock.json` tidak tersedia.

### 3.3 Runtime log

`storage/logs/laravel.log` memuat error historis terkait database SQLite, migration, seeder, extension `mbstring`, Livewire, dan Filament form sampai 3 November 2026. Error tersebut perlu diverifikasi ulang melalui smoke test terbaru; tidak semuanya otomatis berarti masih aktif.

## 4. Inventaris fitur

### Sudah tersedia sebagian

- Portal: beranda, rubrik, subrubrik, detail artikel, edisi khusus, halaman informasi.
- UI/UX publik: homepage editorial grid tiga kolom, hierarki lead/column/gallery, responsive mobile, search entry point, card format labels, dan SEO dasar.
- Form kirim tulisan publik dengan validasi, consent, dan throttle.
- Artikel dengan working revision dan published revision.
- Workflow dasar draft → review → approve → publish → withdraw.
- Kategori, format konten, tag, media, wilayah, edisi khusus, dan rencana editorial.
- Filament login dan panel admin.
- Pembatasan awal rubric admin melalui assignment kategori.
- Seeder taksonomi dan demo content.
- RBAC: 21 role AD/ART dan 32 permission granular.
- Struktur organisasi: 16 posisi AD/ART, 4 divisi, periode, anggota, dan assignment lintas periode.
- Newsroom: assignment, anggota penugasan, laporan, transisi, history, dan audit.
- Organisasi: program kerja, kegiatan, rapat, notulen dengan separation of duties, dan dokumen privat.
- Keuangan: periode/kategori/transaksi, separation of duties, approval, attachment private.
- Inventaris: kategori/aset, peminjaman, approval, pengembalian, kondisi, dan audit.
- Publikasi terjadwal melalui command scheduler tiap menit.
- Agregator Berita Dunia berbasis metadata dan tautan sumber asli; tidak menyimpan full-text atau mengunduh ulang gambar. Jika feed menyediakan thumbnail, sistem hanya menyimpan URL remote dan tetap menautkan ke sumber asli.
- Feature test untuk portal, submission, panel, authorization, newsroom, organisasi, finance, inventory, audit, dan scheduling.

### Belum ada atau belum memenuhi rancangan

- Permission untuk modul baru sudah diterapkan pada service dan resource utama; policy formal per model masih perlu diperluas.
- Policy terpisah untuk resource dan aksi editorial.
- Audit log dan status history sudah mencakup editorial, newsroom, finance, dan inventory; audit viewer serta proteksi perubahan masih perlu.
- Persetujuan Pemimpin Redaksi sebagai kewenangan terpisah dan validasi service layer.
- Rejection/revision request dengan catatan terstruktur.
- Penjadwalan diproses command scheduler; queue notification belum dibuat.
- Koreksi artikel dan riwayat koreksi publik sudah tersedia; alur revisi mayor masih perlu SOP final.
- Related articles, multimedia landing page, structured data, dan filter pencarian lanjutan.
- Sinkronisasi berita dunia otomatis masih bergantung pada ketersediaan endpoint GDELT dan koneksi server; fallback data awal AP sudah dimasukkan sebagai metadata link-only.
- Penugasan liputan, anggota tim, deadline, laporan liputan, dan kalender newsroom.
- `members` terpisah dari `users`, periode kepengurusan, divisi, dan riwayat keanggotaan.
- Kaderisasi, rekrutmen, pelatihan, sertifikat, program kerja, rapat, dan administrasi.
- Laporan/export keuangan dan inventaris serta koreksi transaksi terverifikasi.
- Dashboard organisasi, export, backup/restore test, serta private document storage.

## 5. Temuan prioritas

| ID | Prioritas | Temuan | Dampak |
|---|---|---|---|
| AUD-001 | Resolved | Kontrak `ArticleEditor` tidak sinkron dengan test/seeder | Diperbaiki dengan section inference, input eksplisit, dan test |
| AUD-002 | Resolved | `managedCategoryIds()` tidak memeriksa masa berlaku appointment | Diperbaiki dan diuji dengan expired appointment |
| AUD-003 | Mitigated | `MediaResource` tidak dibatasi role maupun scope kategori | Media Library dibatasi super admin; pilihan media rubric admin di-scope |
| AUD-004 | P1 sebelum production | `.env` menggunakan `APP_DEBUG=true`, environment `local`, dan URL HTTP lokal | Risiko kebocoran stack trace dan konfigurasi |
| AUD-005 | Resolved | `approve()` tidak melakukan authorization check di service layer | Authorization ditambahkan sebelum approval |
| AUD-006 | Resolved | Database aktif SQLite, target arsitektur MySQL | Database `tagaroa` XAMPP, fresh migration, seed, locking workflow, dan migration status sudah diverifikasi |
| AUD-007 | In progress | Policy formal dan akses audit viewer belum diterapkan di seluruh resource | Service/resource permission utama sudah ada; policy dan audit administration perlu dilanjutkan |
| AUD-008 | Resolved/ongoing | Audit log/status history belum mencakup seluruh modul | Editorial, correction, newsroom, finance, inventory sudah mencatat actor/before/after; modul masa depan belum |
| AUD-009 | Mitigated | File internal belum memiliki private storage dan authorized download | Disk private serta route attachment finance dan dokumen organisasi sudah diuji; recruitment belum ada |
| AUD-010 | P2 | Tidak ada Git repository pada workspace | Tidak ada baseline, review, rollback, atau audit riwayat |
| AUD-011 | P2 | `package-lock.json` tidak ada dan frontend dependencies belum terpasang | Build frontend tidak reproducible |

## 6. Catatan keamanan

- Output isi artikel sudah di-escape sebelum `nl2br`, yang merupakan praktik baik.
- Form submission publik memiliki CSRF Laravel, validasi server-side, consent, dan throttle.
- Password user memakai cast `hashed`.
- Media artikel disimpan pada disk `public`; ini sesuai untuk aset publik, tetapi tidak boleh digunakan untuk dokumen internal. Disk `private` dan authorized download attachment finance sudah diuji.
- AD/ART terbaru menetapkan Pemimpin Redaksi sebagai penanggung jawab isi terbitan dan melarang Ketua Umum merangkap Pemimpin Redaksi. RBAC dan editorial action sekarang mengikuti pemisahan ini.
- `video_url` dirender sebagai link publik. Validasi allowlist host harus diterapkan konsisten pada semua format.
- Berita eksternal hanya menyimpan judul, domain, waktu, metadata terbatas, canonical URL, dan opsional URL thumbnail dari feed. Isi berita serta file gambar tetap dibaca dari situs sumber untuk menjaga batas hak publikasi.
- Banyak model memakai `protected $guarded = []`. Saat ini form membatasi field, tetapi pola ini meningkatkan risiko mass assignment saat endpoint baru ditambahkan.
- Query publik menggunakan scope `published()` dan tidak mengambil draft/revision kerja.

## 7. Kesenjangan database

Kelompok tabel yang belum tersedia dibanding rancangan:

- Recruitment/training, peserta kegiatan, dan evaluasi kaderisasi.
- `article_corrections` dan tabel notification.
- `recruitment_periods`, `applicants`, `trainings`, dan relasi terkait.
- `work_programs`, `activities`, `meetings`, `meeting_minutes`.
- `organization_documents`, surat masuk/keluar.
- Export/reporting, backup/restore metadata, dan monitoring operasional.

Migration editorial juga belum sepenuhnya menyediakan constraint bisnis seperti validasi lintas appointment, status transition, dan ownership media.

## 8. Keputusan sebelum coding besar

1. Validasi final AD/ART dan matriks role/permission oleh organisasi.
2. Tetapkan kebijakan koreksi, retraction, dan retensi data.
3. Tetapkan klasifikasi file organisasi/rekrutmen: publik, internal, terbatas, rahasia.
4. Siapkan Git repository, branch policy, CI, dan package lock.
5. Lakukan backup/restore drill MySQL sebelum data produksi.

## 10. Keputusan baru dari pengguna dan AD/ART

- Workflow publikasi wajib melalui kewenangan Pemimpin Redaksi; Super Admin tetap menjadi pengecualian teknis untuk pemulihan/operasional sistem.
- Database development menggunakan MySQL/MariaDB XAMPP pada port 3306 dengan database khusus `tagaroa`.
- Struktur organisasi diturunkan dari AD/ART terbaru.
- Ketua Umum dan Pemimpin Redaksi diperlakukan sebagai kewenangan yang terpisah.

## 9. Tindakan sebelum fase berikutnya

1. Bangun modul kaderisasi, program kerja, kegiatan, rapat, dan administrasi dokumen.
2. Tambahkan correction workflow dan catatan koreksi publik.
3. Perluas policy formal, audit viewer, notifikasi database, dan queue.
4. Siapkan related articles, multimedia landing page, structured data, dan filter pencarian lanjutan.
5. Siapkan Git, `package-lock.json`, CI, backup, restore drill, dan deployment runbook.
