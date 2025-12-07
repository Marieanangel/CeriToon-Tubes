<?php

namespace App\Livewire;

use Livewire\Component;

class MyCollection extends Component
{
    public function render()
    {
        $purchasedBooks = auth()->user()
            ->transactions()
            ->where('status', 'settlement')
            ->with('book.author', 'book.genres')
            ->latest()
            ->get()
            ->pluck('book')
            ->unique('id');

        return view('livewire.my-collection', [
            'books' => $purchasedBooks
        ]);
    }
}
