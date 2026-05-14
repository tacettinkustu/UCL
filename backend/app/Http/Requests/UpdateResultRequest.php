<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateResultRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'homeGoals' => ['required', 'integer', 'min:0', 'max:20'],
            'awayGoals' => ['required', 'integer', 'min:0', 'max:20'],
        ];
    }
}
