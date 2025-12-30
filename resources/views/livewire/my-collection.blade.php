<div class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">My Collection</h1>
            <p class="text-gray-600 mt-2">All books you've purchased</p>
        </div>

        @if($books->count() > 0)
            <!-- Books Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($books as $book)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
                        <!-- Book Cover -->
                        <div class="aspect-[3/4] bg-gray-200">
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
                        <div class="p-4">
                            <h3 class="font-bold text-lg text-gray-900 mb-1 line-clamp-2">{{ $book->title }}</h3>
                            <p class="text-sm text-gray-600 mb-3">{{ $book->author->name }}</p>
                            
                            @php
                                $percent = $book->chapters_count > 0 ? ($book->read_chapters_count / $book->chapters_count) * 100 : 0;
                            @endphp
                            
                            <!-- Progress Bar -->
                            <div class="mb-4">
                                <div class="flex justify-between text-xs text-gray-500 mb-1">
                                    <span>Progress</span>
                                    <span>{{ round($percent) }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-indigo-600 h-2 rounded-full transition-all duration-300" style="width: {{ $percent }}%"></div>
                                </div>
                            </div>
                            
                            @php
                                $progress = $book->readingProgress->first();
                            @endphp

                            @if($progress && $progress->lastReadChapter)
                                <div class="mb-3 text-xs text-indigo-600 font-medium">
                                    Last Read: Chapter {{ $progress->lastReadChapter->chapter_number }}
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <a href="{{ route('book.read', [$book->id, $progress->last_read_chapter_id]) }}" 
                                       class="block w-full bg-indigo-600 hover:bg-indigo-700 text-white text-center font-bold py-2 px-2 rounded-lg transition-colors text-sm">
                                        Continue
                                    </a>
                                    <a href="{{ route('book.detail', $book->id) }}" 
                                       class="block w-full border border-indigo-600 text-indigo-600 hover:bg-indigo-50 text-center font-bold py-2 px-2 rounded-lg transition-colors text-sm">
                                        Chapters
                                    </a>
                                </div>
                            @else
                                <a href="{{ route('book.detail', $book->id) }}" 
                                   class="block w-full bg-indigo-600 hover:bg-indigo-700 text-white text-center font-bold py-2 px-4 rounded-lg transition-colors">
                                    View Chapters
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-lg shadow-md p-12 text-center">
                <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <h3 class="mt-4 text-lg font-medium text-gray-900">No books yet</h3>
                <p class="mt-2 text-gray-500">Start building your collection by purchasing books</p>
                <a href="{{ route('home') }}" class="mt-6 inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg transition-colors">
                    Browse Books
                </a>
            </div>
        @endif
    </div>
</div>
