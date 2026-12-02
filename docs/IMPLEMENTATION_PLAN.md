# TAGAROA — Implementation Plan

**Basis:** `docs/Arsitektur_dan_Rancangan_Sistem_Tagaroa.md` versi 1.0  
**Status:** Implementasi bertahap aktif; fondasi teknis dan beberapa fondasi modul sudah tervalidasi

**Keputusan yang sudah diterapkan:** publikasi wajib melalui Pemimpin Redaksi atau Super Admin teknis; database development menggunakan MySQL/MariaDB XAMPP pada database `tagaroa`; struktur organisasi mengikuti AD/ART terbaru.

## 1. Prinsip pelaksanaan

- Modular monolith Laravel; modul dipisahkan berdasarkan domain, bukan microservices.
- Portal publik Blade + Tailwind dan panel internal Filament tetap dipisahkan.
- Semua kewenangan divalidasi di backend melalui policy/permission/service.
- `users` menjadi akun login; `members` menjadi profil keanggotaan.
- Data historis lintas periode tidak dihapus ketika kepengurusan berganti.
- File publik dan privat memakai disk berbeda.
- Setiap fase selesai hanya setelah migration, test, static check, smoke test, dan dokumentasi diperiksa.
- Tidak ada destructive migration tanpa backup dan persetujuan.

## 2. Baseline yang harus distabilkan

### Pekerjaan wajib sebelum modul baru

1. Perbaiki kontrak `ArticleEditor` dan tambahkan `editorial_section` pada test/seeder, atau ubah service agar dapat menentukan section dari format dengan aturan yang disetujui.
2. Tambahkan authorization check pada `approve()` dan semua action editorial.
3. Perbaiki expiry appointment dalam `managedCategoryIds()`.
4. Batasi Media Library dan validasi relasi media.
5. Tambahkan status transition dan status history.
6. Uji migration dan query pada MySQL.
7. Aktifkan Pint, frontend lockfile, dan Git workflow.

### Definition of Done baseline

- Semua test existing lolos.
- Tidak ada syntax error dan Pint bersih.
- Demo seeder dapat dijalankan ulang tanpa duplikasi atau error.
- Reporter/editor/Pemred memiliki test permission yang berbeda.
- Draft, revision, scheduled, published, correction, dan withdrawn memiliki test.
- Media publik dan file privat memiliki test akses.
- Aplikasi dapat di-install dari dokumentasi pada environment XAMPP baru.

## 3. Arsitektur target

```text
app/
├── Actions/
│   ├── Editorial/
│   ├── Assignment/
│   ├── Membership/
│   ├── Organization/
│   ├── Finance/
│   └── Inventory/
├── Enums/
├── Filament/
│   ├── Admin/
│   ├── Editorial/
│   ├── Organization/
│   ├── Finance/
│   └── Inventory/
├── Http/
│   ├── Controllers/Public/
│   ├── Middleware/
│   └── Requests/
├── Models/
├── Notifications/
├── Policies/
└── Services/
    ├── Editorial/
    ├── Media/
    ├── Organization/
    └── Reporting/
```

Struktur dapat ditambahkan bertahap. Tidak perlu memindahkan seluruh kode lama sekaligus; refactor dilakukan ketika modul disentuh.

## 4. Fase implementasi

### Fase 0 — Validasi organisasi dan keputusan domain

**Tujuan:** mengunci keputusan yang tidak boleh ditebak oleh implementasi.

**Output:** SRS ringkas, matriks role/permission, klasifikasi data, dan keputusan editorial.

**Keputusan:**

- Struktur jabatan/divisi berdasarkan AD/ART.
- Periode kepengurusan dan proses handover.
- Pemisahan kewenangan Ketua, Pemred, Editor, Sekretaris, Bendahara, dan Admin.
- Status workflow artikel serta pihak yang boleh melakukan setiap transisi.
- Kebijakan koreksi, penarikan, publikasi terjadwal, dan arsip.
- Kebutuhan retensi data dan backup.
- Target MySQL/XAMPP/hosting.

