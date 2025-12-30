<?php

namespace App\Services;

use App\Models\Author;
use App\Models\Book;
use App\Models\Genre;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class OpenLibraryService
{
    protected $baseUrl = 'https://openlibrary.org';

    /**
     * Search for books by ISBN using the Books API
     */
    public function searchByIsbn(string $isbn): ?array
    {
        // Use the Books API with jscmd=data to get full details in one go
        $response = Http::get("{$this->baseUrl}/api/books", [
            'bibkeys' => "ISBN:{$isbn}",
            'format' => 'json',
            'jscmd' => 'data'
        ]);

        if ($response->successful()) {
            $data = $response->json();
            $key = "ISBN:{$isbn}";
            
            // The API returns { "ISBN:123": { ...data... } }
            if (isset($data[$key])) {
                return $data[$key];
            }
        }

        return null;
    }

    /**
     * Import a book from OpenLibrary by ISBN
     */
    public function importBook(string $identifier, string $type = 'isbn'): ?Book
    {
        $data = null;

        if ($type === 'isbn') {
            $data = $this->searchByIsbn($identifier);
        }

        if (!$data) {
            return null;
        }

        return $this->mapAndCreateBook($data);
    }

    /**
     * Map OpenLibrary data (from Books API jscmd=data) to our database schema
     */
    protected function mapAndCreateBook(array $data): Book
    {
        // Extract title
        $title = $data['title'] ?? 'Unknown Title';

        // Extract and create/find author
        $authorName = 'Unknown Author';
        if (isset($data['authors']) && count($data['authors']) > 0) {
            $authorName = $data['authors'][0]['name'];
        }

        $author = Author::firstOrCreate(
            ['name' => $authorName]
        );

        // Extract description
        $description = null;
        // Sometimes description is at top level, sometimes not available in simple data view
        // The 'data' view usually doesn't provide full description like 'works', but we can check
        if (isset($data['notes'])) {
             $description = $data['notes'];
        }

        // Extract cover image
        $coverImage = null;
        if (isset($data['cover']) && isset($data['cover']['large'])) {
            $coverImage = $data['cover']['large'];
        } elseif (isset($data['cover']) && isset($data['cover']['medium'])) {
            $coverImage = $data['cover']['medium'];
        }

        // Extract ISBN
        $isbn = null;
        if (isset($data['identifiers']['isbn_13']) && count($data['identifiers']['isbn_13']) > 0) {
            $isbn = $data['identifiers']['isbn_13'][0];
        } elseif (isset($data['identifiers']['isbn_10']) && count($data['identifiers']['isbn_10']) > 0) {
            $isbn = $data['identifiers']['isbn_10'][0];
        }

        // Extract publisher and publish date
        $publisher = null;
        if (isset($data['publishers']) && count($data['publishers']) > 0) {
            $publisher = $data['publishers'][0]['name'];
        }
        
        $publishedDate = $data['publish_date'] ?? null;

        // Extract OpenLibrary ID
        $openLibraryId = null;
        if (isset($data['key'])) {
            $openLibraryId = str_replace('/books/', '', $data['key']);
        }

        // Create or update book
        $book = Book::updateOrCreate(
            ['isbn' => $isbn], // Use ISBN as unique identifier if possible, or fallback
            [
                'title' => $title,
                'author_id' => $author->id,
                'description' => $description,
                'cover_image' => $coverImage,
                'isbn' => $isbn,
                'publisher' => $publisher,
                'published_date' => $this->parseDate($publishedDate),
                'openlibrary_id' => $openLibraryId,
                'price' => 0,
                'is_published' => false,
            ]
        );

        // Extract and attach subjects as genres
        if (isset($data['subjects'])) {
            $genres = [];
            $subjects = array_slice($data['subjects'], 0, 5); 
            
            foreach ($subjects as $subject) {
                $subjectName = $subject['name'] ?? $subject; // API might return object or string
                if (is_string($subjectName)) {
                    $genre = Genre::firstOrCreate(
                        ['slug' => Str::slug($subjectName)],
                        ['name' => $subjectName]
                    );
                    $genres[] = $genre->id;
                }
            }
            
            $book->genres()->sync($genres);
        }

        return $book;
    }

    /**
     * Parse various date formats from OpenLibrary
     */
    protected function parseDate(?string $date): ?string
    {
        if (!$date) {
            return null;
        }

        // Try to extract a year at minimum
        if (preg_match('/\d{4}/', $date, $matches)) {
            return $matches[0] . '-01-01';
        }

        return null;
    }
}
