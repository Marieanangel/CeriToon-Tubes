<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentController; // Added this line
use App\Livewire\ChapterReader;
use App\Livewire\Home;
use App\Livewire\BookDetail;
use App\Livewire\ChapterPreview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Livewire\MyCollection;


Route::get('/', Home::class)->name('home');
Route::get('/book/{id}', BookDetail::class)->name('book.detail');
Route::get('/book/{bookId}/chapter/{chapterId}', ChapterPreview::class)->name('chapter.preview');

Route::middleware(['auth'])->group(function () {
    Route::get('/my-collection', MyCollection::class)->name('my-collection');
    Route::get('/wishlist', App\Livewire\Wishlist::class)->name('wishlist');
    
    Route::get('/checkout/{bookId}', [CheckoutController::class, 'checkout'])->name('checkout');
    Route::get('/payment/success', [CheckoutController::class, 'success'])->name('payment.success');
    Route::get('/payment/failed', [CheckoutController::class, 'failed'])->name('payment.failed');
    
    Route::get('/read/{bookId}/{chapterId}', ChapterReader::class)->name('book.read');
    
    Route::view('profile', 'profile')->name('profile.edit');
});

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Google Login
Route::get('/auth/google', [App\Http\Controllers\Auth\SocialiteController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/callback', [App\Http\Controllers\Auth\SocialiteController::class, 'callback']);

require __DIR__.'/auth.php';

Route::post('/github/webhook', function (Request $request) {
    Log::info('WEBHOOK MASUK');
    return response('OK', 200);
});

