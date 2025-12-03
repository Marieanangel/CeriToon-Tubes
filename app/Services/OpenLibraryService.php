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
     * Search for books by ISBN
     */
    public function searchByIsbn(string $isbn): ?array
    {
        $response = Http::get("{$this->baseUrl}/isbn/{$isbn}.json");

        if ($response->successful()) {
            return $this->fetchWorkData($response->json());
        }

        return null;
    }

    /**
     * Search for books by title
     */
    public function searchByTitle(string $title, int $limit = 10): array
    {
        $response = Http::get("{$this->baseUrl}/search.json", [
            'title' => $title,
            'limit' => $limit,
        ]);

        if ($response->successful()) {
            $data = $response->json();
            return $data['docs'] ?? [];
        }

        return [];
    }

    /**
     * Fetch complete work data from OpenLibrary
     */
    protected function fetchWorkData(array $bookData): ?array
    {
        // Get the work key from the book data
        $workKey = null;
        if (isset($bookData['works']) && count($bookData['works']) > 0) {
            $workKey = $bookData['works'][0]['key'];
        }

        if (!$workKey) {
            return $bookData;
        }

        // Fetch work details
        $workResponse = Http::get("{$this->baseUrl}{$workKey}.json");
        
        if ($workResponse->successful()) {
            $workData = $workResponse->json();
            
            // Fetch author details
            if (isset($workData['authors']) && count($workData['authors']) > 0) {
                $authorKey = $workData['authors'][0]['author']['key'];
                $authorResponse = Http::get("{$this->baseUrl}{$authorKey}.json");
                
                if ($authorResponse->successful()) {
                    $workData['author_details'] = $authorResponse->json();
                }
            }

            // Merge book and work data
            return array_merge($bookData, ['work_data' => $workData]);
        }

        return $bookData;
    }

    /**
     * Import a book from OpenLibrary by ISBN or work ID
     */
    public function importBook(string $identifier, string $type = 'isbn'): ?Book
    {
        $data = null;

        if ($type === 'isbn') {
            $data = $this->searchByIsbn($identifier);
        } elseif ($type === 'work') {
            $response = Http::get("{$this->baseUrl}/works/{$identifier}.json");
            if ($response->successful()) {
                $data = ['work_data' => $response->json()];
            }
        }

        if (!$data) {
            return null;
        }

        return $this->mapAndCreateBook($data);
    }

    /**
     * Map OpenLibrary data to our database schema and create book
     */
    protected function mapAndCreateBook(array $data): Book
    {
        $workData = $data['work_data'] ?? [];
        
        // Extract title
        $title = $workData['title'] ?? $data['title'] ?? 'Unknown Title';

        // Extract and create/find author
        $authorName = 'Unknown Author';
        if (isset($workData['author_details']['name'])) {
            $authorName = $workData['author_details']['name'];
        } elseif (isset($data['authors']) && count($data['authors']) > 0) {
            $authorName = $data['authors'][0]['name'] ?? 'Unknown Author';
        }

        $author = Author::firstOrCreate(
            ['name' => $authorName],
            ['bio' => $workData['author_details']['bio']['value'] ?? null]
        );

        // Extract description
        $description = null;
        if (isset($workData['description'])) {
            $description = is_array($workData['description']) 
                ? ($workData['description']['value'] ?? null) 
                : $workData['description'];
        }

        // Extract cover image
        $coverImage = null;
        if (isset($data['covers']) && count($data['covers']) > 0) {
            $coverImage = "https://covers.openlibrary.org/b/id/{$data['covers'][0]}-L.jpg";
        } elseif (isset($workData['covers']) && count($workData['covers']) > 0) {
            $coverImage = "https://covers.openlibrary.org/b/id/{$workData['covers'][0]}-L.jpg";
        }

        // Extract ISBN
        $isbn = null;
        if (isset($data['isbn_13']) && count($data['isbn_13']) > 0) {
            $isbn = $data['isbn_13'][0];
        } elseif (isset($data['isbn_10']) && count($data['isbn_10']) > 0) {
            $isbn = $data['isbn_10'][0];
        }

        // Extract publisher and publish date
        $publisher = $data['publishers'][0] ?? null;
        $publishedDate = $data['publish_date'] ?? null;

        // Extract OpenLibrary work ID
        $openLibraryId = null;
        if (isset($workData['key'])) {
            $openLibraryId = str_replace('/works/', '', $workData['key']);
        }

        // Create or update book
        $book = Book::updateOrCreate(
            ['openlibrary_id' => $openLibraryId],
            [
                'title' => $title,
                'author_id' => $author->id,
                'description' => $description,
                'cover_image' => $coverImage,
                'isbn' => $isbn,
                'publisher' => $publisher,
                'published_date' => $this->parseDate($publishedDate),
                'price' => 0, // Default price, admin can update
                'is_published' => false, // Admin needs to review and publish
            ]
        );

        // Extract and attach subjects as genres
        if (isset($workData['subjects'])) {
            $genres = [];
            $subjects = array_slice($workData['subjects'], 0, 5); // Limit to 5 genres
            
            foreach ($subjects as $subject) {
                $genre = Genre::firstOrCreate(
                    ['slug' => Str::slug($subject)],
                    ['name' => $subject]
                );
                $genres[] = $genre->id;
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
