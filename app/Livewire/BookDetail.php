<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Book;

class BookDetail extends Component
{
    public Book $book;
    
    public bool $isFree = false;
    public bool $isWishlisted = false;
    
    public function mount($id)
    {
        $this->book = Book::with(['author', 'genres', 'previewChapters', 'chapters'])
            ->findOrFail($id);
            
        $this->isFree = $this->book->isFree();

        if (auth()->check()) {
            $this->isWishlisted = $this->book->wishlists()
                ->where('user_id', auth()->id())
                ->exists();
        }
    }
    
    public function toggleWishlist()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if ($this->isWishlisted) {
            $this->book->wishlists()->where('user_id', auth()->id())->delete();
            $this->isWishlisted = false;
        } else {
            \App\Models\Wishlist::create([
                'user_id' => auth()->id(),
                'book_id' => $this->book->id,
            ]);
            $this->isWishlisted = true;
        }
    }
    
    public function startReading()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // If book is free and user doesn't have it, add to collection
        if ($this->isFree && !$user->hasAccessToBook($this->book->id)) {
            \App\Models\Transaction::create([
                'user_id' => $user->id,
                'book_id' => $this->book->id,
                'order_id' => 'FREE-' . \Illuminate\Support\Str::upper(\Illuminate\Support\Str::random(10)) . '-' . time(),
                'gross_amount' => 0,
                'status' => 'settlement',
                'payment_type' => 'free',
                'transaction_time' => now(),
            ]);
        }

        // Redirect to first chapter
        $firstChapter = $this->book->chapters->sortBy('chapter_number')->first();
        
        if ($firstChapter) {
            return redirect()->route('book.read', ['bookId' => $this->book->id, 'chapterId' => $firstChapter->id]);
        }
        
        // Fallback if no chapters
        \Filament\Notifications\Notification::make()
            ->title('Error')
            ->body('This book has no chapters to read yet.')
            ->danger()
            ->send();
            
        return null;
    }

    public function render()
    {
        return view('livewire.book-detail');
    }
}
