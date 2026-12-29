<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
    User::firstOrCreate(
    ['email' => 'alice@example.com'],
    ['name' => 'Alice', 'password' => bcrypt('password')]
    );

    User::firstOrCreate(
    ['email' => 'budi@example.com'],
    ['name' => 'Budi', 'password' => bcrypt('password')]
);

        $items = [
            ['Cowboy Bebop',     'anime',       ['Action', 'Adventure', 'Science Fiction'], 8.2, 1998, 26],
            ['One Piece',        'anime',       ['Action', 'Adventure', 'Fantasy'],         8.7, 1999, null],
            ['Your Name',        'anime',       ['Drama', 'Romance', 'Fantasy'],            8.6, 2016, 1],
            ['Solo Leveling',    'manga',       ['Action', 'Fantasy'],                      8.5, 2018, 179],
            ['Sword Art Online', 'light_novel', ['Action', 'Fantasy', 'Romance'],           7.5, 2009, 27],
        ];

        foreach ($items as [$title, $type, $genres, $score, $year, $units]) {
        Media::firstOrCreate(
        ['title' => $title],
            [
            'type' => $type,
            'genres' => $genres,
            'score' => $score,
            'year' => $year,
            'total_units' => $units,
            ]
        );
    }
    }
}
