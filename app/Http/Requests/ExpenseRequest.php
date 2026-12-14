<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
{
    return [
        'note' => ['required', 'string', 'max:255'],
        'amount' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
        'spent_at' => ['required', 'date', 'before_or_equal:today'],
        'category_id' => [
            'nullable',
            Rule::exists('categories', 'id')->where('user_id', $this->user()->id),
        ],
    ];
}

    public function messages(): array
    {
        return [
            'amount.min' => __('Kwota musi być większa od zera.'),
            'spent_at.before_or_equal' => __('Data nie może być z przyszłości.'),
            'category_id.exists' => __('Wybrana kategoria jest nieprawidłowa.'),
        ];
    }
}