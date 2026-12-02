<?php

namespace Database\Seeders;

use App\Models\AcademicSemester;
use App\Models\Article;
use App\Models\Category;
use App\Models\ContentFormat;
use App\Models\ContributorSubmission;
use App\Models\EditorialPlan;
use App\Models\Media;
use App\Models\SpecialEdition;
use App\Models\Tag;
use App\Models\User;
use App\Services\Editorial\ArticleEditor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(EditorialTaxonomySeeder::class);

        $editor = User::firstOrCreate(
            ['email' => 'redaksi-demo@tagaroa.invalid'],
            ['name' => 'Redaksi Demo Tagaroa', 'password' => Str::random(48), 'is_admin' => false],
        );

        $photo = $this->sampleMedia();
        $articles = $this->seedArticles($editor, $photo);
        $this->seedPlans($editor, $articles);
        $this->seedSubmissions();
        $this->seedEdition($editor, $articles);
    }

    private function sampleMedia(): array
    {
        $disk = Storage::disk('public');
        $illustrationPath = 'demo/ilustrasi-tagaroa.png';
        if (! $disk->exists($illustrationPath)) {
            $disk->put($illustrationPath, file_get_contents(public_path('images/hero-tagaroa-editorial.png')));
        }

        $infographicPath = 'demo/infografis-contoh.svg';
        if (! $disk->exists($infographicPath)) {
            $disk->put($infographicPath, <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="700" viewBox="0 0 1200 700" role="img" aria-label="Infografis contoh alur verifikasi tulisan">
<rect width="1200" height="700" fill="#0b2f53"/>
<circle cx="1060" cy="110" r="96" fill="#f4bd45"/>
<path d="M0 550 Q200 455 400 550 T800 550 T1200 550 V700 H0Z" fill="#168aad"/>
<text x="80" y="110" fill="#79d7e7" font-family="Arial,sans-serif" font-size="28" font-weight="700">TAGAROA · INFOGRAFIS CONTOH</text>
<text x="80" y="190" fill="white" font-family="Arial,sans-serif" font-size="50" font-weight="700">Alur verifikasi tulisan</text>
<g fill="#ffffff" font-family="Arial,sans-serif" font-size="27" text-anchor="middle">
<rect x="70" y="265" width="300" height="155" rx="22" fill="#17527f"/><text x="220" y="335">1. Periksa sumber</text><text x="220" y="376">dan tanggal</text>
<rect x="450" y="265" width="300" height="155" rx="22" fill="#17527f"/><text x="600" y="335">2. Konfirmasi</text><text x="600" y="376">data dan kutipan</text>
<rect x="830" y="265" width="300" height="155" rx="22" fill="#17527f"/><text x="980" y="335">3. Sunting lalu</text><text x="980" y="376">terbitkan</text>
</g>
<text x="80" y="630" fill="white" font-family="Arial,sans-serif" font-size="24">Ilustrasi fiktif untuk uji tampilan · Bukan data penelitian</text>
</svg>
SVG);
        }

        return [
            'illustration' => Media::firstOrCreate(['disk' => 'public', 'path' => $illustrationPath], ['original_name' => 'Ilustrasi Tagaroa (contoh)']),
            'infographic' => Media::firstOrCreate(['disk' => 'public', 'path' => $infographicPath], ['original_name' => 'Infografis verifikasi (contoh)']),
        ];
    }

    private function seedArticles(User $editor, array $media): array
    {
        // Every title and URL carries an explicit demo marker. Existing demo records are left alone on reruns.
        $samples = [
            ['kampus', 'berita', null, 'berita-kampus', 'Ruang Diskusi Mahasiswa Dibuka untuk Ide Kampus', 'Contoh berita tentang forum mahasiswa yang mengumpulkan usulan layanan kampus.', 'Dalam skenario contoh ini, mahasiswa berkumpul untuk menulis usulan mengenai ruang belajar, layanan informasi, dan kegiatan organisasi. Redaksi mencatat pertanyaan yang perlu dikonfirmasi sebelum sebuah kabar benar-benar diterbitkan.\n\nNaskah ini adalah data dummy untuk melihat tata letak rubrik Berita. Tidak ada kegiatan nyata yang dilaporkan.'],
            ['kampus', 'berita', null, 'berita-layanan', 'Panduan Layanan Akademik dalam Satu Halaman', 'Contoh liputan layanan akademik yang menekankan kejelasan informasi.', 'Tulisan simulasi ini memperlihatkan bagaimana redaksi dapat menyajikan informasi layanan dengan urutan yang mudah dibaca. Setiap rincian kebijakan, jadwal, dan kontak harus diverifikasi sebelum diganti dengan berita sebenarnya.\n\nSemua isi halaman ini bersifat fiktif dan dipakai untuk uji tampilan.'],
            ['kampus', 'liputan-mendalam', null, 'liputan-kampus-layanan', 'Mengurai Akses Informasi Akademik dari Sisi Mahasiswa', 'Contoh liputan mendalam yang memperlihatkan struktur isu, data, dan suara narasumber.', 'Naskah dummy ini menunjukkan bagaimana isu kampus dapat dibaca melalui dokumen, pengalaman mahasiswa, dan penjelasan pengelola layanan. Tidak ada kebijakan atau narasumber nyata yang sedang diklaim.\n\nUntuk liputan sebenarnya, redaksi perlu memeriksa dokumen resmi, melakukan wawancara berimbang, dan memberi ruang tanggapan kepada pihak terkait.'],
            ['nusa-utara', 'berita', 'wisata', 'wisata-pesisir', 'Menyusuri Pesisir Nusa Utara dengan Lebih Bertanggung Jawab', 'Contoh cerita wisata yang mengajak pembaca memperhatikan lingkungan dan masyarakat setempat.', 'Perjalanan dalam artikel contoh ini dimulai dari tepi pantai, berlanjut ke percakapan tentang sampah, keselamatan, dan penghormatan terhadap warga lokal. Nama tempat dan pengalaman tidak dimaksudkan sebagai laporan perjalanan nyata.\n\nSaat dipakai untuk publikasi, redaksi perlu menambahkan lokasi, narasumber, kondisi akses, dan foto yang telah diverifikasi.'],
            ['nusa-utara', 'berita', 'seni-budaya', 'seni-budaya-pulau', 'Merawat Cerita dan Karya dari Pulau ke Pulau', 'Contoh pengantar untuk liputan seni budaya di kawasan kepulauan.', 'Tulisan dummy ini memberi ruang bagi kisah tentang musik, bahasa, kerajinan, atau perayaan yang hidup di tengah masyarakat. Identitas pelaku budaya dan makna suatu tradisi harus diperoleh dari wawancara serta persetujuan narasumber.\n\nTidak ada kutipan atau klaim budaya faktual dalam naskah contoh ini.'],
            ['nusa-utara', 'liputan-mendalam', null, 'liputan-nusa-utara-pesisir', 'Di Balik Cerita Pesisir dan Perubahan Pulau', 'Contoh liputan mendalam tentang kehidupan pesisir, lingkungan, dan perubahan ruang.', 'Tulisan simulasi ini menyusun pertanyaan tentang perubahan ruang hidup, penghidupan warga, dan keberlanjutan lingkungan kepulauan. Semua lokasi, angka, dan suara dalam naskah ini masih fiktif.\n\nLiputan nyata harus dibangun dari observasi lapangan, data yang dapat diperiksa, dan konfirmasi kepada warga serta pemangku kepentingan.'],
            ['suara', 'opini', null, 'opini-ruang-belajar', 'Ruang Belajar yang Nyaman Dimulai dari Mendengar Mahasiswa', 'Contoh opini mengenai pentingnya mendengar kebutuhan pengguna ruang belajar.', 'Menurut penulis contoh, ruang belajar yang baik perlu menyediakan akses informasi, tempat berdiskusi, dan suasana yang mendukung konsentrasi. Pendapat ini dibuat untuk mendemonstrasikan format Opini, bukan mewakili sikap seseorang atau lembaga.\n\nNaskah nyata sebaiknya menyertakan pengalaman, argumen, dan tanggapan atas sudut pandang lain.'],
            ['suara', 'artikel-ilmiah', null, 'ilmiah-literasi-digital', 'Kerangka Sederhana Mengamati Literasi Digital Mahasiswa', 'Contoh struktur artikel ilmiah, tanpa hasil survei atau data penelitian.', 'Abstrak contoh: Tulisan ini mengusulkan kerangka pertanyaan mengenai cara mahasiswa mencari, menilai, dan membagikan informasi digital.\n\nMetode contoh: Pengumpulan data dapat dirancang melalui survei sukarela dan wawancara, dengan perlindungan identitas responden.\n\nKesimpulan contoh: Belum ada data yang dianalisis. Semua temuan harus diisi setelah penelitian sungguhan dilakukan.'],
            ['suara', 'esai', null, 'esai-kebiasaan-membaca', 'Membaca Pelan di Tengah Arus Informasi', 'Contoh esai reflektif tentang kebiasaan membaca dan perhatian.', 'Esai contoh ini mengajak pembaca memikirkan kembali cara memilih bacaan, menunda reaksi, dan memberi waktu bagi gagasan untuk dipahami. Pandangan di dalamnya bersifat fiktif dan tidak mewakili sikap organisasi.\n\nNaskah esai nyata tetap perlu memiliki penulis yang jelas dan tidak menyamarkan opini sebagai fakta.'],
            ['suara', 'surat-pembaca', null, 'surat-pembaca-ruang-kampus', 'Catatan Pembaca tentang Ruang Informasi Kampus', 'Contoh surat pembaca yang ditata sebagai masukan publik.', 'Surat pembaca contoh ini berisi masukan agar informasi kegiatan, layanan, dan perubahan jadwal disampaikan melalui kanal yang mudah ditemukan. Isi ini fiktif dan tidak ditujukan kepada unit tertentu.\n\nRedaksi perlu memverifikasi identitas pengirim, memberi kesempatan tanggapan, dan menerbitkan surat sesuai kebijakan moderasi.'],
            ['sosok', 'profil', 'profil-mahasiswa', 'profil-mahasiswa-karya', 'Belajar Berkarya dari Proyek Kecil di Kampus', 'Contoh profil mahasiswa tentang proses belajar dan kerja sama tim.', 'Tokoh dalam profil contoh ini tidak merujuk kepada mahasiswa nyata. Ceritanya menunjukkan susunan profil: awal ketertarikan, tantangan, proses belajar, dan rencana berikutnya.\n\nSebelum publikasi sungguhan, identitas, karya, dan kutipan harus dikonfirmasi langsung kepada narasumber.'],
            ['sosok', 'profil', 'profil-dosen', 'profil-dosen-pengajaran', 'Dari Kelas ke Komunitas: Semangat Berbagi Pengetahuan', 'Contoh profil dosen mengenai pengajaran dan pengabdian.', 'Profil dummy ini menggambarkan seorang pendidik yang menyesuaikan cara mengajar dengan kebutuhan mahasiswa dan masyarakat. Sosoknya fiktif; tidak ada prestasi atau riwayat seseorang yang sedang diklaim.\n\nRedaksi dapat mengganti naskah ini setelah wawancara, pemeriksaan dokumen, dan persetujuan foto.'],
            ['sosok', 'profil', 'profil-alumni', 'profil-alumni-perjalanan', 'Langkah Setelah Wisuda: Menjaga Rasa Ingin Tahu', 'Contoh profil alumni tentang transisi dari kuliah ke dunia kerja.', 'Alumni dalam tulisan ini adalah tokoh rekaan untuk uji rubrik. Fokus naskah ada pada kebiasaan belajar, pengalaman magang, dan cara menghadapi perubahan rencana.\n\nRiwayat pendidikan dan pekerjaan perlu diverifikasi ketika profil asli dibuat.'],
            ['sosok', 'profil', 'profil-tokoh-inspiratif', 'profil-tokoh-komunitas', 'Membangun Ruang Berbagi di Lingkungan Sendiri', 'Contoh profil tokoh inspiratif yang menekankan kerja bersama komunitas.', 'Cerita ini bersifat simulasi. Tokoh yang digambarkan mengajak tetangga bertukar pengetahuan dan menyusun kegiatan kecil bersama. Tidak ada organisasi atau hasil kegiatan nyata yang disebutkan.\n\nUntuk versi jurnalistik, redaksi harus menemui tokoh dan warga yang terlibat.'],
            ['lensa', 'foto-cerita', null, 'foto-cerita-redaksi', 'Jejak Sebuah Liputan dalam Lima Langkah', 'Contoh foto cerita dengan ilustrasi alur kerja redaksi.', 'Visual yang dipakai adalah ilustrasi contoh, bukan foto peristiwa. Dalam foto cerita sebenarnya, setiap gambar perlu memberi informasi baru dan memiliki caption yang menjelaskan waktu, tempat, serta konteks.\n\nUrutan contoh: mencari ide, memeriksa sumber, memotret, menyunting, dan menerbitkan.'],
            ['lensa', 'video-pendek', null, 'video-pendek-redaksi', 'Satu Menit Mengenal Alur Kerja Redaksi', 'Contoh halaman video pendek untuk menguji posisi media audiovisual.', 'Naskah pengantar video contoh ini menjelaskan bahwa sebuah video pendek tetap perlu konteks, kredit, transkrip, dan pemeriksaan fakta. Tautan yang dipakai hanya placeholder untuk uji tampilan, bukan dokumentasi kegiatan nyata.'],
            ['lensa', 'infografis', null, 'infografis-verifikasi', 'Tiga Langkah Memeriksa Informasi Sebelum Terbit', 'Infografis contoh tentang pemeriksaan sumber, data, dan naskah.', 'Ilustrasi ini menggambarkan alur kerja sederhana: periksa sumber, konfirmasi data serta kutipan, lalu sunting sebelum terbit. Urutan ini hanya materi contoh dan bukan hasil pengukuran.'],
        ];

        $service = app(ArticleEditor::class);
        $articles = [];
        foreach ($samples as $index => [$categorySlug, $formatSlug, $tagSlug, $slug, $title, $summary, $body]) {
            $demoSlug = 'contoh-'.$slug;
            $article = Article::where('slug', $demoSlug)->first();
            if (! $article) {
                $data = [
                    'category_id' => Category::where('slug', $categorySlug)->firstOrFail()->id,
                    'content_format_id' => ContentFormat::where('slug', $formatSlug)->firstOrFail()->id,
                    'editorial_section' => $tagSlug ?: $formatSlug,
                    'slug' => $demoSlug,
                    'title' => '[Contoh] '.$title,
                    'summary' => $summary.' (Data dummy.)',
                    'body' => str_replace('\\n', "\n", $body),
                    'video_url' => $formatSlug === 'video-pendek' ? 'https://www.youtube.com/watch?v=tagaroa-demo' : null,
                    'content_kind' => 'journalistic',
                    'tag_ids' => $tagSlug ? [Tag::where('slug', $tagSlug)->firstOrFail()->id] : [],
                    'visuals' => match ($formatSlug) {
                        'berita' => [[
                            'media_id' => $media['illustration']->id,
                            'caption' => 'Ilustrasi lokal contoh untuk berita; bukan dokumentasi kegiatan nyata.',
                            'credit' => 'Redaksi Demo Tagaroa',
                            'alt_text' => 'Ilustrasi laut, catatan, kamera, dan mikrofon untuk berita',
                        ]],
                        'foto-cerita' => [[
                            'media_id' => $media['illustration']->id,
                            'caption' => 'Ilustrasi contoh untuk menata foto cerita; bukan dokumentasi peristiwa.',
                            'credit' => 'Redaksi Demo Tagaroa',
                            'alt_text' => 'Ilustrasi laut, catatan, kamera, dan mikrofon',
                        ]],
                        'infografis' => [[
                            'media_id' => $media['infographic']->id,
                            'caption' => 'Diagram contoh alur verifikasi tulisan, bukan data penelitian.',
                            'credit' => 'Redaksi Demo Tagaroa',
                            'alt_text' => 'Tiga langkah: periksa sumber, konfirmasi data, dan sunting',
                        ]],
                        default => [],
                    },
                    'data_sources' => $formatSlug === 'infografis' ? 'Sumber: ilustrasi alur redaksi fiktif untuk uji tampilan; tidak menggunakan data penelitian.' : null,
                ];
                DB::transaction(function () use ($service, $data, $index, &$article) {
                    $article = $service->createDraft($data);
                    $service->submitForReview($article->refresh());
                    $service->approve($article->refresh());
                    $service->publish($article->refresh());
                    $article->update(['first_published_at' => now()->subDays($index % 6)->subMinutes($index * 17)]);
                    $article->authors()->create(['author_name' => 'Redaksi Demo Tagaroa', 'display_order' => 0]);
                });
            }
            $article->load('publishedRevision');
            $expectedFormatId = ContentFormat::where('slug', $formatSlug)->value('id');
            $article->revisions()->where('content_format_id', '!=', $expectedFormatId)->update(['content_format_id' => $expectedFormatId]);
            if ($article->publishedRevision && ! $article->publishedRevision->media()->exists() && $formatSlug === 'berita') {
                $article->publishedRevision->media()->attach($media['illustration']->id, [
                    'display_order' => 0,
                    'caption' => 'Ilustrasi lokal contoh untuk berita; bukan dokumentasi kegiatan nyata.',
                    'credit' => 'Redaksi Demo Tagaro',
                    'alt_text' => 'Ilustrasi laut, catatan, kamera, dan mikrofon untuk berita',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            $articles[$slug] = $article;
        }

        return $articles;
    }

    private function seedPlans(User $editor, array $articles): void
    {
        foreach ([
            ['kampus', 'berita', 'Verifikasi informasi layanan kampus', 'planned', 2],
            ['nusa-utara', 'berita', 'Riset ide liputan wisata berkelanjutan', 'assigned', 4],
            ['suara', 'opini', 'Kurasi opini mahasiswa untuk pekan depan', 'in_progress', 6],
            ['sosok', 'profil', 'Siapkan pertanyaan wawancara profil alumni', 'planned', 8],
            ['lensa', 'foto-cerita', 'Susun daftar foto dan caption liputan', 'ready', 10],
        ] as [$category, $format, $title, $status, $days]) {
            EditorialPlan::firstOrCreate(
                ['planned_title' => '[Contoh] '.$title, 'created_by' => $editor->id],
                [
                    'category_id' => Category::where('slug', $category)->firstOrFail()->id,
                    'content_format_id' => ContentFormat::where('slug', $format)->firstOrFail()->id,
                    'brief' => 'Rencana dummy untuk mencoba alur kalender dan penugasan. Periksa fakta sebelum dipakai sebagai liputan nyata.',
                    'planned_publish_at' => now()->addDays($days),
                    'responsible_user_id' => $editor->id,
                    'status' => $status,
                ],
            );
        }
    }

    private function seedSubmissions(): void
    {
        foreach ([
            ['opini', 'Ruang Diskusi yang Terbuka', 'received'],
            ['artikel-ilmiah', 'Rancangan Kajian Kebiasaan Membaca', 'screening'],
        ] as [$format, $title, $status]) {
            ContributorSubmission::firstOrCreate(
                ['contributor_email' => 'pengirim-'.$format.'@example.invalid', 'title' => '[Contoh] '.$title],
                [
                    'category_id' => Category::where('slug', 'suara')->firstOrFail()->id,
                    'content_format_id' => ContentFormat::where('slug', $format)->firstOrFail()->id,
                    'contributor_name' => 'Pengirim Demo',
                    'body' => 'Naskah fiktif untuk mencoba daftar kiriman mahasiswa dan alur pemeriksaan redaksi.',
                    'consented_at' => now(),
                    'status' => $status,
                    'editorial_notes' => 'Data dummy; jangan menghubungi alamat contoh ini.',
                ],
            );
        }
    }

    private function seedEdition(User $editor, array $articles): void
    {
        $year = now()->year;
        $semester = AcademicSemester::firstOrCreate(
            ['academic_year' => $year.'/'.($year + 1), 'term' => 'Ganjil (Contoh)'],
            ['starts_at' => now()->startOfYear()->toDateString(), 'ends_at' => now()->endOfYear()->toDateString()],
        );
        $edition = SpecialEdition::firstOrCreate(
            ['slug' => 'contoh-cerita-dari-pulau'],
            [
                'academic_semester_id' => $semester->id,
                'title' => '[Contoh] Cerita dari Pulau',
                'description' => 'Edisi khusus dummy untuk memperlihatkan kumpulan tulisan lintas rubrik.',
                'status' => 'published',
                'published_at' => now()->subDay(),
                'created_by' => $editor->id,
            ],
        );
        foreach (['wisata-pesisir', 'seni-budaya-pulau', 'foto-cerita-redaksi'] as $index => $key) {
            $edition->articles()->syncWithoutDetaching([$articles[$key]->id => ['display_order' => $index]]);
        }
    }
}
