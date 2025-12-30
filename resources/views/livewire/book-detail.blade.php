<div class="py-12 bg-gray-50">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="md:flex">
                <!-- Book Cover -->
                <div class="md:w-1/3 bg-gray-200 relative">
                    @auth
                        @if(auth()->user()->hasAccessToBook($book->id))
                            <div class="absolute top-4 right-4 bg-green-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-md z-10">
                                Purchased
                            </div>
                        @endif
                    @endauth
                    @if($book->cover_image)
                        <img src="{{ Str::startsWith($book->cover_image, ['http://', 'https://']) ? $book->cover_image : Storage::url($book->cover_image) }}" 
                             alt="{{ $book->title }}"
                             class="w-full h-full object-cover">
                    @else
                        <div class="flex items-center justify-center h-96 text-gray-400">
                            <svg class="w-32 h-32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                    @endif
                </div>

                <!-- Book Details -->
                <div class="md:w-2/3 p-8">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $book->title }}</h1>
                    <p class="text-xl text-gray-600 mb-4">by {{ $book->author->name }}</p>
                    
                    <!-- Genres -->
                    <div class="flex flex-wrap gap-2 mb-4">
                        @foreach($book->genres as $genre)
                            <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm">
                                {{ $genre->name }}
                            </span>
                        @endforeach
                    </div>
                    
                    <!-- Description -->
                    <div class="mb-6">
                        <h2 class="text-lg font-semibold mb-2">Description</h2>
                        <p class="text-gray-700 leading-relaxed">{{ $book->description ?? 'No description available.' }}</p>
                    </div>
                    
                    <!-- Book Info -->
                    <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
                        @if($book->publisher)
                            <div>
                                <span class="text-gray-500">Publisher:</span>
                                <span class="font-medium">{{ $book->publisher }}</span>
                            </div>
                        @endif
                        @if($book->published_date)
                            <div>
                                <span class="text-gray-500">Published:</span>
                                <span class="font-medium">{{ $book->published_date->format('Y') }}</span>
                            </div>
                        @endif
                        @if($book->isbn)
                            <div>
                                <span class="text-gray-500">ISBN:</span>
                                <span class="font-medium">{{ $book->isbn }}</span>
                            </div>
                        @endif
                    </div>
                    
                    <!-- Price and Purchase -->
                    <div class="border-t pt-6">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <p class="text-sm text-gray-500">Price</p>
                                <p class="text-3xl font-bold text-indigo-600">
                                    @if($isFree)
                                        Free
                                    @else
                                        Rp {{ number_format($book->price, 0, ',', '.') }}
                                    @endif
                                </p>
                            </div>
                            <div class="flex items-center gap-3">
                                @auth
                                    @if($isFree || auth()->user()->hasAccessToBook($book->id))
                                        <button wire:click="startReading" 
                                                wire:loading.attr="disabled"
                                                type="button"
                                                class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-8 rounded-lg transition-colors flex items-center justify-center">
                                            <span wire:loading.remove wire:target="startReading">Read Now</span>
                                            <span wire:loading wire:target="startReading">Processing...</span>
                                        </button>
                                    @else
                                        <a href="{{ route('checkout', $book->id) }}" 
                                           class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-lg transition-colors">
                                            Buy Now
                                        </a>
                                        <button wire:click="toggleWishlist" 
                                                wire:loading.attr="disabled"
                                                class="p-3 rounded-lg border border-gray-300 hover:bg-gray-50 transition-colors {{ $isWishlisted ? 'text-red-500 bg-red-50 border-red-200' : 'text-gray-400 hover:text-red-500' }}"
                                                title="{{ $isWishlisted ? 'Remove from Wishlist' : 'Add to Wishlist' }}">
                                            <svg class="w-6 h-6" fill="{{ $isWishlisted ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                            </svg>
                                        </button>
                                    @endif
                                @else
                                    @if($isFree)
                                        <a href="{{ route('login') }}" 
                                           class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-8 rounded-lg transition-colors">
                                            Login to Read
                                        </a>
                                    @else
                                        <a href="{{ route('login') }}" 
                                           class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-lg transition-colors">
                                            Login to Buy
                                        </a>
                                    @endif
                                    <button wire:click="toggleWishlist" 
                                            wire:loading.attr="disabled"
                                            class="p-3 rounded-lg border border-gray-300 hover:bg-gray-50 transition-colors {{ $isWishlisted ? 'text-red-500 bg-red-50 border-red-200' : 'text-gray-400 hover:text-red-500' }}"
                                            title="Add to Wishlist">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                    </button>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Preview Chapters -->
        <!-- Chapters List -->
        @auth
            @if($isFree || auth()->user()->hasAccessToBook($book->id))
                <div class="mt-8 bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-2xl font-bold mb-4">Chapters</h2>
                    <div class="space-y-3">
                        @foreach($book->chapters->sortBy('chapter_number') as $chapter)
                            <a href="{{ route('book.read', [$book->id, $chapter->id]) }}" 
                               class="block p-4 border border-gray-200 rounded-lg hover:bg-indigo-50 transition-colors">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <p class="font-medium text-gray-900">
                                                Chapter {{ $chapter->chapter_number }}: {{ $chapter->title }}
                                            </p>
                                            @if(auth()->user()->hasReadChapter($chapter->id))
                                                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                            @endif
                                        </div>
                                    </div>
                                    <span class="text-indigo-600 font-medium">Read</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @else
                <!-- Preview Chapters -->
                @if($book->previewChapters->count() > 0)
                    <div class="mt-8 bg-white rounded-lg shadow-lg p-6">
                        <h2 class="text-2xl font-bold mb-4">Free Preview Chapters</h2>
                        <div class="space-y-3">
                            @foreach($book->previewChapters as $chapter)
                                <a href="{{ route('chapter.preview', [$book->id, $chapter->id]) }}" 
                                   class="block p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="font-medium text-gray-900">
                                                Chapter {{ $chapter->chapter_number }}: {{ $chapter->title }}
                                            </p>
                                            <p class="text-sm text-gray-500">Free Preview</p>
                                        </div>
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endif
        @else
            <!-- Guest View - Preview Only -->
            @if($book->previewChapters->count() > 0)
                <div class="mt-8 bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-2xl font-bold mb-4">Free Preview Chapters</h2>
                    <div class="space-y-3">
                        @foreach($book->previewChapters as $chapter)
                            <a href="{{ route('chapter.preview', [$book->id, $chapter->id]) }}" 
                               class="block p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-medium text-gray-900">
                                            Chapter {{ $chapter->chapter_number }}: {{ $chapter->title }}
                                        </p>
                                        <p class="text-sm text-gray-500">Free Preview</p>
                                    </div>
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        @endauth

        <!-- Back Button -->
        <div class="mt-6">
            <a href="{{ route('home') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
                ← Back to Browse
            </a>
        </div>
    </div>
</div>
