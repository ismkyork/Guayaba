<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class DiditController extends Controller
{
    /**
     * Create a new session with Didit protocol.
     */
    public function createSession(Request $request)
    {
        $user = $request->user();

        // Check API key configuration
        $apiKey = env('DIDIT_API_KEY');
        if (!$apiKey) {
            return response()->json(['error' => 'DIDIT_API_KEY is not configured'], 500);
        }

    try {
        $response = Http::withHeaders([
            'x-api-key' => $apiKey,
            'Content-Type' => 'application/json',
        ])->post('https://verification.didit.me/v3/session/', [
            'vendor_data' => (string) $user->id,
            'workflow_id' => env('DIDIT_WORKFLOW_ID')
        ]);

        if ($response->successful()) {
            return response()->json([
                'session_id' => $response->json('session_id'),
                'url'        => $response->json('url') // Didit v3 devuelve la URL del iframe directamente aquí
            ]);
        }

            Log::error('Didit session creation failed', ['response' => $response->body(), 'status' => $response->status()]);
            return response()->json(['error' => 'Failed to create Didit session'], 500);

        } catch (\Exception $e) {
            Log::error('Didit session exception', ['message' => $e->getMessage()]);
            return response()->json(['error' => 'An error occurred'], 500);
        }
    }

    /**
     * Handle webhook updates from Didit.
     */
    public function webhook(Request $request)
    {
        $payload = $request->getContent();
        $signatureHeader = $request->header('X-Didit-Signature');
        $secret = env('DIDIT_WEBHOOK_SECRET');

        if (!$secret) {
            Log::error('DIDIT_WEBHOOK_SECRET is not configured');
            return response()->json(['error' => 'Configuration error'], 500);
        }

        // Validate the signature
        $expectedSignature = hash_hmac('sha256', $payload, $secret);

        if (!hash_equals($expectedSignature, (string) $signatureHeader)) {
            Log::warning('Didit webhook signature mismatch', [
                'expected' => $expectedSignature,
                'received' => $signatureHeader
            ]);
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        $data = json_decode($payload, true);

        // Assume status and vendor_data (user id) is inside the payload payload
        if (isset($data['status']) && $data['status'] === 'approved') {
            $userId = $data['vendor_data'] ?? null;

            if ($userId) {
                $user = User::find($userId);

                if ($user) {
                    $user->kyc_status = 'verified';
                    $user->kyc_verified = true;
                    $user->save();

                    Log::info("User {$userId} KYC verified via Didit webhook.");
                } else {
                    Log::error("User not found for Didit webhook vendor_data: {$userId}");
                }
            } else {
                Log::warning('Didit webhook approved but no vendor_data provided.');
            }
        }

        return response()->json(['status' => 'success']);
    }
}
