<?php

namespace App\Livewire;

use Livewire\Component;

class MyCollection extends Component
{
    public function render()
    {
        $bookIds = auth()->user()
            ->transactions()
            ->where('status', 'settlement')
            ->pluck('book_id')
            ->unique();
            
        $books = \App\Models\Book::whereIn('id', $bookIds)
            ->with(['author', 'genres', 'readingProgress' => function($query) {
                $query->where('user_id', auth()->id())->with('lastReadChapter');
            }])
            ->withCount(['chapters', 'chapters as read_chapters_count' => function ($query) {
                $query->whereHas('chapterReads', function ($q) {
                    $q->where('user_id', auth()->id());
                });
            }])
            ->latest()
            ->get();

        return view('livewire.my-collection', [
            'books' => $books
        ]);
    }
}
