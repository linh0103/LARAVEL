<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
class ThesesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('theses')->delete();
        $faker = Faker::create();
        for ($i = 0; $i < 10; $i++) {
            DB::table('theses')->insert([
                'title' => $faker->sentence(6),
                'student_id' => $faker->numberBetween(1, 10),
                'program' => $faker->randomElement(['Information Systems', 'Software Engineering', 'Data Science']),
                'supervisor' => $faker->name,
                'abstract' => $faker->paragraph(5),
                'submission_date' => $faker->date(),
                'defense_date' => $faker->date(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
