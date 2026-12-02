<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'super_admin' => 'Super Admin',
            'ketua_umum' => 'Ketua Umum',
            'wakil_ketua_umum' => 'Wakil Ketua Umum',
            'pemimpin_redaksi' => 'Pemimpin Redaksi',
            'redaktur_pelaksana' => 'Redaktur Pelaksana',
            'redaktur_berita' => 'Redaktur Berita',
            'redaktur_opini_feature' => 'Redaktur Opini dan Feature',
            'reporter' => 'Reporter',
            'fotografer_videografer' => 'Fotografer dan Videografer',
            'editor_desainer' => 'Editor dan Desainer',
            'admin_situs_web' => 'Admin Situs Web dan Media Sosial',
            'multimedia_kreatif' => 'Divisi Multimedia dan Kreatif',
            'digital_teknologi_informasi' => 'Divisi Digital dan Teknologi Informasi',
            'usaha_kemitraan' => 'Divisi Usaha dan Kemitraan',
            'pendidikan_riset_pengembangan' => 'Divisi Pendidikan, Riset, dan Pengembangan',
            'sekretaris' => 'Sekretaris',
            'bendahara' => 'Bendahara',
            'koordinator_pendidikan' => 'Koordinator Pendidikan dan Pengembangan Anggota',
            'koordinator_hubungan' => 'Koordinator Hubungan Kelembagaan dan Usaha',
            'admin_sistem' => 'Administrator Sistem',
            'rubric_admin' => 'Admin Rubrik',
        ];

        $permissions = [
            'panel.access' => 'Akses panel internal',
            'editorial.article.create' => 'Membuat artikel',
            'editorial.article.update' => 'Mengubah artikel',
            'editorial.article.submit' => 'Mengajukan artikel',
            'editorial.article.review' => 'Memeriksa artikel',
            'editorial.article.approve' => 'Menyetujui artikel',
            'editorial.article.publish' => 'Menerbitkan artikel',
            'editorial.article.withdraw' => 'Menarik artikel',
            'editorial.article.correct' => 'Menerbitkan koreksi artikel',
            'media.view' => 'Melihat media',
            'media.manage' => 'Mengelola media',
            'organization.view' => 'Melihat organisasi',
            'organization.manage' => 'Mengelola organisasi',
            'finance.view' => 'Melihat keuangan',
            'finance.manage' => 'Mengelola keuangan',
            'inventory.view' => 'Melihat inventaris',
            'inventory.manage' => 'Mengelola inventaris',
            'audit.view' => 'Melihat audit log',
            'access.manage' => 'Mengelola akses pengguna',
            'newsroom.assignment.view' => 'Melihat penugasan liputan',
            'newsroom.assignment.manage' => 'Mengelola penugasan liputan',
            'newsroom.assignment.submit_report' => 'Mengirim laporan liputan',
            'finance.transaction.record' => 'Mencatat transaksi',
            'finance.transaction.approve' => 'Menyetujui transaksi',
            'inventory.loan.request' => 'Mengajukan peminjaman inventaris',
            'inventory.loan.approve' => 'Menyetujui peminjaman inventaris',
            'organization.program.view' => 'Melihat program kerja',
            'organization.program.manage' => 'Mengelola program kerja',
            'organization.meeting.view' => 'Melihat rapat dan notulen',
            'organization.meeting.manage' => 'Mengelola rapat dan notulen',
            'organization.document.view' => 'Melihat dokumen organisasi',
            'organization.document.manage' => 'Mengelola dokumen organisasi',
        ];

        foreach ($roles as $slug => $name) {
            Role::updateOrCreate(['slug' => $slug], ['name' => $name]);
        }

        foreach ($permissions as $slug => $name) {
            Permission::updateOrCreate(['slug' => $slug], ['name' => $name]);
        }

        $all = Permission::pluck('id')->all();
        Role::where('slug', 'super_admin')->firstOrFail()->permissions()->sync($all);
        Role::where('slug', 'admin_sistem')->firstOrFail()->permissions()->sync(Permission::whereIn('slug', ['panel.access', 'access.manage', 'audit.view'])->pluck('id'));
        Role::where('slug', 'pemimpin_redaksi')->firstOrFail()->permissions()->sync(Permission::whereIn('slug', [
            'panel.access', 'editorial.article.review', 'editorial.article.approve', 'editorial.article.publish', 'editorial.article.withdraw', 'editorial.article.correct', 'media.view', 'newsroom.assignment.view', 'newsroom.assignment.manage', 'inventory.loan.approve',
        ])->pluck('id'));
        $editorialReviewPermissions = Permission::whereIn('slug', [
            'panel.access', 'editorial.article.create', 'editorial.article.update', 'editorial.article.submit', 'editorial.article.review', 'media.view', 'newsroom.assignment.view', 'newsroom.assignment.manage',
        ])->pluck('id');
        foreach (['redaktur_pelaksana', 'redaktur_berita', 'redaktur_opini_feature'] as $role) {
            Role::where('slug', $role)->firstOrFail()->permissions()->sync($editorialReviewPermissions);
        }
        Role::where('slug', 'reporter')->firstOrFail()->permissions()->sync(Permission::whereIn('slug', [
            'panel.access', 'editorial.article.create', 'editorial.article.update', 'editorial.article.submit', 'media.view', 'newsroom.assignment.view', 'newsroom.assignment.submit_report', 'inventory.loan.request',
        ])->pluck('id'));
        Role::where('slug', 'rubric_admin')->firstOrFail()->permissions()->sync(Permission::whereIn('slug', [
            'panel.access', 'editorial.article.create', 'editorial.article.update', 'editorial.article.submit', 'editorial.article.review', 'media.view', 'newsroom.assignment.view', 'newsroom.assignment.manage',
        ])->pluck('id'));
        Role::where('slug', 'fotografer_videografer')->firstOrFail()->permissions()->sync(Permission::whereIn('slug', ['panel.access', 'media.view', 'media.manage'])->pluck('id'));
        Role::where('slug', 'editor_desainer')->firstOrFail()->permissions()->sync(Permission::whereIn('slug', ['panel.access', 'editorial.article.review', 'media.view', 'media.manage'])->pluck('id'));
        Role::where('slug', 'admin_situs_web')->firstOrFail()->permissions()->sync(Permission::whereIn('slug', ['panel.access', 'media.view'])->pluck('id'));
        $organizationViewPermissions = Permission::whereIn('slug', ['panel.access', 'organization.view', 'organization.program.view', 'organization.meeting.view', 'organization.document.view']);
        $organizationManagePermissions = Permission::whereIn('slug', ['panel.access', 'organization.view', 'organization.manage', 'organization.program.view', 'organization.program.manage', 'organization.meeting.view', 'organization.meeting.manage', 'organization.document.view', 'organization.document.manage']);
        foreach (['multimedia_kreatif', 'digital_teknologi_informasi', 'usaha_kemitraan', 'pendidikan_riset_pengembangan'] as $role) {
            Role::where('slug', $role)->firstOrFail()->permissions()->sync($organizationViewPermissions->pluck('id'));
        }
        Role::where('slug', 'ketua_umum')->firstOrFail()->permissions()->sync($organizationManagePermissions->pluck('id')->merge(Permission::whereIn('slug', ['inventory.view', 'finance.view'])->pluck('id')));
        Role::where('slug', 'wakil_ketua_umum')->firstOrFail()->permissions()->sync($organizationManagePermissions->pluck('id')->merge(Permission::whereIn('slug', ['inventory.view'])->pluck('id')));
        Role::where('slug', 'sekretaris')->firstOrFail()->permissions()->sync($organizationManagePermissions->pluck('id'));
        Role::where('slug', 'bendahara')->firstOrFail()->permissions()->sync(Permission::whereIn('slug', ['panel.access', 'finance.view', 'finance.manage', 'finance.transaction.record', 'finance.transaction.approve', 'inventory.view', 'inventory.manage'])->pluck('id'));
        foreach (['koordinator_pendidikan', 'koordinator_hubungan'] as $role) {
            Role::where('slug', $role)->firstOrFail()->permissions()->sync($organizationManagePermissions->pluck('id'));
        }

        User::query()->whereNotNull('role')->each(function (User $user) {
            $role = Role::where('slug', $user->role)->first();
            if ($role) {
                $user->roles()->syncWithoutDetaching([$role->id]);
            }
        });
    }
}
