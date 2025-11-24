<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
class ThuocTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('thuoc')->delete();
        $faker = Faker::create();
        for ($i = 0; $i < 10; $i++) {
           
            DB::table('thuoc')->insert([
               'TenThuoc'=>$faker->sentence(2),
               'NgaySX' =>$faker->date(),
               'NhomDuongTinh'=>$faker->word(),
               'MoTa'=>$faker->paragraph(2),
               'MaLoaiThuoc' =>$faker->numberBetween(1,10),
            ]);
        }
    }
}
