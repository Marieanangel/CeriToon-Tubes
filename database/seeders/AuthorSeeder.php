<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $authors = [
            [
                'name' => 'Tere Liye',
                'bio' => 'Penulis novel Indonesia terkenal dengan karya seperti Bumi, Bulan, dan Matahari.',
            ],
            [
                'name' => 'Dee Lestari',
                'bio' => 'Penulis, penyanyi, dan komposer Indonesia yang terkenal dengan serial Supernova.',
            ],
            [
                'name' => 'Andrea Hirata',
                'bio' => 'Penulis Indonesia terkenal dengan novel Laskar Pelangi.',
            ],
            [
                'name' => 'Raditya Dika',
                'bio' => 'Penulis, komedian, dan sutradara Indonesia.',
            ],
            [
                'name' => 'Pidi Baiq',
                'bio' => 'Musisi, penulis, dan sutradara Indonesia.',
            ],
        ];

        foreach ($authors as $author) {
            Author::create($author);
        }
    }
}
