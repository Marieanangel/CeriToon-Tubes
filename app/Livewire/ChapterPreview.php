<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Book;
use App\Models\Chapter;

class ChapterPreview extends Component
{
    public Book $book;
    public Chapter $chapter;
    
    public function mount($bookId, $chapterId)
    {
        $this->book = Book::with('author')->findOrFail($bookId);
        $this->chapter = Chapter::where('book_id', $bookId)
            ->where('id', $chapterId)
            ->where('is_preview', true)
            ->firstOrFail();
    }
    
    public function render()
    {
        return view('livewire.chapter-preview');
    }
}
