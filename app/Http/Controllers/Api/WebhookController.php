<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ProcessedTransaction;
use App\Services\WalletService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class WebhookController extends Controller
{
    protected WalletService $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    // Balance inquiry from PlayFivers: return user's real balance
    public function balance(Request $request)
    {
        $payload = $request->all();
        $externalUser = $payload['user_id'] ?? null;
        if (!$externalUser) {
            return response()->json(['error' => 'INVALID_USER'], 400);
        }

        $user = User::where('id', $externalUser)->first();
        if (!$user) {
            return response()->json(['error' => 'INVALID_USER'], 404);
        }

        return response()->json(['balance' => (float)$user->balance]);
    }

    // Generic transaction webhook endpoint (bet/win/refund)
    public function handle(Request $request)
    {
        $payload = $request->all();
        $txnId = $payload['txn_id'] ?? null;
        $type = $payload['type'] ?? null; // bet|win|refund|bonus
        Log::info('Webhook received', ['txn' => $txnId, 'type' => $type]);

        if (!$txnId || !$type) {
            return response()->json(['error' => 'invalid_payload'], 400);
        }

        // idempotency
        if (ProcessedTransaction::where('txn_id', $txnId)->exists()) {
            Log::warning('Duplicate webhook', ['txn' => $txnId]);
            return response()->json(['status' => 'ignored'], 200);
        }

        // find user
        $user = User::where('id', $payload['user_id'] ?? null)->first();
        if (!$user) {
            return response()->json(['error' => 'INVALID_USER'], 404);
        }

        DB::beginTransaction();
        try {
            if ($type === 'bet' || $type === 'debit') {
                $amount = (float)($payload['amount'] ?? 0);
                $this->walletService->debit($user, $amount, 'bet', $txnId, 'Bet via webhook');
            } elseif ($type === 'win' || $type === 'credit') {
                $amount = (float)($payload['amount'] ?? 0);
                $this->walletService->credit($user, $amount, 'win', $txnId, 'Win via webhook');
            } elseif ($type === 'refund') {
                $amount = (float)($payload['amount'] ?? 0);
                $this->walletService->credit($user, $amount, 'refund', $txnId, 'Refund via webhook');
            } elseif ($type === 'bonus') {
                $amount = (float)($payload['amount'] ?? 0);
                $this->walletService->credit($user, $amount, 'credit', $txnId, 'Bonus via webhook');
            } else {
                DB::rollBack();
                return response()->json(['error' => 'unsupported_type'], 400);
            }

            ProcessedTransaction::create([
                'txn_id' => $txnId,
                'user_id' => $user->id,
                'type' => $type,
                'amount' => $payload['amount'] ?? 0,
                'payload' => $payload,
            ]);

            DB::commit();
            return response()->json(['status' => 'ok']);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Webhook processing failed', ['err' => $e->getMessage(), 'payload'=> $payload]);
            return response()->json(['error' => 'processing_failed'], 500);
        }
    }
}