**Gate:** tidak lanjut ke modul organisasi sebelum keputusan akses dan struktur resmi tersedia.

### Fase 1 — Fondasi teknis dan keamanan

**Pekerjaan:**

- Tetapkan PHP/XAMPP dan extension yang konsisten.
- Migrasi environment development ke MySQL sesuai target.
- Tambahkan konfigurasi `.env.example` aman dan dokumentasi instalasi.
- Tambahkan RBAC granular dengan package yang disetujui atau implementation setara.
- Buat policies dan permission tests.
- Pisahkan public disk dan private disk.
- Buat audit log, activity log, dan protected logging.
- Tambahkan scheduler baseline dan failed-job monitoring.
- Buat Git repository, branch policy, dan baseline commit.
- Tambahkan CI minimum: lint, test, migration check, dan frontend build.

**Acceptance criteria:**

- User tanpa permission tidak dapat membuka resource atau action backend.
- File privat tidak dapat diambil melalui URL publik.
- Audit perubahan penting menyimpan actor, waktu, record, action, dan alasan jika diperlukan.
- Instalasi baru dari README menghasilkan schema yang sama.

### Fase 2 — Portal publik dan editorial workflow

**Pekerjaan:**

- Stabilkan kategori, tag, artikel, multi-author, revision, review, approval, correction, dan retraction.
- Implementasikan status transition berbasis enum/action.
- Implementasikan persetujuan Pemred sebagai permission terpisah.
- Implementasikan scheduling melalui scheduler/queue.
- Selesaikan media library dengan metadata, license, visibility, dan ownership.
- Tambahkan public search, multimedia pages, related articles, SEO metadata, sitemap, canonical, Open Graph, dan structured data.
- Tambahkan correction note dan artikel terkait.
- Perbaiki responsive/accessibility berdasarkan palet Tagaroa.

**Acceptance criteria:**

- Draft, revision kerja, approved revision, scheduled, published, correction, dan withdrawn terpisah jelas.
- Versi lama tidak tertimpa.
- Artikel tidak tampil sebelum approval dan waktu publikasi tercapai.
- Semua perubahan status tercatat.

### Fase 3 — Newsroom dan penugasan liputan

**Pekerjaan:**

- `assignments`, `assignment_members`, `assignment_reports`, status history, dan audit.
- Reporter, editor, deadline, lokasi, narasumber, prioritas, dan artikel hasil.
- Kalender editorial untuk assignment, deadline, rapat, dan publikasi.
- Notifikasi database dan email bila konfigurasi tersedia.
- Dashboard antrean editor dan penugasan personal reporter.

**Acceptance criteria:**

- Anggota hanya melihat penugasan sesuai cakupan.
- Perubahan status dan deadline tercatat.
- Assignment dapat berhubungan dengan artikel tanpa menghapus histori.

### Fase 4 — Organisasi dan keanggotaan

**Pekerjaan:**

- `organization_periods`, `divisions`, `positions`, `members`, dan assignment lintas periode.
- `member_period_assignments` dan membership history.
- Hubungan opsional account `users` ke `members`.
- Status anggota, alumni, dan proses handover.
- Dashboard Ketua Umum/Sekretaris sesuai permission.

**Acceptance criteria:**

- Dua periode dapat hidup bersamaan sebagai histori.
- Perubahan jabatan tidak mengubah data periode lama.
- Data privat anggota hanya terlihat oleh role yang berwenang.

### Fase 5 — Kaderisasi, program kerja, administrasi, dan kegiatan

**Pekerjaan:**

- Recruitment periods, applicants, documents, selection stages, training, attendance, assessment, certificates.
- Work programs, activities, meetings, participants, minutes, action items.
- Organization documents, incoming letters, outgoing letters.
- Private storage dan klasifikasi akses dokumen.

**Acceptance criteria:**

