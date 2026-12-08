<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MpesaController extends Controller
{
    // POST /api/mpesa/initiate
    public function initiate(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'msisdn' => 'required|string',
            'reference' => 'required|string',
        ]);

        $apiKey = config('services.hashback.api_key');
        $accountId = config('services.hashback.account_id');

        if (! is_string($apiKey) || $apiKey === '' || ! is_string($accountId) || $accountId === '') {
            return response()->json([
                'success' => false,
                'message' => 'M-Pesa is not configured.',
            ], 503);
        }

        $payload = [
            'api_key' => $apiKey,
            'account_id' => $accountId,
            'amount' => $validated['amount'],
            'msisdn' => $validated['msisdn'],
            'reference' => $validated['reference'],
        ];

        try {
            $response = Http::post('https://api.hashback.co.ke/initiatestk', $payload);

            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Failed to initiate payment.',
            ], 500);
        }
    }

    // POST /api/mpesa/callback
    public function callback(Request $request)
    {
        // Placeholder: implement the provider callback and ledger update before going live.
        return response()->json(['message' => 'M-Pesa callback is not implemented.'], 501);
    }
}
