<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PlayFiversService;
use Illuminate\Support\Facades\Log;
use App\Models\Game;

class PlayFiversController extends Controller
{
    protected PlayFiversService $pf;

    public function __construct(PlayFiversService $pf)
    {
        $this->pf = $pf;
    }

    /**
     * Return list of games from PlayFivers (proxied).
     */
    public function games(Request $request)
    {
        try {
            // Prefer games stored in DB so application is data-driven
            $limit = $request->get('limit', 12);
            $provider = $request->get('provider');

            $query = \App\Models\Game::where('enabled', true);
            if ($provider) $query->where('provider', $provider);
            $games = $query->orderBy('id')->limit((int)$limit)->get();

            // If DB empty and PlayFivers is configured, fallback to remote
            if ($games->isEmpty() && config('services.playfivers.key')) {
                $res = $this->pf->games(['limit' => $limit]);
                return response()->json($res);
            }

            return response()->json($games->toArray());
        } catch (\Throwable $e) {
            Log::error('PlayFiversController@games error: '.$e->getMessage());
            return response()->json(['error' => 'failed to fetch games', 'message' => $e->getMessage()], 502);
        }
    }
}
