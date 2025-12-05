<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Guru;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'NIP' => '1234567890',
                'role' => 'KepalaSekolah',
            ],
            [
                'NIP' => '5210311106',
                'role' => 'Admin',
            ],
            [
                'NIP' => '1234561971',
                'role' => 'Guru',
            ],
            [
                'NIP' => '1234567892',
                'role' => 'Guru',
            ],
        ];

        foreach ($users as $user) {
            $guru = Guru::where('NIP', $user['NIP'])->first();

            if ($guru) {

                // 🔹 Atur role tambahan khusus
                if ($guru->NIP === '198605222023212016' || 
                    $guru->Nama === 'Rani Lasnasari, S.Pd.') 
                {
                    $user['role'] = 'WaliKelas';
                }

                DB::table('users')->insert([
                    'Id_Guru' => $guru->Id_Guru,
                    'NIP' => $guru->NIP,
                    'password' => Hash::make('netuka'),
                    'role' => $user['role'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

            } else {
                echo "⚠️ Guru dengan NIP {$user['NIP']} tidak ditemukan di tabel guru.\n";
            }
        }
    }
}
