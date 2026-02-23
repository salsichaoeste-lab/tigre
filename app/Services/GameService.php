<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\Services\WalletService;
use App\Services\PlayFiversService;
use App\Models\GameSession;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class GameService
{
    protected WalletService $walletService;
    protected PlayFiversService $playfivers;

    public function __construct(WalletService $walletService, PlayFiversService $playfivers)
    {
        $this->walletService = $walletService;
        $this->playfivers = $playfivers;
    }

    /**
     * Launch a game session via PlayFivers and debit user stake.
     * Returns array with `session_id` and `launch_url`.
     */
    public function launch(User $user, array $data): array
    {
        $stake = (float) ($data['amount'] ?? 0);

        if ($stake <= 0) {
            throw new \InvalidArgumentException('Invalid stake amount');
        }

        return DB::transaction(function () use ($user, $data, $stake) {
            $lockedUser = User::lockForUpdate()->find($user->id);

            if (!$lockedUser) {
                throw new \RuntimeException('User not found');
            }

            if ($lockedUser->balance < $stake) {
                throw new \RuntimeException('Insufficient balance');
            }

            // debit stake
            $this->walletService->debit($lockedUser, $stake, 'game_launch', [
                'external_id' => $data['external_id'] ?? null,
                'meta' => $data['meta'] ?? null,
            ]);

            // prepare payload for PlayFivers
            $payload = [
                'game_id' => $data['game_id'] ?? null,
                'provider' => $data['provider'] ?? null,
                'amount' => $stake,
                'currency' => $data['currency'] ?? 'BRL',
                'player' => [
                    'id' => $lockedUser->id,
                    'username' => $lockedUser->name ?? $lockedUser->email,
                ],
                'meta' => $data['meta'] ?? null,
            ];

            try {
                if (method_exists($this->playfivers, 'launchGame')) {
                    $resp = $this->playfivers->launchGame($payload);
                } else {
                    $resp = $this->playfivers->gameLaunch($payload);
                }
            } catch (\Throwable $e) {
                Log::error('PlayFivers launch error: '.$e->getMessage(), ['payload'=>$payload]);
                throw $e;
            }

            $launchUrl = is_array($resp) ? ($resp['launch_url'] ?? $resp['url'] ?? null) : null;

            $session = GameSession::create([
                'user_id' => $lockedUser->id,
                'game_code' => $data['game_id'] ?? $data['game_code'] ?? null,
                'provider' => $data['provider'] ?? null,
                'balance_sent' => $stake,
                'meta' => array_merge($data['meta'] ?? [], ['external_id' => $data['external_id'] ?? null, 'launch_response' => is_array($resp) ? $resp : null]),
            ]);

            return [
                'session_id' => $session->id,
                'launch_url' => $launchUrl,
            ];
        });
    }
}
