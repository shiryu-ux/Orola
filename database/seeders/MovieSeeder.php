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
            ['The Wild Robot', 'Animation', 'Cinema', -14, 'Loved the island scenes.'],
            ['Inception', 'Sci-Fi', 'Netflix', -10, 'Watch the ending again.'],
            ['Coco', 'Animation', 'Disney+', -7, 'Great soundtrack.'],
            ['Knives Out', 'Mystery', 'Prime Video', -4, 'Fun family movie night.'],
            ['The Martian', 'Sci-Fi', 'Disney+', -1, 'My favorite space adventure.'],
            ['Paddington 2', 'Comedy', 'Netflix', 2, 'Watch with the family.'],
            ['Dune', 'Sci-Fi', 'Cinema', 5, 'Look for an IMAX screening.'],
            ['The Grand Budapest Hotel', 'Comedy', 'Disney+', 7, 'Recommended by a friend.'],
            ['The Prestige', 'Mystery', 'Prime Video', 9, 'Avoid spoilers.'],
            ['Interstellar', 'Sci-Fi', 'Netflix', 12, 'Save for a free evening.'],
        ];

        foreach ($movies as [$title, $genreName, $platformName, $days, $notes]) {
            $genre = $user->genres()->firstOrCreate(['name' => $genreName]);
            $platform = $user->platforms()->firstOrCreate(['name' => $platformName]);

            $user->movies()->firstOrCreate(['title' => $title], [
                'genre_id' => $genre->id,
                'platform_id' => $platform->id,
                'watch_date' => today()->addDays($days)->toDateString(),
                'watched' => $days < 0,
                'notes' => $notes,
            ]);
        }
    }
}
