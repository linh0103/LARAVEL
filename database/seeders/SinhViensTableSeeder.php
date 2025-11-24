<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
class SinhViensTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('sinhviens')->delete();
        $faker = Faker::create();
        for ($i = 0; $i < 10; $i++) {
            DB::table('sinhviens')->insert([
                'first_name' => $faker->firstName(),
                'last_name' => $faker->lastName(),
                'email' => $faker->unique()->safeEmail(),
                'student_number' => $faker->unique()->numerify('SV#####'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
