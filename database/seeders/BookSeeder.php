<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Author;
use App\Models\Genre;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            [
                'title' => 'Bumi',
                'author' => 'Tere Liye',
                'description' => 'Bumi adalah novel fantasi karya Tere Liye yang menceritakan tentang petualangan Raib, seorang gadis dengan kekuatan menghilang.',
                'genres' => ['Fantasi', 'Petualangan'],
                'price' => 75000,
                'is_published' => true,
            ],
            [
                'title' => 'Bulan',
                'author' => 'Tere Liye',
                'description' => 'Sekuel dari Bumi yang melanjutkan petualangan Raib, Seli, dan Ali.',
                'genres' => ['Fantasi', 'Petualangan'],
                'price' => 78000,
                'is_published' => true,
            ],
            [
                'title' => 'Supernova: Ksatria, Puteri, dan Bintang Jatuh',
                'author' => 'Dee Lestari',
                'description' => 'Novel yang mengisahkan tentang cinta, kehidupan, dan pencarian makna.',
                'genres' => ['Fiksi', 'Romance', 'Drama'],
                'price' => 95000,
                'is_published' => true,
            ],
            [
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'description' => 'Kisah inspiratif tentang perjuangan anak-anak di Belitung untuk mendapatkan pendidikan.',
                'genres' => ['Fiksi', 'Drama'],
                'price' => 85000,
                'is_published' => true,
            ],
            [
                'title' => 'Kambing Jantan',
                'author' => 'Raditya Dika',
                'description' => 'Kumpulan cerita lucu dan absurd dari kehidupan sehari-hari.',
                'genres' => ['Komedi', 'Non-Fiksi'],
                'price' => 65000,
                'is_published' => true,
            ],
            [
                'title' => 'Dilan 1990',
                'author' => 'Pidi Baiq',
                'description' => 'Kisah cinta masa SMA antara Dilan dan Milea di tahun 1990.',
                'genres' => ['Romance', 'Drama'],
                'price' => 70000,
                'is_published' => true,
            ],
        ];

        foreach ($books as $bookData) {
            $author = Author::where('name', $bookData['author'])->first();
            
            if ($author) {
                $book = Book::create([
                    'title' => $bookData['title'],
                    'author_id' => $author->id,
                    'description' => $bookData['description'],
                    'price' => $bookData['price'],
                    'is_published' => $bookData['is_published'],
                ]);

                // Attach genres
                $genreIds = Genre::whereIn('name', $bookData['genres'])->pluck('id');
                $book->genres()->attach($genreIds);
            }
        }
    }
}
