<?php

namespace App\Livewire;

use Livewire\Component;

class ChapterReader extends Component
{
    public $book;
    public $chapter;

    public function mount($bookId, $chapterId)
    {
        $this->book = \App\Models\Book::with('author')->findOrFail($bookId);
        $this->chapter = \App\Models\Chapter::where('book_id', $bookId)
            ->where('id', $chapterId)
            ->firstOrFail();

        // Check if user has access (purchased the book)
        if (!auth()->user()->hasAccessToBook($bookId)) {
            abort(403, 'You need to purchase this book to read it.');
        }
    }

    public function render()
    {
        return view('livewire.chapter-reader');
    }
}
