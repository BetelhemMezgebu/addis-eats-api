<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDishRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
{
    return [
        'name' => ['required', 'string', 'max:120'],
        'price' => ['required', 'integer', 'min:1', 'max:1000000'],
        'restaurant' => ['required', 'string', 'max:120'],
        'description' => ['nullable', 'string', 'max:500'],
        'is_fasting' => ['sometimes', 'boolean'],
        'area' => [
            'required',
            'string',
            Rule::in(config('addiseats.zones')),
        ],

        'has_discount' => ['sometimes', 'boolean'],
        'discount_price' => [
            'required_if:has_discount,true',
            'nullable',
            'integer',
            'min:1',
        ],
    ];
}
    public function messages(): array
    {
        return [
            'name.required' => 'የምግብ ስም ያስገቡ',
            'name.max' => 'ያስገቡት ስም ረጅም ነው....',

            'price.required' => 'የዋጋ ተመን በቁጥር ያስገቡ',
            'price.integer' => 'የዋጋ ተመን በትክክለኛ ቁጥር ያስገቡ',
            'price.min' => 'ዋጋው ከ1 በታች መሆን የለበትም',
            'price.max' => 'ዋጋው ከ1,000,000 መብለጥ የለበትም',

            'restaurant.required' => 'የምግብ ቤቱን ስም ያስገቡ',
            'is_fasting.boolean' => 'የጾም ምግብ መሆኑን በትክክል ይምረጡ',
            'area.required' => 'የአካባቢውን ስም ያስገቡ',
            'area.in' => 'የተመረጠው አካባቢ አይፈቀድም',
        ];
    }
}
