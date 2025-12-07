<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request)
    {
        try {
            $midtransService = new \App\Services\MidtransService();
            $transaction = $midtransService->handleNotification($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Notification processed',
                'data' => [
                    'order_id' => $transaction->order_id,
                    'status' => $transaction->status,
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Midtrans webhook error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
