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
            'name'     => 'Admin ReviewMagang',
            'email'    => 'admin@reviewmagang.test',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        $mahasiswa = User::create([
            'name'     => 'Budi Mahasiswa',
            'email'    => 'mahasiswa@reviewmagang.test',
            'password' => Hash::make('password'),
            'role'     => 'mahasiswa',
        ]);

        $alumni = User::create([
            'name'     => 'Siti Alumni',
            'email'    => 'alumni@reviewmagang.test',
            'password' => Hash::make('password'),
            'role'     => 'alumni',
        ]);

        // 2. Kategori Bidang Magang
        $catSoftware = Category::create([
            'name'        => 'Software Engineering',
            'slug'        => Str::slug('Software Engineering'),
            'description' => 'Bidang pengembangan web, mobile, backend, dan sistem informasi.',
        ]);

        $catUiUx = Category::create([
            'name'        => 'UI/UX Design',
            'slug'        => Str::slug('UI/UX Design'),
            'description' => 'Bidang riset pengguna, wireframe, dan perancangan antarmuka digital.',
        ]);

        $catData = Category::create([
            'name'        => 'Data Analyst',
            'slug'        => Str::slug('Data Analyst'),
            'description' => 'Bidang pengolahan data, visualisasi, dan pelaporan bisnis.',
        ]);

        // 3. Perusahaan Contoh
        $company1 = Company::create([
            'category_id' => $catSoftware->id,
            'name'        => 'PT Teknologi Nusantara',
            'city'        => 'Jakarta',
            'website'     => 'https://teknologinusantara.example.com',
            'description' => 'Perusahaan pengembang solusi perangkat lunak dan platform cloud nasional.',
            'is_verified' => true,
        ]);

        $company2 = Company::create([
            'category_id' => $catUiUx->id,
            'name'        => 'Studio Kreatif Solo',
            'city'        => 'Surakarta',
            'website'     => 'https://studiokreatif.example.com',
            'description' => 'Agensi produk digital yang fokus pada desain antarmuka dan pengalaman pengguna.',
            'is_verified' => true,
        ]);

        Company::create([
            'category_id' => $catData->id,
            'name'        => 'PT Analitika Muda Indonesia',
            'city'        => 'Bandung',
            'website'     => 'https://analitikamuda.example.com',
            'description' => 'Konsultan analitik data bisnis dan dashboard operasional untuk sektor ritel.',
            'is_verified' => false,
        ]);

        // 4. Ulasan Contoh Terstruktur
        Review::create([
            'user_id'               => $mahasiswa->id,
            'company_id'            => $company1->id,
            'rating_overall'        => 5,
            'title'                 => 'Mentoring backend sangat terstruktur',
            'content'               => 'Selama 4 bulan magang sebagai Backend Intern, mentor selalu melakukan code review mingguan. Uang saku cair tepat waktu dan beban kerja sesuai jam kantor.',
            'position'              => 'Backend Engineer Intern',
            'work_scheme'           => 'Hybrid',
            'academic_requirements' => 'Minimal semester 5 jurusan Informatika/Sistem Informasi, IPK minimal 3.0.',
            'required_documents'    => 'CV ATS, transkrip nilai terakhir, dan tautan repositori GitHub.',
            'hard_skills'           => 'PHP, Laravel, MySQL, REST API, Git',
            'selection_stages'      => 'Seleksi CV -> Tes Coding -> Interview User -> Offering',
            'status'                => Review::STATUS_APPROVED,
        ]);

        Review::create([
            'user_id'               => $alumni->id,
            'company_id'            => $company2->id,
            'rating_overall'        => 4,
            'title'                 => 'Banyak praktik proyek klien nyata',
            'content'               => 'Proses interview terdiri dari bedah portofolio dan studi kasus Figma. Lingkungan kerja santai, namun deadline proyek cukup ketat menjelang rilis.',
            'position'              => 'UI/UX Designer Intern',
            'work_scheme'           => 'WFO',
            'academic_requirements' => 'Mahasiswa aktif semester 6 ke atas atau fresh graduate semua jurusan.',
            'required_documents'    => 'CV dan portofolio UI/UX (Figma/Behance/PDF).',
            'hard_skills'           => 'Figma, Wireframing, Prototyping, Usability Testing',
            'selection_stages'      => 'Seleksi Portofolio -> Design Challenge -> Interview Lead Designer',
            'status'                => Review::STATUS_APPROVED,
        ]);

        Review::create([
            'user_id'               => $alumni->id,
            'company_id'            => $company1->id,
            'rating_overall'        => 4,
            'title'                 => 'Pengalaman QA automation yang menantang',
            'content'               => 'Belajar banyak mengenai pengujian otomatis dan dokumentasi bug pada sistem produksi berskala besar selama program magang 6 bulan.',
            'position'              => 'QA Engineer Intern',
            'work_scheme'           => 'WFH',
            'academic_requirements' => 'Minimal semester 5 jurusan Teknik Informatika atau bidang terkait.',
            'required_documents'    => 'CV terbaru dan surat pengantar magang kampus.',
            'hard_skills'           => 'Manual Testing, Postman, Dasar SQL, Automated Testing',
            'selection_stages'      => 'Seleksi Administrasi -> Tes QA -> Interview User',
            'status'                => Review::STATUS_PENDING,
        ]);
    }
}
