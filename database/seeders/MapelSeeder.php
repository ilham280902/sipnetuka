<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MapelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('mapel')->insert([
            ['Id_Mapel' => 1, 'Nama_Mapel' => 'Bahasa Indonesia', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['Id_Mapel' => 2, 'Nama_Mapel' => 'Bahasa Indramayu', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['Id_Mapel' => 3, 'Nama_Mapel' => 'Bahasa Inggris',  'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['Id_Mapel' => 4, 'Nama_Mapel' => 'SBK', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['Id_Mapel' => 5, 'Nama_Mapel' => 'PAI', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['Id_Mapel' => 6, 'Nama_Mapel' => 'Matematika', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['Id_Mapel' => 7, 'Nama_Mapel' => 'IPA', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['Id_Mapel' => 8, 'Nama_Mapel' => 'IPS', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['Id_Mapel' => 9, 'Nama_Mapel' => 'Pendidikan Pancasila', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['Id_Mapel' => 10, 'Nama_Mapel' => 'PJOK', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['Id_Mapel' => 11, 'Nama_Mapel' => 'TIK', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
        ]);
    }
}
