<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConfirmPaymentRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'order_id' => ['required','integer','exists:orders,id'],
            'transaction_id' => ['required','string','max:255'],
            'provider' => ['nullable','string','max:100'],
            'amount' => ['required','numeric','min:0.01'],
            'meta' => ['nullable','array'],
        ];
    }

    public function messages()
    {
        return [
            'order_id.required' => 'Pedido inválido',
            'transaction_id.required' => 'transaction_id é obrigatório',
        ];
    }
}
