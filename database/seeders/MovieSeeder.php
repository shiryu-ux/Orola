<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::sole();

        $movies = [
            ['The Wild Robot', 'Animation', 'Cinema', -14],
            ['Inception', 'Sci-Fi', 'Netflix', -10],
            ['Coco', 'Animation', 'Disney+', -7],
            ['Knives Out', 'Mystery', 'Prime Video', -4],
            ['The Martian', 'Sci-Fi', 'Disney+', -1],
            ['Paddington 2', 'Comedy', 'Netflix', 2],
            ['Dune', 'Sci-Fi', 'Cinema', 5],
            ['The Grand Budapest Hotel', 'Comedy', 'Disney+', 7],
            ['The Prestige', 'Mystery', 'Prime Video', 9],
            ['Interstellar', 'Sci-Fi', 'Netflix', 12],
        ];

        foreach ($movies as [$title, $genreName, $platformName, $days]) {
            $genre = $user->genres()->firstOrCreate(['name' => $genreName]);
            $platform = $user->platforms()->firstOrCreate(['name' => $platformName]);

            $user->movies()->firstOrCreate(['title' => $title], [
                'genre_id' => $genre->id,
                'platform_id' => $platform->id,
                'watch_date' => today()->addDays($days)->toDateString(),
                'watched' => $days < 0,
            ]);
        }
    }
}