- Dokumen pendaftar dan organisasi tidak dapat diakses melalui URL publik.
- Retensi data dan hak akses terdokumentasi.
- Kegiatan dan tindak lanjut rapat dapat ditelusuri.

### Fase 6 — Keuangan dan inventaris

**Pekerjaan:**

- Budget periods/items dan finance categories.
- Financial transactions, attachments, approval, correction/cancellation.
- Inventory categories/items, location, condition, maintenance.
- Inventory loans, loan items, return, inspection.
- Laporan dan export sesuai permission.

**Acceptance criteria:**

- Pencatat transaksi tidak otomatis menjadi approver.
- Transaksi terverifikasi tidak dapat diubah tanpa jejak koreksi.
- Saldo berasal dari transaksi tervalidasi.
- Kondisi barang tercatat saat pinjam dan kembali.

### Fase 7 — Analitik, backup, security review, dan rilis

**Pekerjaan:**

- Dashboard redaksi dan organisasi.
- Reporting/export PDF/Excel/CSV sesuai kebutuhan dan akses.
- Article views yang memperhatikan privasi bila diaktifkan.
- Backup database dan file.
- Restore drill.
- Security review, authorization matrix test, upload test, session test, dan privacy review.
- UAT dengan perwakilan redaksi dan pengurus.
- Dokumentasi operasional dan deployment.

**Release gate:** acceptance criteria semua fase sebelumnya lulus; backup dapat dipulihkan; role matrix disetujui organisasi; tidak ada critical/high security finding terbuka.

## 5. Matriks modul dan status

| Modul | Status sekarang | Fase target | Catatan |
|---|---|---:|---|
| Portal publik | Fondasi berjalan | 2 | Search publik, SEO dasar, sitemap, canonical, Open Graph, homepage editorial grid, rubrik, dan halaman Berita Dunia metadata-only tersedia; related/multimedia/structured data perlu |
| Editorial | Fondasi berjalan | 2 | Approval Pemred, audit, scheduling, revision history, dan correction publik sudah ada |
| Media | Parsial | 2 | Public media dan private disk ada; metadata/visibility policy perlu diperluas |
| Newsroom assignment | Fondasi berjalan | 3 | Workflow, history, audit, resource admin tersedia; kalender/notifikasi perlu |
| Membership | Fondasi berjalan | 4 | Identity terpisah dari `users`, period history tersedia; kaderisasi belum |
| Organization periods | Fondasi berjalan | 4 | Periode, divisi, posisi, assignment tersedia |
| Recruitment/training | Belum ada | 5 | Data pendaftar perlu retensi dan private storage |
| Program/meeting/admin | Fondasi awal | 5 | Program kerja, kegiatan, rapat, notulen, dan dokumen privat tersedia; recruitment/surat resmi belum |
| Finance | Fondasi berjalan | 6 | Separation of duties, approval, private attachment, resource admin tersedia; correction/report belum |
| Inventory | Fondasi berjalan | 6 | Loan/return/condition, audit, resource admin tersedia; maintenance/report belum |
| Analytics/reporting | Parsial | 7 | Widget editorial dasar ada |
| RBAC granular | Fondasi berjalan | 1 | 21 role AD/ART dan 32 permission; policy formal perlu diperluas |
| Audit log | Fondasi berjalan | 1 | Editorial/newsroom/finance/inventory sudah mencatat aksi penting |
| Berita Dunia | Fondasi awal | 2 | Importer GDELT, deduplikasi URL, scheduler 10 menit, halaman `/dunia`, metadata link-only, dan remote thumbnail dengan fallback lokal tersedia; koneksi endpoint perlu dipantau |
| Backup/restore | Belum diverifikasi | 7 | Perlu runbook dan drill |

## 6. Testing strategy

### Unit

- Status transition dan aturan editorial.
- Permission evaluator.
- Appointment/assignment date scope.
- Finance calculation dan approval rules.
- Inventory availability dan return rules.

### Feature

