<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Chapter;

class ChapterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = Book::all();

        foreach ($books as $book) {
            // Create 3 preview chapters for each book
            for ($i = 1; $i <= 3; $i++) {
                Chapter::create([
                    'book_id' => $book->id,
                    'title' => "Bab {$i}: " . ($i == 1 ? 'Pembukaan' : ($i == 2 ? 'Perkenalan' : 'Petualangan Dimulai')),
                    'chapter_number' => $i,
                    'content' => $this->getChapterContent($book->title, $i),
                    'is_preview' => true,
                ]);
            }

            // Create 7 premium chapters
            for ($i = 4; $i <= 10; $i++) {
                Chapter::create([
                    'book_id' => $book->id,
                    'title' => "Bab {$i}",
                    'chapter_number' => $i,
                    'content' => "<p>Konten premium untuk bab {$i} dari buku {$book->title}.</p><p>Beli buku untuk membaca selengkapnya...</p>",
                    'is_preview' => false,
                ]);
            }
        }
    }

    private function getChapterContent($bookTitle, $chapterNumber): string
    {
        $contents = [
            1 => "<h2>Bab 1: Pembukaan</h2><p>Ini adalah awal dari perjalanan yang menakjubkan dalam {$bookTitle}. Cerita dimulai dengan suasana yang misterius dan penuh teka-teki.</p><p>Tokoh utama kita pertama kali muncul di tengah badai yang dahsyat, membawa kita masuk ke dalam dunia yang penuh petualangan.</p><p>Setiap kata membawa kita lebih dalam ke dalam alur cerita yang tak terduga...</p>",
            
            2 => "<h2>Bab 2: Perkenalan</h2><p>Di bab ini, kita mulai mengenal karakter-karakter utama dengan lebih mendalam. Setiap tokoh memiliki latar belakang yang unik dan menarik.</p><p>Konflik mulai muncul, dan ketegangan pun terasa di setiap paragraf. Pembaca akan dibawa untuk memahami motivasi dan impian dari setiap karakter.</p><p>Interaksi antar tokoh mulai membentuk dinamika cerita yang semakin kompleks...</p>",
            
            3 => "<h2>Bab 3: Petualangan Dimulai</h2><p>Petualangan sesungguhnya dimulai di bab ini! Tokoh utama menghadapi tantangan pertama mereka yang akan mengubah segalanya.</p><p>Aksi dan ketegangan meningkat, pembaca akan terus penasaran dengan apa yang akan terjadi selanjutnya.</p><p>Twist pertama dalam cerita mulai terungkap, memberikan kejutan yang tidak terduga...</p><p><strong>Beli buku lengkap untuk melanjutkan membaca!</strong></p>",
        ];

        return $contents[$chapterNumber] ?? "<p>Konten untuk bab {$chapterNumber}</p>";
    }
}
