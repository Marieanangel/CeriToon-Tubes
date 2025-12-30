<?php

namespace App\Livewire;

use Livewire\Component;

class Home extends Component
{
    public $purchasedBookIds = [];

    public function mount()
    {
        if (auth()->check()) {
            $this->purchasedBookIds = auth()->user()
                ->transactions()
                ->where('status', 'settlement')
                ->pluck('book_id')
                ->toArray();
        }
    }

    public function render()
    {
        $books = \App\Models\Book::with(['author', 'genres'])
            ->where('is_published', true)
            ->latest()
            ->get();
            
        return view('livewire.home', [
            'books' => $books
        ]);
    }
}
