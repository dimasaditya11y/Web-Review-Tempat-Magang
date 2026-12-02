<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Company;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Contoh (Admin, Mahasiswa, Alumni)
        $admin = User::create([
            'name' => 'Admin ReviewMagang',
            'email' => 'admin@reviewmagang.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $mahasiswa = User::create([
            'name' => 'Budi Mahasiswa',
            'email' => 'mahasiswa@reviewmagang.test',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
        ]);

        $alumni = User::create([
            'name' => 'Siti Alumni',
            'email' => 'alumni@reviewmagang.test',
            'password' => Hash::make('password'),
            'role' => 'alumni',
        ]);

        // 2. Kategori Bidang Magang
        $catSoftware = Category::create([
            'name' => 'Software Engineering',
            'slug' => Str::slug('Software Engineering'),
            'description' => 'Bidang pengembangan web, mobile, backend, dan sistem informasi.',
        ]);

        $catUiUx = Category::create([
            'name' => 'UI/UX Design',
            'slug' => Str::slug('UI/UX Design'),
            'description' => 'Bidang riset pengguna, wireframe, dan perancangan antarmuka digital.',
        ]);

        $catData = Category::create([
            'name' => 'Data Analyst',
            'slug' => Str::slug('Data Analyst'),
            'description' => 'Bidang pengolahan data, visualisasi, dan pelaporan bisnis.',
        ]);

        // 3. Perusahaan Contoh
        $company1 = Company::create([
            'category_id' => $catSoftware->id,
            'name' => 'PT Teknologi Nusantara',
            'city' => 'Jakarta',
            'website' => 'https://teknologinusantara.example.com',
            'description' => 'Perusahaan pengembang solusi perangkat lunak dan platform cloud nasional.',
        ]);

        $company2 = Company::create([
            'category_id' => $catUiUx->id,
            'name' => 'Studio Kreatif Solo',
            'city' => 'Surakarta',
            'website' => 'https://studiokreatif.example.com',
            'description' => 'Agensi produk digital yang fokus pada desain antarmuka dan pengalaman pengguna.',
        ]);

        // 4. Ulasan Contoh
        Review::create([
            'user_id' => $mahasiswa->id,
            'company_id' => $company1->id,
            'rating_overall' => 5,
            'title' => 'Mentoring backend sangat terstruktur',
            'content' => 'Selama 4 bulan magang sebagai Backend Intern, mentor selalu melakukan code review mingguan. Uang saku cair tepat waktu dan beban kerja sesuai jam kantor.',
        ]);

        Review::create([
            'user_id' => $alumni->id,
            'company_id' => $company2->id,
            'rating_overall' => 4,
            'title' => 'Banyak praktik proyek klien nyata',
            'content' => 'Proses interview terdiri dari bedah portofolio dan studi kasus Figma. Lingkungan kerja santai, namun deadline proyek cukup ketat menjelang rilis.',
        ]);
    }
}