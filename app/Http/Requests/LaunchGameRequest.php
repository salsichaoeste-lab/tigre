<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LaunchGameRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'game_id' => ['required', 'string'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'provider' => ['nullable', 'string'],
            'external_id' => ['nullable', 'string'],
            'currency' => ['nullable', 'string'],
            'meta' => ['nullable', 'array'],
        ];
    }
}
