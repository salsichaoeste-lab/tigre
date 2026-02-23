<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\WalletTransaction;
use App\Models\WalletTransaction as TxModel;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderService
{
    protected WalletService $wallet;

    public function __construct(WalletService $wallet)
    {
        $this->wallet = $wallet;
    }

    public function createOrder(User $user, float $amount, ?string $externalId = null, array $meta = []): Order
    {
        return DB::transaction(function () use ($user, $amount, $externalId, $meta) {
            $order = Order::create([
                'user_id' => $user->id,
                'external_id' => $externalId,
                'amount' => $amount,
                'status' => 'pending',
                'meta' => $meta ?: null,
            ]);
            Log::info('Order created', ['order' => $order->id, 'user' => $user->id, 'amount' => $amount]);
            return $order;
        });
    }

    /**
     * Process payment confirmation in an idempotent way.
     * If transaction already processed, returns existing payment.
     */
    public function confirmPayment(array $data): Payment
    {
        $txnId = $data['transaction_id'];
        $orderId = $data['order_id'];
        $amount = (float)$data['amount'];
        $provider = $data['provider'] ?? null;
        $meta = $data['meta'] ?? null;

        return DB::transaction(function () use ($txnId, $orderId, $amount, $provider, $meta) {
            // if payment with same txn exists and is paid => idempotent return
            $existing = Payment::where('transaction_id', $txnId)->first();
            if ($existing && $existing->status === 'paid') {
                Log::warning('Payment confirmation ignored (already paid)', ['txn' => $txnId]);
                return $existing;
            }

            $order = Order::where('id', $orderId)->lockForUpdate()->firstOrFail();

            // create or update payment
            $payment = $existing ?: Payment::create([
                'order_id' => $order->id,
                'provider' => $provider,
                'transaction_id' => $txnId,
                'amount' => $amount,
                'status' => 'pending',
                'meta' => $meta,
            ]);

            // if payment already marked paid previously handle idempotency
            if ($payment->status === 'paid') {
                return $payment;
            }

            // mark payment as paid
            $payment->status = 'paid';
            $payment->save();

            // mark order paid if not
            if ($order->status !== 'paid') {
                $order->status = 'paid';
                $order->external_id = $order->external_id ?? $order->external_id;
                $order->save();
            }

            // avoid double credit: check existing wallet tx with reference
            $existsTx = TxModel::where('reference_id', $txnId)->exists();
            if (!$existsTx) {
                // credit user using WalletService
                $user = $order->user;
                $this->wallet->credit($user, $amount, 'credit', $txnId, 'Purchase credit');
            } else {
                Log::warning('Wallet credit skipped because reference already exists', ['txn' => $txnId]);
            }

            Log::info('Payment confirmed', ['payment' => $payment->id, 'order' => $order->id]);
            return $payment;
        });
    }
}
