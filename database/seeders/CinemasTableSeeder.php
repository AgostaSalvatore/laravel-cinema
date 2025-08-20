<?php

namespace Database\Seeders;

use App\Models\Cinema;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// faker
use Faker\Generator as Faker;

class CinemasTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(Faker $faker): void
    {
        for ($i = 0; $i < 10; $i++) {
            $newCinema = new Cinema();

            $newCinema->name            = $faker->company();
            $newCinema->room            = $faker->buildingNumber();
            $newCinema->title           = $faker->sentence();
            $newCinema->date            = $faker->date();
            $newCinema->start_time      = $faker->time();
            $newCinema->end_time        = $faker->time();
            $newCinema->show_code       = $faker->unique()->regexify('[A-Z]{2}[0-9]{8}');
            $newCinema->format          = $faker->randomElement(['2D', '3D', '4DX']);
            $newCinema->language        = $faker->randomElement(['English', 'Italian', 'French', 'Spanish']);
            $newCinema->subtitles       = $faker->boolean();
            $newCinema->base_price      = $faker->randomFloat(2, 10, 50);
            $newCinema->total_seats     = $faker->numberBetween(100, 500);
            $newCinema->available_seats = $faker->numberBetween(0, $newCinema->total_seats);
            $newCinema->is_sold_out     = $newCinema->available_seats == 0;
            $newCinema->is_canceled     = $faker->boolean();

            $newCinema->save();
        }
    }
}
