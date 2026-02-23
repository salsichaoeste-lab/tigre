<?php

namespace App\Http\Controllers;

use App\Http\Requests\LaunchGameRequest;
use Illuminate\Http\JsonResponse;
use App\Services\GameService;

class GameController extends Controller
{
    protected GameService $gameService;

    public function __construct(GameService $gameService)
    {
        $this->gameService = $gameService;
    }

    public function launch(LaunchGameRequest $request): JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $result = $this->gameService->launch($user, $data);

        return response()->json(["success" => true, "data" => $result]);
    }
}
