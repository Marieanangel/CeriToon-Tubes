<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Book;
use App\Models\Chapter;

class ChapterPreview extends Component
{
    public Book $book;
    public Chapter $chapter;
    
    public ?Chapter $previousChapter = null;
    public ?Chapter $nextChapter = null;

    public function mount($bookId, $chapterId)
    {
        $this->book = Book::with('author')->findOrFail($bookId);
        $this->chapter = Chapter::where('book_id', $bookId)
            ->where('id', $chapterId)
            ->where('is_preview', true)
            ->firstOrFail();
            
        $this->previousChapter = Chapter::where('book_id', $bookId)
            ->where('chapter_number', '<', $this->chapter->chapter_number)
            ->where('is_preview', true)
            ->orderBy('chapter_number', 'desc')
            ->first();
            
        $this->nextChapter = Chapter::where('book_id', $bookId)
            ->where('chapter_number', '>', $this->chapter->chapter_number)
            ->where('is_preview', true)
            ->orderBy('chapter_number', 'asc')
            ->first();
    }
    
    public function render()
    {
        return view('livewire.chapter-preview');
    }
}
