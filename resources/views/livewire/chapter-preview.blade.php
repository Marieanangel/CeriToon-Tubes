<div class="py-12 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Chapter Header -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">
                        Chapter {{ $chapter->chapter_number }}: {{ $chapter->title }}
                    </h1>
                    <p class="text-gray-600">
                        <a href="{{ route('book.detail', $book->id) }}" class="text-indigo-600 hover:underline">
                            {{ $book->title }}
                        </a> 
                        by {{ $book->author->name }}
                    </p>
                </div>
                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">
                    Free Preview
                </span>
            </div>
        </div>

        <!-- Chapter Content -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-6">
            <div class="prose prose-lg max-w-none">
                {!! $chapter->content !!}
            </div>
        </div>

        <!-- Chapter Navigation -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">


                <div>
                    @if($previousChapter)
                        <a href="{{ route('chapter.preview', [$book->id, $previousChapter->id]) }}" 
                           class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-medium">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                            Previous Chapter
                        </a>
                    @else
                        <span class="text-gray-400">First Chapter</span>
                    @endif
                </div>

                <a href="{{ route('book.detail', $book->id) }}" 
                   class="text-gray-600 hover:text-gray-900 font-medium">
                    Back to Book
                </a>

                <div>
                    @if($nextChapter)
                        <a href="{{ route('chapter.preview', [$book->id, $nextChapter->id]) }}" 
                           class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-medium">
                            Next Chapter
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    @else
                        <div class="text-center">
                            <p class="text-gray-600 mb-2">End of free preview</p>
                            
                            @if($book->isFree())
                                <a href="{{ route('book.detail', $book->id) }}" class="inline-block bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg transition-colors">
                                    Read Full Book
                                </a>
                            @else
                                <a href="{{ route('checkout', $book->id) }}" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg transition-colors">
                                    Buy Full Book
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll to Bottom Button -->
    <button 
        onclick="window.scrollTo({ top: document.body.scrollHeight, behavior: 'smooth' })"
        class="fixed bottom-8 right-8 bg-indigo-600 hover:bg-indigo-700 text-white p-3 rounded-full shadow-lg transition-colors duration-200 z-50"
        title="Scroll to Bottom">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
        </svg>
    </button>
</div>
