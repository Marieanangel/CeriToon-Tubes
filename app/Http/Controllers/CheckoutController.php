<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function checkout($bookId)
    {
        $user = auth()->user();
        $book = \App\Models\Book::findOrFail($bookId);

        // Check if user already owns the book
        if ($user->hasAccessToBook($bookId)) {
            return redirect()->route('my-collection')
                ->with('info', 'You already own this book!');
        }

        try {
            $midtransService = new \App\Services\MidtransService();
            $transaction = $midtransService->createTransaction($user, $book);

            return view('checkout', [
                'book' => $book,
                'transaction' => $transaction,
                'snapToken' => $transaction->snap_token,
                'clientKey' => config('midtrans.client_key'),
            ]);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to create transaction: ' . $e->getMessage());
        }
    }

    public function success()
    {
        return view('payment.success');
    }

    public function failed()
    {
        return view('payment.failed');
    }
}
