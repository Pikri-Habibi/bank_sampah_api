<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil konfigurasi akun Super Admin dari .env
        $email = env('SUPERADMIN_EMAIL', 'superadmin@gmail.com');
        $password = env('SUPERADMIN_PASSWORD');

        if (blank($password)) {
            throw new RuntimeException(
                'SUPERADMIN_PASSWORD belum diatur di file .env.'
            );
        }

        // Buat akun Super Admin jika belum tersedia.
        $adminUser = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => 'Super Admin',
                'password' => Hash::make($password),
                'role' => 'admin',
                'status' => 'active',
            ]
        );

        // Pastikan akun memiliki hak akses Super Admin.
        $adminUser->name = 'Super Admin';
        $adminUser->role = 'admin';
        $adminUser->status = 'active';
        $adminUser->is_superadmin = true;
        $adminUser->save();

        // Pastikan profil Admin tersedia.
        Admin::firstOrCreate(
            ['user_id' => $adminUser->id],
            [
                'nama_lengkap' => 'Super Admin',
                'no_telepon' => '-',
            ]
        );
    }
}
