<?php

namespace App\Livewire;

use Livewire\Component;

class Home extends Component
{
    public $purchasedBookIds = [];
    public $wishlistedBookIds = [];

    public function mount()
    {
        if (auth()->check()) {
            $user = auth()->user();
            
            $this->purchasedBookIds = $user->transactions()
                ->where('status', 'settlement')
                ->pluck('book_id')
                ->toArray();
                
            $this->wishlistedBookIds = $user->wishlists()
                ->pluck('book_id')
                ->toArray();
        }
    }
    
    public function toggleWishlist($bookId)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        
        if (in_array($bookId, $this->wishlistedBookIds)) {
            $user->wishlists()->where('book_id', $bookId)->delete();
            $this->wishlistedBookIds = array_diff($this->wishlistedBookIds, [$bookId]);
        } else {
            \App\Models\Wishlist::create([
                'user_id' => $user->id,
                'book_id' => $bookId,
            ]);
            $this->wishlistedBookIds[] = $bookId;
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
