<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Akun awal. Tidak ada halaman pendaftaran, jadi akun dibuat di sini
     * atau oleh admin lewat halaman Pengguna.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'fijamushofaini77@gmail.com'],
            ['name' => 'Fija Mushofaini', 'password' => 'password', 'level' => 'admin']
        );

        User::updateOrCreate(
            ['email' => 'pengguna@redmenstruasi.test'],
            ['name' => 'Pengguna Contoh', 'password' => 'password', 'level' => 'pengguna']
        );
    }
}
