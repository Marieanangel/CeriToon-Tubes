<?php

namespace App\Services;

use App\Models\Author;
use App\Models\Book;
use App\Models\Chapter;
use App\Models\Genre;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class GutenbergService
{
    protected $baseUrl = 'https://project-gutenberg-free-books-api1.p.rapidapi.com';
    protected $apiKey;
    protected $apiHost;

    public function __construct()
    {
        // Ideally these should be in config/services.php
        $this->apiKey = '45debf0dc6mshb778250ddb6188bp118d5fjsn4759a653e593';
        $this->apiHost = 'project-gutenberg-free-books-api1.p.rapidapi.com';
    }

    /**
     * Search books by query (title, author, etc.)
     */
    public function search(string $query): array
    {
        $response = Http::withHeaders([
            'X-RapidAPI-Key' => $this->apiKey,
            'X-RapidAPI-Host' => $this->apiHost,
        ])->get("{$this->baseUrl}/books", [
            'q' => $query
        ]);

        if ($response->successful()) {
            return $response->json()['results'] ?? [];
        }

        return [];
    }

    /**
     * Import a book by Gutenberg ID
     */
    public function import(int $id): ?Book
    {
        // 1. Fetch Book Details
        $response = Http::withHeaders([
            'X-RapidAPI-Key' => $this->apiKey,
            'X-RapidAPI-Host' => $this->apiHost,
        ])->get("{$this->baseUrl}/books/{$id}");

        if (!$response->successful()) {
            return null;
        }

        // The API returns the book object directly or inside results depending on endpoint
        // Based on user provided curl for /books/84 it likely returns the object directly
        // But standard Gutendex returns { count: 1, results: [...] } for search
        // User provided /books/84 output looked like a single object? No, likely just the object.
        // Let's assume it returns the object keys directly like { id: 84, ... }
        $data = $response->json();
        
        // Handling potential wrapper
        if (isset($data['results']) && count($data['results']) > 0) {
            $data = $data['results'][0];
        }

        return $this->createBookFromData($data);
    }

    protected function createBookFromData(array $data): Book
    {
        // 2. Extract Data
        $title = $data['title'] ?? 'Unknown Title';
        
        // Authors
        $authorName = 'Unknown Author';
        if (isset($data['authors']) && count($data['authors']) > 0) {
            $authorName = $data['authors'][0]['name'];
        }
        
        $author = Author::firstOrCreate(['name' => $authorName]);

        // Cover
        $coverImage = null;
        // Cover
        $coverImage = null;
        if (isset($data['formats']['image/jpeg'])) {
            $coverImage = $data['formats']['image/jpeg'];
        } elseif (isset($data['formats']['image/png'])) {
            $coverImage = $data['formats']['image/png'];
        }
        
        // Fallback: Construct standard Gutenberg cover URL if not found in formats
        if (!$coverImage && isset($data['id'])) {
            $coverImage = "https://www.gutenberg.org/cache/epub/{$data['id']}/pg{$data['id']}.cover.medium.jpg";
        }

        // Genres (Bookshelves/Subjects)
        $genres = [];
        $subjects = array_merge($data['subjects'] ?? [], $data['bookshelves'] ?? []);
        // Clean subjects (remove 'Category:', etc)
        $cleanSubjects = [];
        foreach ($subjects as $subject) {
            $subject = str_replace('Category:', '', $subject);
            $subject = trim($subject);
            if (!empty($subject)) {
                $cleanSubjects[] = $subject;
            }
        }
        
        // Create Book
        $book = Book::updateOrCreate(
            ['gutenberg_id' => $data['id']],
            [
                'title' => $title,
                'author_id' => $author->id,
                'cover_image' => $coverImage,
                'is_published' => false,
                'price' => 0,
                'description' => $title . ' by ' . $authorName . '. Imported from Project Gutenberg.',
            ]
        );

        // Attach Genres
        foreach (array_slice($cleanSubjects, 0, 5) as $subject) {
            $genre = Genre::firstOrCreate(
                ['slug' => Str::slug($subject)],
                ['name' => $subject]
            );
            $genres[] = $genre->id;
        }
        $book->genres()->sync($genres);

        // 3. Download and Parse Content
        if (isset($data['formats']['text/plain; charset=us-ascii'])) {
            $textUrl = $data['formats']['text/plain; charset=us-ascii'];
            $this->downloadAndParseChapters($book, $textUrl);
        } elseif (isset($data['formats']['text/plain'])) {
             $textUrl = $data['formats']['text/plain'];
             $this->downloadAndParseChapters($book, $textUrl);
        }

        return $book;
    }

    protected function downloadAndParseChapters(Book $book, string $url)
    {
        $content = Http::get($url)->body();
        
        // Remove Project Gutenberg Header/Footer if possible
        // Simple heuristic: content between *** START OF... *** and *** END OF... ***
        if (preg_match('/\*\*\* START OF (?:THE)? PROJECT GUTENBERG EBOOK .*? \*\*\*(.*)\*\*\* END OF (?:THE)? PROJECT GUTENBERG EBOOK/s', $content, $matches)) {
            $content = $matches[1];
        }

        // Split by Chapters
        // Looking for "Chapter 1", "CHAPTER I", "Book 1", etc.
        // We capture the delimiter to use as title
        $parts = preg_split('/((?:^|\n)\s*(?:CHAPTER|Chapter|BOOK|Book|PART|Part)\s+(?:[IVXLCDM]+|\d+|One|Two|Three|Four).{0,50})(?:\r?\n)/', $content, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
        
        // If split failed or only one part, save as single chapter
        if (count($parts) < 2) {
            // Check if it's just really short or regex failed.
            // Create one chapter
            Chapter::updateOrCreate(
                ['book_id' => $book->id, 'chapter_number' => 1],
                [
                    'title' => 'Full Text',
                    'content' => trim($content),
                    'is_preview' => true,
                ]
            );
            return;
        }

        // Process parts
        // preg_split with DELIM_CAPTURE returns: [Content before fields, Delimiter 1, Content 1, Delimiter 2, Content 2...]
        // The first part might be preamble
        
        $chapterCount = 1;
        $currentTitle = "Introduction";
        $currentContent = "";

        // Iterate through parts
        for ($i = 0; $i < count($parts); $i++) {
            $part = $parts[$i];
            
            // Check if this part is a header (Delimiter)
            if (preg_match('/^\s*(?:CHAPTER|Chapter|BOOK|Book|PART|Part)\s+(?:[IVXLCDM]+|\d+|One|Two)/', $part)) {
                
                // Save previous chapter if content exists
                if (!empty(trim($currentContent))) {
                     Chapter::updateOrCreate(
                        ['book_id' => $book->id, 'chapter_number' => $chapterCount],
                        [
                            'title' => trim($currentTitle),
                            'content' => trim($currentContent),
                            'is_preview' => $chapterCount <= 3, // First 3 chapters are preview
                        ]
                    );
                    $chapterCount++;
                }
                
                // Start new chapter
                $currentTitle = trim($part);
                $currentContent = "";
            } else {
                // Append content
                $currentContent .= $part;
            }
        }
        
        // Save last chapter
        if (!empty(trim($currentContent))) {
             Chapter::updateOrCreate(
                ['book_id' => $book->id, 'chapter_number' => $chapterCount],
                [
                    'title' => trim($currentTitle),
                    'content' => trim($currentContent),
                    'is_preview' => $chapterCount <= 3,
                ]
            );
        }
    }
}
