<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Book;
use App\Models\Chapter;

class ChapterReader extends Component
{
    public $book;
    public $chapter;
    public $nextChapter;
    public $prevChapter;

    public function mount($bookId, $chapterId)
    {
        $this->book = Book::findOrFail($bookId);
        $this->chapter = Chapter::where('book_id', $bookId)->findOrFail($chapterId);

        // Check access
        if (!$this->chapter->is_preview) {
             $user = auth()->user();
             if (!$user || !$user->hasAccessToBook($bookId)) {
                 return redirect()->route('book.detail', $bookId);
             }
        }
        
        // Record reading progress if logged in
        if (auth()->check()) {
            $user = auth()->user();
            
            // Mark chapter as read
            \App\Models\ChapterRead::firstOrCreate([
                'user_id' => $user->id,
                'chapter_id' => $chapterId
            ]);
            
            // Update last read progress
            \App\Models\ReadingProgress::updateOrCreate(
                ['user_id' => $user->id, 'book_id' => $bookId],
                ['last_read_chapter_id' => $chapterId]
            );
        }

        $this->nextChapter = Chapter::where('book_id', $bookId)
            ->where('chapter_number', '>', $this->chapter->chapter_number)
            ->orderBy('chapter_number')
            ->first();
            
        $this->prevChapter = Chapter::where('book_id', $bookId)
            ->where('chapter_number', '<', $this->chapter->chapter_number)
            ->orderBy('chapter_number', 'desc')
            ->first();
    }

    public function render()
    {
        return view('livewire.chapter-reader');
    }
}
