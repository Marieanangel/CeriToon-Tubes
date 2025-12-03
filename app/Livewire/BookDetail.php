<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Book;

class BookDetail extends Component
{
    public Book $book;
    
    public function mount($id)
    {
        $this->book = Book::with(['author', 'genres', 'previewChapters'])
            ->findOrFail($id);
    }
    
    public function render()
    {
        return view('livewire.book-detail');
    }
}
