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
            dd($e->getMessage());
            // return redirect()->back()
            //    ->with('error', 'Failed to create transaction: ' . $e->getMessage());
        }
    }

    public function success(\Illuminate\Http\Request $request)
    {
        $transactionStatus = 'pending';
        
        if ($request->has('order_id')) {
            try {
                $midtransService = new \App\Services\MidtransService();
                $transaction = $midtransService->updateStatus($request->order_id);
                $transactionStatus = $transaction->status;
            } catch (\Exception $e) {
                // Ignore error on checking status, just show default page or log it
                \Illuminate\Support\Facades\Log::error('Failed to update status on success page: ' . $e->getMessage());
            }
        }
        
        return view('payment.success', ['status' => $transactionStatus]);
    }

    public function failed(\Illuminate\Http\Request $request)
    {
        if ($request->has('order_id')) {
            try {
                $midtransService = new \App\Services\MidtransService();
                $midtransService->updateStatus($request->order_id);
            } catch (\Exception $e) {
                // Ignore
            }
        }
        return view('payment.failed');
    }
}
