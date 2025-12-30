<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;

class Wishlist extends Component
{
    public function render()
    {
        $books = auth()->user()->wishlistedBooks()->with(['author'])->get();
        
        return view('livewire.wishlist', [
            'books' => $books
        ]);
    }
}
