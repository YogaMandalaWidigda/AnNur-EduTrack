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
                'password'          => Hash::make('Admin123'),
                'email_verified_at' => now(),
            ]
        );
        $adminB->assignRole('admin');

        // Data Guru
        $gurus = [
            ['email' => 'sitimalikah@gmail.com', 'name' => 'Siti Malikah', 'pass' => 'Sitimalikah123'],
            ['email' => 'nifanur@gmail.com', 'name' => 'Nifa Nur Alimah', 'pass' => 'Nifanur123'],
            ['email' => 'elyyunaifah@gmail.com', 'name' => 'Ely Yunaifah', 'pass' => 'Elyyunaifah123'],
            ['email' => 'anida@gmail.com', 'name' => 'Anida', 'pass' => 'Anida123'],
            ['email' => 'sukarti@gmail.com', 'name' => 'Sukarti', 'pass' => 'Sukarti123'],
            ['email' => 'niarizky@gmail.com', 'name' => 'Nia Rizky Rahmawati', 'pass' => 'Niarizky123'],
            ['email' => 'usikhartini@gmail.com', 'name' => 'Usikhartini', 'pass' => 'Usikhartini123'],
            ['email' => 'nanarizky@gmail.com', 'name' => 'Nana Rizky', 'pass' => 'Nanarizky123'],
            ['email' => 'siticholifah@gmail.com', 'name' => 'Siti Cholifah', 'pass' => 'Siticholifah123'],
            ['email' => 'deniyuliani@gmail.com', 'name' => 'Deni Yuliani', 'pass' => 'Deniyuliani123'],
        ];

        foreach ($gurus as $guruData) {
            $guru = User::firstOrCreate(
                ['email' => $guruData['email']],
                [
                    'name'              => $guruData['name'],
                    'username'          => explode('@', $guruData['email'])[0],
                    'password'          => Hash::make($guruData['pass']),
                    'email_verified_at' => now(),
                ]
            );
            $guru->assignRole('guru');
        }

        $walis = [
            ['email' => 'anggaandrianto@gmail.com', 'name' => 'Angga Andrianto',  'pass' => 'Anggaandrianto123'],  
            ['email' => 'dianratnawati@gmail.com',  'name' => 'Dian Ratnawati',   'pass' => 'Dianratnawati123'],   
            ['email' => 'suyanto@gmail.com',        'name' => 'Suyanto',          'pass' => 'Suyanto123'],          
            ['email' => 'abdulghofar@gmail.com',    'name' => 'Abdul Ghofar',     'pass' => 'Abdulghofar123'],     
            ['email' => 'sugianto@gmail.com',       'name' => 'Sugianto',         'pass' => 'Sugianto123'],         
            ['email' => 'purwanto@gmail.com',       'name' => 'Purwanto',         'pass' => 'Purwanto123'],        
            ['email' => 'indrawati@gmail.com',      'name' => 'Indrawati',        'pass' => 'Indrawati123'],        
            ['email' => 'ekocahyono@gmail.com',     'name' => 'Eko Cahyono',      'pass' => 'Ekocahyono123'],   
            ['email' => 'radi@gmail.com',           'name' => 'Radi',             'pass' => 'Radi123'],             
            ['email' => 'subakti@gmail.com',        'name' => 'Subakti',          'pass' => 'Subakti123'],      
            ['email' => 'suwono@gmail.com',         'name' => 'Suwono',           'pass' => 'Suwono123'],           
            ['email' => 'suwardi@gmail.com',        'name' => 'Suwardi',          'pass' => 'Suwardi123'],          
            ['email' => 'sunarto@gmail.com',        'name' => 'Sunarto',          'pass' => 'Sunarto123'],       
        ];

        foreach ($walis as $waliData) {
            $wali = User::firstOrCreate(
                ['email' => $waliData['email']],
                [
                    'name'              => $waliData['name'],
                    'username'          => explode('@', $waliData['email'])[0],
                    'password'          => Hash::make($waliData['pass']),
                    'email_verified_at' => now(),
                ]
            );
            $wali->assignRole('wali_murid');
        }
    }
}
