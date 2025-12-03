<?php

use Illuminate\Support\Facades\Route;

use App\Livewire\Home;
use App\Livewire\BookDetail;
use App\Livewire\ChapterPreview;

Route::get('/', Home::class)->name('home');
Route::get('/book/{id}', BookDetail::class)->name('book.detail');
Route::get('/book/{bookId}/chapter/{chapterId}', ChapterPreview::class)->name('chapter.preview');
