<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;

class PlayFiversService
{
    protected string $baseUrl;
    protected array $options;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.playfivers.base_uri', 'https://api.playfivers.example'), '/');
        $this->options = [
            'timeout' => config('services.playfivers.timeout', 10),
        ];
    }

    protected function client()
    {
        return Http::timeout($this->options['timeout'])
            ->retry(2, 300)
            ->withHeaders([
                'Accept' => 'application/json',
                'Authorization' => 'Bearer '.config('services.playfivers.key'),
            ]);
    }

    public function providers(): array
    {
        try {
            $res = $this->client()->get($this->baseUrl.'/api/v2/providers');
            $res->throw();
            return $res->json() ?? [];
        } catch (RequestException|ConnectionException $e) {
            Log::error('PlayFivers providers error', ['err' => $e->getMessage()]);
            throw $e;
        }
    }

    public function games(array $query = []): array
    {
        // Local/dev fallback: if baseUrl is the example placeholder, return a mocked list
        if (str_contains($this->baseUrl, 'playfivers.example')) {
            return [
                ['id' => 'pf_crash_01', 'name' => 'Aviator (Demo)', 'provider' => 'PlayFivers', 'image' => '/img/game-default.png'],
                ['id' => 'pf_slots_02', 'name' => 'Lucky Slots', 'provider' => 'PlayFivers', 'image' => '/img/game-default.png'],
                ['id' => 'pf_roulette_03', 'name' => 'Mini Roulette', 'provider' => 'PlayFivers', 'image' => '/img/game-default.png'],
            ];
        }

        try {
            $res = $this->client()->get($this->baseUrl.'/api/v2/games', $query);
            $res->throw();
            return $res->json() ?? [];
        } catch (RequestException|ConnectionException $e) {
            Log::error('PlayFivers games error', ['err' => $e->getMessage()]);
            throw $e;
        }
    }

    public function launchGame(array $payload): array
    {
        try {
            $res = $this->client()->post($this->baseUrl.'/api/v2/game_launch', $payload);
            $res->throw();
            return $res->json() ?? [];
        } catch (RequestException|ConnectionException $e) {
            Log::error('PlayFivers launch error', ['err' => $e->getMessage(), 'payload' => $payload]);
            throw $e;
        }
    }

    public function freeBonus(array $payload): array
    {
        try {
            $res = $this->client()->post($this->baseUrl.'/api/v2/free_bonus', $payload);
            $res->throw();
            return $res->json() ?? [];
        } catch (RequestException|ConnectionException $e) {
            Log::error('PlayFivers free bonus error', ['err' => $e->getMessage(), 'payload' => $payload]);
            throw $e;
        }
    }

    public function balances(array $payload = []): array
    {
        try {
            $res = $this->client()->post($this->baseUrl.'/api/v2/balances', $payload);
            $res->throw();
            return $res->json() ?? [];
        } catch (RequestException|ConnectionException $e) {
            Log::error('PlayFivers balances error', ['err' => $e->getMessage()]);
            throw $e;
        }
    }
}
