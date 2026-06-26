<?php

namespace App\Http\Controllers;
use App\PaymentService;

use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function pay(Request $request, PaymentService $paymentService){
        $result = $paymentService->processPayment($request->payment_type, $request->amount);
        return response()->json([
            'success' => true,
            'result' => $result,
        ]);
    }
}
