<?php

namespace App\Http\Requests;

use App\Enums\BillingCycle;
use App\Enums\SubscriptionStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'billing_cycle' => ['required', Rule::enum(BillingCycle::class)],
            'next_payment_date' => ['required', 'date'],
            'status' => ['required', Rule::enum(SubscriptionStatus::class)],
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
            'billing_cycle.enum' => __('Wybierz poprawny cykl rozliczeniowy.'),
            'status.enum' => __('Wybierz poprawny status.'),
            'category_id.exists' => __('Wybrana kategoria jest nieprawidłowa.'),
        ];
    }
}