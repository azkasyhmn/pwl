<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $judulBuku = [
            'Dasar-Dasar Pemrograman Web dengan PHP untuk Pemula',
            'Membangun Website Dinamis Menggunakan PHP dan MySQL',
            'Belajar PHP dari Nol hingga Mahir',
            'Pemrograman Backend Modern dengan PHP',
            'Pengembangan Aplikasi Web Berbasis PHP dan Laravel',
        ];

        $data = [];
        for($i = 0; $i < 5; $i++){
                $data[] = [
                    'judul' => $faker->unique()->randomElement($judulBuku),	
                    'penulis' => $faker->name(),	
                    'tahun_terbit' => $faker->year(),	
                    'kategori_id' => DB::table('kategori')->inRandomOrder()->value('id'),	
                    'created_at' => now(),	
                    'updated_at' => now()
                ];
        }

        DB::table('buku')->insert($data);
        //DB::table('buku')->delete();
    }
}
