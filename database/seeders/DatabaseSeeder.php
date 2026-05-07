<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Artifact;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat user admin
        User::create([
            'name' => 'Admin Suro',
            'email' => 'suro_admin@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Buat user biasa (contoh)
        User::create([
            'name' => 'Pengunjung',
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        // Sample data artifacts
        $artifacts = [
            [
                'category' => 'Upacara Spiritual',
                'title' => 'Tafakur dan Takarruf di Masjid',
                'description' => 'Upacara spiritual tafakur dan takarruf kepada Allah SWT yang dilakukan di masjid pada malam 1 Suro. Kegiatan ini merupakan bentuk pendekatan diri kepada Sang Pencipta dan refleksi diri di malam tahun baru Islam.',
                'philosophy' => 'Tafakur mengajarkan kita untuk merenungkan ciptaan Allah, sementara takarruf adalah upaya mendekatkan diri kepada-Nya. Ini mengingatkan bahwa tradisi 1 Suro bukan hanya budaya tetapi juga memiliki nilai spiritual yang mendalam.',
                'image_url' => null,
                'video_url' => null,
            ],
            [
                'category' => 'Kirab Pusaka',
                'title' => 'Prosesi Kirab Pusaka Keraton Surakarta',
                'description' => 'Kirab Pusaka adalah prosesi pengalungan benda-benda pusaka Keraton Kasunanan Surakarta yang dilakukan setiap malam 1 Suro. Prosesi ini diawali dengan doa bersama dan dilanjutkan dengan kirab mengelilingi benteng keraton.',
                'philosophy' => 'Kirab Pusaka melambangkan penghormatan kepada leluhur dan menjaga warisan budaya. Setiap pusaka memiliki makna spiritual sebagai simbol kewibawaan dan perlindungan bagi keraton dan masyarakat.',
                'image_url' => null,
                'video_url' => null,
            ],
            [
                'category' => 'Kirab Kebo Bule',
                'title' => 'Kebo Bule - Sang Kerbau Sakral',
                'description' => 'Kirab Kebo Bule adalah prosesi yang melibatkan kerbau bule (albino) yang dianggap sakral oleh Keraton Surakarta. Kebo Bule bernama Kyai Slamet ini dikirab sebagai simbol kemakmuran dan kesejahteraan.',
                'philosophy' => 'Kebo Bule melambangkan kesuburan, kemakmuran, dan kekuatan. Masyarakat percaya bahwa mengikuti kirab Kebo Bule akan membawa berkah dan rezeki yang melimpah.',
                'image_url' => null,
                'video_url' => null,
            ],
        ];

        foreach ($artifacts as $artifact) {
            Artifact::create($artifact);
        }
    }
}