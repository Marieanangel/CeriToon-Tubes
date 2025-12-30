<div class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Hero Section -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Welcome to CeriToon</h1>
            <p class="text-xl text-gray-600">Discover your next favorite digital novel</p>
        </div>

        <!-- Books Grid -->
        @if($books->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($books as $book)
                    <a href="{{ route('book.detail', $book->id) }}" 
                       class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 flex flex-col h-full">
                        <!-- Book Cover -->
                        <div class="h-96 bg-gray-200 relative shrink-0 overflow-hidden">
                            @auth
                                @if(!in_array($book->id, $purchasedBookIds))
                                    <button wire:click.prevent.stop="toggleWishlist({{ $book->id }})"
                                            class="absolute top-2 left-2 p-1.5 rounded-full shadow-md z-10 bg-white/90 hover:bg-white transition-colors">
                                        <svg class="w-5 h-5 {{ in_array($book->id, $wishlistedBookIds) ? 'text-red-500 fill-current' : 'text-gray-400' }}" 
                                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                    </button>
                                @endif
                            @endauth

                            @if(in_array($book->id, $purchasedBookIds))
                                <div class="absolute top-2 right-2 bg-green-500 text-white text-[10px] font-bold px-2 py-1 rounded-full shadow-md z-10">
                                    Purchased
                                </div>
                            @endif
                            @if($book->cover_image)
                                <img src="{{ Str::startsWith($book->cover_image, ['http://', 'https://']) ? $book->cover_image : Storage::url($book->cover_image) }}" 
                                     alt="{{ $book->title }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                    <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Book Info -->
                        <div class="p-4 flex flex-col flex-grow">
                            <h3 class="font-bold text-lg text-gray-900 mb-1 line-clamp-2 h-14 overflow-hidden">{{ $book->title }}</h3>
                            <p class="text-sm text-gray-600 mb-2">{{ $book->author->name }}</p>
                            
                            <!-- Genres -->
                            @if($book->genres->count() > 0)
                                <div class="flex flex-wrap gap-1 mb-2">
                                    @foreach($book->genres->take(2) as $genre)
                                        <span class="text-xs bg-indigo-100 text-indigo-800 px-2 py-1 rounded">
                                            {{ $genre->name }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                            
                            <!-- Price -->
                            <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-50">
                                <span class="text-lg font-bold text-indigo-600">
                                    @if($book->isFree())
                                        Free
                                    @else
                                        Rp {{ number_format($book->price, 0, ',', '.') }}
                                    @endif
                                </span>
                                <span class="text-sm text-gray-500">
                                    {{ $book->chapters()->where('is_preview', true)->count() }} preview
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <h3 class="mt-4 text-lg font-medium text-gray-900">No books available</h3>
                <p class="mt-2 text-gray-500">Check back later for new releases.</p>
            </div>
        @endif
    </div>
</div>
