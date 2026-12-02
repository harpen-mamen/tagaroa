<?php

namespace Database\Seeders;

use App\Models\Division;
use App\Models\Position;
use Illuminate\Database\Seeder;

class OrganizationStructureSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [
            ['Pelindung', 'pelindung', 'pelindung_pembina'],
            ['Pembina', 'pembina', 'pelindung_pembina'],
            ['Ketua Umum', 'ketua-umum', 'pengurus_organisasi'],
            ['Wakil Ketua Umum', 'wakil-ketua-umum', 'pengurus_organisasi'],
            ['Sekretaris', 'sekretaris', 'pengurus_organisasi'],
            ['Bendahara', 'bendahara', 'pengurus_organisasi'],
            ['Koordinator Pendidikan dan Pengembangan Anggota', 'koordinator-pendidikan-pengembangan-anggota', 'pengurus_organisasi'],
            ['Koordinator Hubungan Kelembagaan dan Usaha', 'koordinator-hubungan-kelembagaan-usaha', 'pengurus_organisasi'],
            ['Pemimpin Redaksi', 'pemimpin-redaksi', 'pengurus_redaksi'],
            ['Redaktur Pelaksana', 'redaktur-pelaksana', 'pengurus_redaksi'],
            ['Redaktur Berita', 'redaktur-berita', 'pengurus_redaksi'],
            ['Redaktur Opini dan Feature', 'redaktur-opini-feature', 'pengurus_redaksi'],
            ['Reporter', 'reporter', 'pengurus_redaksi'],
            ['Fotografer dan Videografer', 'fotografer-videografer', 'pengurus_redaksi'],
            ['Editor dan Desainer', 'editor-desainer', 'pengurus_redaksi'],
            ['Admin Situs Web dan Media Sosial', 'admin-situs-web-media-sosial', 'pengurus_redaksi'],
        ];

        foreach ($positions as [$name, $slug, $group]) {
            Position::updateOrCreate(
                ['name' => $name],
                ['slug' => $slug, 'organization_group' => $group, 'is_active' => true],
            );
        }

        foreach ([
            ['Divisi Multimedia dan Kreatif', 'divisi-multimedia-kreatif'],
            ['Divisi Digital dan Teknologi Informasi', 'divisi-digital-teknologi-informasi'],
            ['Divisi Usaha dan Kemitraan', 'divisi-usaha-kemitraan'],
            ['Divisi Pendidikan, Riset, dan Pengembangan', 'divisi-pendidikan-riset-pengembangan'],
        ] as [$name, $slug]) {
            Division::updateOrCreate(['slug' => $slug], ['name' => $name, 'is_active' => true]);
        }
    }
}
