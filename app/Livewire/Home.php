<?php

namespace App\Livewire;

use Livewire\Component;

class Home extends Component
{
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
