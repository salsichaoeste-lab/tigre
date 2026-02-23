<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateOrderRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'amount' => ['required','numeric','min:0.01'],
            'external_id' => ['nullable','string','max:255'],
            'meta' => ['nullable','array'],
        ];
    }

    public function messages()
    {
        return [
            'amount.required' => 'O valor é obrigatório',
            'amount.numeric' => 'O valor deve ser numérico',
            'amount.min' => 'O valor deve ser no mínimo 0.01',
        ];
    }
}
