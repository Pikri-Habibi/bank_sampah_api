<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('SIRAYA_SUPERADMIN_EMAIL', 'banksampahgriyaayu@gmail.com');
        $password = env('SIRAYA_SUPERADMIN_PASSWORD');

        if (! $password) {
            throw new RuntimeException(
                'Isi SIRAYA_SUPERADMIN_PASSWORD di file .env sebelum menjalankan SuperAdminSeeder.'
            );
        }

        $nama = env('SIRAYA_SUPERADMIN_NAME', 'Super Admin');
        $telepon = env('SIRAYA_SUPERADMIN_PHONE', '-');

        $user = User::firstOrNew(['email' => $email]);
        $user->forceFill([
            'name' => $nama,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
            'status' => 'active',
            'is_superadmin' => true,
        ])->save();

        Admin::firstOrCreate(
            ['user_id' => $user->id],
            [
                'nama_lengkap' => $nama,
                'no_telepon' => $telepon,
            ]
        );
    }
}
