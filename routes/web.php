<?php

use Illuminate\Support\Facades\Route;

use App\Livewire\Home;
use App\Livewire\BookDetail;
use App\Livewire\ChapterPreview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

Route::get('/', Home::class)->name('home');
Route::get('/book/{id}', BookDetail::class)->name('book.detail');
Route::get('/book/{bookId}/chapter/{chapterId}', ChapterPreview::class)->name('chapter.preview');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';

Route::post('/github/webhook', function (Request $request) {
    Log::info('WEBHOOK MASUK');
    return response('OK', 200);
});

