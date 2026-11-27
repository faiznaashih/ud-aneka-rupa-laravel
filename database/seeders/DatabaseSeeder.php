<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Kata sandi admin tidak ditulis di dalam kode program, melainkan diambil
        // dari berkas konfigurasi .env (ADMIN_PASSWORD) agar tidak ikut tersimpan
        // di repositori. Kalau user 'admin' sudah ada, bagian ini dilewati.
        if (! User::where('username', 'admin')->exists()) {
            $password = env('ADMIN_PASSWORD');

            if (blank($password)) {
                $this->command->error('ADMIN_PASSWORD belum diisi pada berkas .env. Akun admin tidak dibuat.');
                return;
            }

            User::factory()->create([
                'name' => 'Administrator',
                'username' => 'admin',
                'email' => env('ADMIN_EMAIL', 'admin@udanekarupa.com'),
                'password' => bcrypt($password),
            ]);

            $this->command->info('Akun admin berhasil dibuat.');
        }

        $this->call(ProductSeeder::class);
    }
}
