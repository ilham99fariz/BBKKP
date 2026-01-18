<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pastikan admin utama dan admin berita ada
        Admin::updateOrCreate(
            ['email' => 'admin@balaiindustri.go.id'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('minda1937'),
                'role' => 'superadmin',
            ]
        );

        // Admin khusus untuk berita (role = media)
        Admin::updateOrCreate(
            ['email' => 'adminberitabbkkp@gmail.com'],
            [
                'name' => 'Admin Berita BBKKP',
                'password' => Hash::make('mindanews02'),
                'role' => 'media',
            ]
        );
    }
}

