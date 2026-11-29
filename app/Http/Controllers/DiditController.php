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
        $apiKey = config('services.didit.api_key');
        if (!$apiKey) {
            return response()->json(['error' => 'DIDIT_API_KEY is not configured'], 500);
        }

        try {
            $response = Http::withHeaders([
                'x-api-key' => $apiKey,
                'Content-Type' => 'application/json',
            ])->post('https://verification.didit.me/v3/session/', [
                'vendor_data' => (string) $user->id,
                'workflow_id' => config('services.didit.workflow_id')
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
        Log::info('==== WEBHOOK DIDIT TOCÓ LA PUERTA ====');
        
        $payload = $request->getContent();
        $data = json_decode($payload, true);
        
        // Obtenemos la cabecera Simple
        $signatureHeader = $request->header('X-Signature-Simple');
        $secret = config('services.didit.webhook_secret');

        if (!$secret) {
            Log::error('DIDIT_WEBHOOK_SECRET is not configured');
            return response()->json(['error' => 'Configuration error'], 500);
        }

        // CORRECCIÓN: Armamos el string exacto que pide la documentación de Didit V3
        $stringToSign = "{$data['timestamp']}:{$data['session_id']}:{$data['status']}:{$data['webhook_type']}";

        // Calculamos la firma sobre el nuevo string corto
        $expectedSignature = hash_hmac('sha256', $stringToSign, $secret);

        if (!hash_equals($expectedSignature, (string) $signatureHeader)) {
            Log::warning('Didit webhook signature mismatch', [
                'expected' => $expectedSignature,
                'received' => $signatureHeader,
                'string_used' => $stringToSign // Lo guardamos en el log por si acaso
            ]);
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        // Si pasamos la validación, procesamos al usuario
        if (isset($data['status']) && strtolower($data['status']) === 'approved') {
            $userId = $data['vendor_data'] ?? null;

            if ($userId) {
                $user = User::find($userId);

                if ($user) {
                    $user->kyc_verified = true;
                    $user->kyc_status   = 'verified';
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