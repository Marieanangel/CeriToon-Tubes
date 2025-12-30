<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\MidtransService;

class PaymentController extends Controller
{
    public function notification(Request $request)
    {
        try {
            $notificationBody = json_decode($request->getContent());
            
            $midtransService = new MidtransService();
            $transaction = $midtransService->handleNotification($notificationBody);
            
            return response()->json([
                'status' => 'success',
                'message' => 'Transaction updated',
                'transaction' => $transaction
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
