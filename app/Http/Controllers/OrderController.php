<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateOrderRequest;
use App\Http\Requests\ConfirmPaymentRequest;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    protected OrderService $service;

    public function __construct(OrderService $service)
    {
        $this->middleware('auth');
        $this->service = $service;
    }

    public function store(CreateOrderRequest $req)
    {
        $user = Auth::user();
        $order = $this->service->createOrder($user, (float)$req->input('amount'), $req->input('external_id'), $req->input('meta', []));
        return response()->json(['order_id' => $order->id, 'status' => $order->status]);
    }

    public function confirm(ConfirmPaymentRequest $req)
    {
        $data = $req->validated();
        $payment = $this->service->confirmPayment($data);
        return response()->json(['payment_id' => $payment->id, 'status' => $payment->status]);
    }

    /**
     * Show user-facing payment gateway callback page.
     * Expects query params: order_id, transaction_id, amount, provider, status
     */
    public function callback(Request $request)
    {
        $order_id = $request->query('order_id');
        $transaction_id = $request->query('transaction_id');
        $amount = $request->query('amount');
        $provider = $request->query('provider');
        $status = $request->query('status');

        return view('payments.callback', compact('order_id','transaction_id','amount','provider','status'));
    }
}
