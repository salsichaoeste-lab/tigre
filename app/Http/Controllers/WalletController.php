<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\WalletService;

class WalletController extends Controller
{
    protected $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    public function index()
    {
        $balance = $this->walletService->getBalance(auth()->user());
        return view('wallet.index', compact('balance'));
    }

    public function deposit(Request $request)
    {
        // placeholder: validate and deposit
        return response()->json(['status' => 'ok']);
    }

    public function placeBet(Request $request)
    {
        // placeholder: place bet logic
        return response()->json(['status' => 'bet placed']);
    }
}
