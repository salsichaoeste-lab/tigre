<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PlaceBetRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'stake' => 'required|numeric|min:0.1',
            'odd_id' => 'required|integer|exists:odds,id',
        ];
    }
}
