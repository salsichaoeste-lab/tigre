<?php

namespace App\Services;

use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Log;

class WalletService
{
    /**
     * Credit user's wallet. Creates a wallet transaction and updates balance inside DB transaction.
     */
    public function credit(User $user, float $amount, string $type = 'credit', ?string $reference = null, ?string $description = null): WalletTransaction
    {
        if ($amount <= 0) throw new \InvalidArgumentException('Amount must be positive');

        return DB::transaction(function () use ($user, $amount, $type, $reference, $description) {
            // lock row pessimistically
            $u = User::where('id', $user->id)->lockForUpdate()->first();
            $before = (float)$u->balance;
            $after = $before + $amount;
            $u->balance = $after;
            $u->last_activity = now();
            $u->save();

            $tx = WalletTransaction::create([
                'user_id' => $u->id,
                'type' => $type,
                'amount' => $amount,
                'balance_before' => $before,
                'balance_after' => $after,
                'reference_id' => $reference,
                'description' => $description,
            ]);
            Log::info('Wallet credited', ['user' => $u->id, 'amount' => $amount, 'tx' => $tx->id]);
            return $tx;
        });
    }

    public function debit(User $user, float $amount, string $type = 'debit', ?string $reference = null, ?string $description = null): WalletTransaction
    {
        if ($amount <= 0) throw new \InvalidArgumentException('Amount must be positive');

        return DB::transaction(function () use ($user, $amount, $type, $reference, $description) {
            $u = User::where('id', $user->id)->lockForUpdate()->first();
            $before = (float)$u->balance;
            if ($before - $amount < 0) {
                throw new \RuntimeException('Insufficient funds');
            }
            $after = $before - $amount;
            $u->balance = $after;
            $u->last_activity = now();
            $u->save();

            $tx = WalletTransaction::create([
                'user_id' => $u->id,
                'type' => $type,
                'amount' => $amount,
                'balance_before' => $before,
                'balance_after' => $after,
                'reference_id' => $reference,
                'description' => $description,
            ]);
            Log::info('Wallet debited', ['user' => $u->id, 'amount' => $amount, 'tx' => $tx->id]);
            return $tx;
        });
    }

    public function getBalance(User $user): float
    {
        $fresh = User::find($user->id);
        return (float)$fresh->balance;
    }
}

