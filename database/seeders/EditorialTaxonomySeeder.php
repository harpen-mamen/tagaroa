<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\ContentFormat;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EditorialTaxonomySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['Kampus', 'kampus', 'Berita kegiatan, kebijakan, layanan, dan prestasi di Politeknik Negeri Nusa Utara.', 1, '#123B66', 'weekly', true],
            ['Nusa Utara', 'nusa-utara', 'Wisata dan seni budaya dari Sangihe, Talaud, dan Sitaro.', 2, '#2563A6', 'weekly', true],
            ['Suara', 'suara', 'Opini dan artikel ilmiah dari mahasiswa.', 3, '#168AAD', 'rotating', false],
            ['Sosok', 'sosok', 'Profil mahasiswa, dosen, alumni, dan tokoh lokal yang menginspirasi.', 4, '#C7921E', 'rotating', false],
            ['Lensa', 'lensa', 'Foto cerita, video pendek, dan infografis yang memberi konteks visual.', 5, '#16B8C4', 'rotating', false],
        ];
        foreach ($categories as [$name,$slug,$description,$order,$color,$pattern,$featured]) {
            Category::updateOrCreate(['slug' => $slug], compact('name', 'description') + ['display_order' => $order, 'accent_color' => $color, 'publication_pattern' => $pattern, 'is_featured' => $featured, 'is_active' => true]);
        }
        foreach ([['Berita', 'berita'], ['Opini', 'opini'], ['Artikel Ilmiah', 'artikel-ilmiah'], ['Esai', 'esai'], ['Surat Pembaca', 'surat-pembaca'], ['Profil', 'profil'], ['Foto Cerita', 'foto-cerita'], ['Video Pendek', 'video-pendek'], ['Infografis', 'infografis'], ['Liputan Mendalam', 'liputan-mendalam']] as [$name,$slug]) {
            ContentFormat::updateOrCreate(['slug' => $slug], ['name' => $name, 'is_active' => true]);
        }
        foreach (['wisata' => 'Wisata', 'seni-budaya' => 'Seni Budaya', 'profil-mahasiswa' => 'Profil Mahasiswa', 'profil-dosen' => 'Profil Dosen', 'profil-alumni' => 'Profil Alumni', 'profil-tokoh-inspiratif' => 'Profil Tokoh Inspiratif'] as $slug => $name) {
            DB::table('tags')->updateOrInsert(['slug' => $slug], ['name' => $name, 'created_at' => now(), 'updated_at' => now()]);
        }
        foreach (['Sangihe', 'Talaud', 'Sitaro'] as $name) {
            DB::table('coverage_regions')->updateOrInsert(['slug' => strtolower($name)], ['name' => $name, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
        }
        foreach (['Redaktur Berita', 'Redaktur Opini dan Feature', 'Fotografer dan Videografer'] as $name) {
            DB::table('positions')->updateOrInsert(['name' => $name], ['created_at' => now(), 'updated_at' => now()]);
        }
        $position = DB::table('positions')->pluck('id', 'name');
        foreach (['kampus' => 'Redaktur Berita', 'nusa-utara' => 'Redaktur Berita', 'suara' => 'Redaktur Opini dan Feature', 'sosok' => 'Redaktur Opini dan Feature', 'lensa' => 'Fotografer dan Videografer'] as $slug => $role) {
            DB::table('category_responsibilities')->updateOrInsert(['category_id' => Category::whereSlug($slug)->value('id'), 'position_id' => $position[$role]], ['created_at' => now(), 'updated_at' => now()]);
        }
        DB::table('editorial_targets')->updateOrInsert(['name' => 'Target mingguan', 'effective_from' => '2026-01-01'], ['period_type' => 'weekly', 'minimum_items' => 3, 'maximum_items' => 5, 'updated_at' => now(), 'created_at' => now()]);
        DB::table('editorial_targets')->updateOrInsert(['name' => 'Target edisi khusus', 'effective_from' => '2026-01-01'], ['period_type' => 'semester', 'minimum_items' => 1, 'maximum_items' => 1, 'updated_at' => now(), 'created_at' => now()]);
    }
}
