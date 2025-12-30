<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\Book;
use App\Models\User;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class MidtransService
{
    public function __construct()
    {
        // Set Midtrans configuration
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    /**
     * Create transaction and generate Snap token
     */
    public function createTransaction(User $user, Book $book)
    {
        // Generate unique order ID
        $orderId = 'BOOK-' . $book->id . '-USER-' . $user->id . '-' . time();

        // Create transaction record
        $transaction = Transaction::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'order_id' => $orderId,
            'gross_amount' => $book->price,
            'status' => 'pending',
        ]);

        // Prepare Midtrans transaction params
        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) $book->price,
            ],
            'item_details' => [
                [
                    'id' => $book->id,
                    'price' => (int) $book->price,
                    'quantity' => 1,
                    'name' => $book->title,
                ]
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'email' => $user->email,
            ],
        ];

        try {
            // Get Snap token
            $snapToken = Snap::getSnapToken($params);
            
            // Update transaction with snap token
            $transaction->update(['snap_token' => $snapToken]);
            
            return $transaction;
        } catch (\Exception $e) {
            // Delete transaction if failed to get snap token
            $transaction->delete();
            throw $e;
        }
    }

    /**
     * Handle Midtrans notification/webhook
     */
    public function handleNotification($notificationData)
    {
        $notification = new Notification();
        
        $orderId = $notification->order_id;
        $transactionStatus = $notification->transaction_status;
        $fraudStatus = $notification->fraud_status ?? null;
        $paymentType = $notification->payment_type;
        
        $transaction = $this->updateTransactionStatus($orderId, $transactionStatus, $fraudStatus, $paymentType, $notificationData);

        return $transaction;
    }

    /**
     * Manual status update from Order ID (for localhost/fallback)
     */
    public function updateStatus($orderId)
    {
        $status = \Midtrans\Transaction::status($orderId);
        
        $transactionStatus = $status->transaction_status;
        $fraudStatus = $status->fraud_status ?? null;
        $paymentType = $status->payment_type;
        
        return $this->updateTransactionStatus($orderId, $transactionStatus, $fraudStatus, $paymentType, $status);
    }

    private function updateTransactionStatus($orderId, $transactionStatus, $fraudStatus, $paymentType, $responseData)
    {
        $transaction = Transaction::where('order_id', $orderId)->first();
        
        if (!$transaction) {
            throw new \Exception('Transaction not found for order ID: ' . $orderId);
        }

        $status = 'pending';
        
        if ($transactionStatus == 'capture') {
            $status = ($fraudStatus == 'accept') ? 'settlement' : 'pending';
        } elseif ($transactionStatus == 'settlement') {
            $status = 'settlement';
        } elseif ($transactionStatus == 'pending') {
            $status = 'pending';
        } elseif (in_array($transactionStatus, ['deny', 'cancel', 'expire'])) {
            $status = $transactionStatus;
        } elseif ($transactionStatus == 'refund' || $transactionStatus == 'partial_refund') {
            $status = 'failed';
        }

        $transaction->update([
            'status' => $status,
            'payment_type' => $paymentType,
            'transaction_time' => now(),
            'midtrans_response' => json_encode($responseData),
        ]);

        return $transaction;
    }

    /**
     * Verify Midtrans signature
     */
    public function verifySignature($notification)
    {
        $orderId = $notification->order_id;
        $statusCode = $notification->status_code;
        $grossAmount = $notification->gross_amount;
        $serverKey = config('midtrans.server_key');

        $signatureKey = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        
        return $signatureKey === $notification->signature_key;
    }
}