- Portal hanya menampilkan artikel yang sah.
- Draft/revision/publish/schedule/correction/retraction.
- Form submission dan privacy.
- Role access pada setiap resource dan action.
- Private file download.
- Multi-period membership.
- Finance approval dan inventory loan.

### Security

- Unauthenticated, unauthorized, IDOR, mass assignment, CSRF, upload MIME/extension, path traversal, XSS, unsafe URL, session cookie, rate limit, dan direct storage access.

### Operational

- Fresh installation pada MySQL.
- Seeder idempotency.
- Queue worker dan scheduler.
- Backup dan restore.
- Frontend production build.

## 7. Dependency plan

| Dependency | Keputusan awal |
|---|---|
| Laravel | Pertahankan Laravel 11.x selama kompatibilitas resmi terpenuhi |
| Filament | Pertahankan Filament 5.x yang sudah terpasang |
| Tailwind | Pertahankan Tailwind 3.x; kunci versi melalui lockfile |
| RBAC | Evaluasi Spatie Laravel Permission versus implementation custom |
| Storage | Laravel Filesystem dengan disk `public` dan `private` |
| Queue/cache | Database untuk lokal/tahap awal; Redis bila deployment mengharuskan |
| Testing | PHPUnit yang sudah tersedia; Pest tidak wajib ditambah |
| Export | Pilih package hanya setelah requirement laporan rinci |

Tidak ada dependency baru yang boleh ditambahkan sebelum compatibility check, lockfile, dan alasan teknis terdokumentasi.

## 8. Risiko implementasi

| Risiko | Mitigasi |
|---|---|
| Scope terlalu besar | Gate per fase dan prioritaskan editorial |
| Role bertentangan dengan AD/ART | Validasi struktur resmi sebelum migration role |
| SQLite/MySQL berbeda | Uji fresh migration dan feature test pada MySQL |
| Data historis hilang | Backup, additive migration, dan no destructive migration tanpa approval |
| File internal bocor | Private disk + policy + authorized download |
| Pergantian pengurus memutus akses/data | Period model, handover procedure, dan audit log |
| Approval tidak independen | Permission dan separation of duties |
| Seeder demo masuk production | Pisahkan seed demo dan dokumentasikan larangan production |
| Dependency tidak reproducible | Composer lock, npm lock, CI, dan environment matrix |

## 9. Langkah menjalankan baseline saat ini

Environment target lokal saat ini menggunakan MySQL/MariaDB XAMPP pada database `tagaroa`:

```powershell
php artisan migrate:status
php artisan test --without-tty
vendor\bin\pint --test
```

Untuk XAMPP, gunakan satu executable PHP yang konsisten dengan extension-nya. PHP XAMPP yang terdeteksi saat audit memiliki warning karena konfigurasi extension mengarah ke instalasi PHP lain; kondisi ini tetap harus diperbaiki sebelum production-like testing.

Sinkronisasi Berita Dunia dijalankan oleh command berikut. Sistem menyimpan metadata/tautan sumber asli dan, bila feed menyediakan thumbnail HTTPS, hanya menyimpan URL remote-nya tanpa mengunduh file:

```powershell
php artisan tagaroa:sync-world-news
```

Scheduler Laravel memanggilnya setiap 10 menit. Jika endpoint eksternal timeout, item lama tetap tersedia dan error terakhir disimpan di `external_news_sources.last_error` untuk pemantauan.

MySQL `tagaroa` sudah diverifikasi: migration dan seed berhasil, seluruh migration berstatus `Ran`, dan workflow feature test berjalan pada suite SQLite terisolasi. Smoke test khusus MySQL tetap perlu dijadikan langkah CI/release.

## 10. Approval gate

Sebelum Fase 1/Fase 2 coding besar, minta persetujuan atas:

1. Pengesahan matriks role/permission dan struktur AD/ART.
2. Klasifikasi public/private/restricted/confidential files.
3. Workflow correction/retraction dan retensi data.
4. Backup/restore drill dan target deployment.
5. CI/frontend lockfile sebelum release.
