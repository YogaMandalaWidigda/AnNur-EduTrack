<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        // Admin Kelas A
        $adminA = User::firstOrCreate(
            ['email' => 'a@tkannur.sch.id'],
            [
                'name'              => 'Admin Kelas A',
                'username'          => 'admin.a',
                'no_hp'             => '081111111111',
                'profile_photo'     => null,
                'password'          => Hash::make('Admin123'),
                'email_verified_at' => now(),
            ]
        );
        $adminA->assignRole('admin');

        // Admin Kelas B
        $adminB = User::firstOrCreate(
            ['email' => 'b@tkannur.sch.id'],
            [
                'name'              => 'Admin Kelas B',
                'username'          => 'admin.b',
                'no_hp'             => '082222222222',
                'profile_photo'     => null,
                'password'          => Hash::make('Admin123'),
                'email_verified_at' => now(),
            ]
        );
        $adminB->assignRole('admin');

        // Data Guru
        $gurus = [
            ['email' => 'sitimalikah@gmail.com', 'name' => 'Siti Malikah', 'pass' => 'Sitimalikah123', 'hp' => '083333333331'],
            ['email' => 'nifanur@gmail.com', 'name' => 'Nifa Nur Alimah', 'pass' => 'Nifanur123', 'hp' => '083333333332'],
            ['email' => 'elyyunaifah@gmail.com', 'name' => 'Ely Yunaifah', 'pass' => 'Elyyunaifah123', 'hp' => '083333333333'],
            ['email' => 'anida@gmail.com', 'name' => 'Anida', 'pass' => 'Anida123', 'hp' => '083333333334'],
            ['email' => 'sukarti@gmail.com', 'name' => 'Sukarti', 'pass' => 'Sukarti123', 'hp' => '083333333335'],
            ['email' => 'niarizky@gmail.com', 'name' => 'Nia Rizky Rahmawati', 'pass' => 'Niarizky123', 'hp' => '083333333336'],
            ['email' => 'usikhartini@gmail.com', 'name' => 'Usikhartini', 'pass' => 'Usikhartini123', 'hp' => '083333333337'],
            ['email' => 'nanarizky@gmail.com', 'name' => 'Nana Rizky', 'pass' => 'Nanarizky123', 'hp' => '083333333338'],
            ['email' => 'siticholifah@gmail.com', 'name' => 'Siti Cholifah', 'pass' => 'Siticholifah123', 'hp' => '083333333339'],
            ['email' => 'deniyuliani@gmail.com', 'name' => 'Deni Yuliani', 'pass' => 'Deniyuliani123', 'hp' => '083333333340'],
        ];

        foreach ($gurus as $guruData) {
            $guru = User::firstOrCreate(
                ['email' => $guruData['email']],
                [
                    'name'              => $guruData['name'],
                    'username'          => explode('@', $guruData['email'])[0],
                    'no_hp'             => $guruData['hp'],
                    'profile_photo'     => null,
                    'password'          => Hash::make($guruData['pass']),
                    'email_verified_at' => now(),
                ]
            );
            $guru->assignRole('guru');
        }

        $walis = collect(SeedData::students())
            ->unique('wali_nama')
            ->map(function (array $data) {
                return [
                    'email' => SeedData::guardianEmail($data['wali_nama']),
                    'name'  => $data['wali_nama'],
                    'no_hp' => $data['no_hp'] ?? null,
                    'pass'  => SeedData::guardianPassword($data['wali_nama']),
                ];
            })
            ->values()
            ->all();

        foreach ($walis as $waliData) {
            $wali = User::firstOrCreate(
                ['email' => $waliData['email']],
                [
                    'name'              => $waliData['name'],
                    'username'          => explode('@', $waliData['email'])[0],
                    'no_hp'             => $waliData['no_hp'],
                    'password'          => Hash::make($waliData['pass']),
                    'email_verified_at' => now(),
                ]
            );
            $wali->assignRole('wali_murid');
        }
    }
}
