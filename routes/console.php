<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('tagaroa:make-admin', function () {
    $name = trim((string) $this->ask('Nama admin'));
    $email = trim((string) $this->ask('Email admin'));
    $password = (string) $this->secret('Kata sandi admin');

    if ($name === '') {
        $this->error('Nama admin wajib diisi.');

        return 1;
    }

    if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $this->error('Email admin tidak valid. Contoh: admin@tagaroa.local');

        return 1;
    }

    if (strlen($password) < 12) {
        $this->error('Kata sandi minimal 12 karakter.');

        return 1;
    }

    User::updateOrCreate(['email' => $email], ['name' => $name, 'password' => $password, 'is_admin' => true, 'role' => 'super_admin']);
    $this->info('Admin siap. Masuk melalui /admin.');

    return 0;
})->purpose('Membuat atau memperbarui akun admin Tagaroa');

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
