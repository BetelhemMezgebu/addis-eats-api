<?php

namespace App\Http\Requests;

use App\Rules\TeleBirrNumber;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $p = preg_replace('/[\s\-]/', '', (string) $this->phone);
        $p = preg_replace('/^(\+251|251)/', '0', $p);

        $this->merge(['phone' => $p]);
    }

    public function rules(): array
    {
        return [
            'delivery_type' => [
                'required',
                'string',
                Rule::in(['standard', 'scheduled']),
            ],

            'driver_note' => [
                'required_if:delivery_type,scheduled',
                'nullable',
                'string',
            ],

            'contact' => ['required', 'string'],

            'phone' => [
                'bail',
                'required',
                new TeleBirrNumber(),
            ],

            'email' => ['required_without:phone', 'email'],

            'area' => [
                'required',
                Rule::in(config('addiseats.zones')),
            ],

            'promo_code' => [
                'exclude_if:area,Piazza',
                'nullable',
                'string',
                'max:20',
            ],

            'lines' => ['required', 'array', 'min:1', 'max:30'],

            'lines.*.dish_id' => [
                'required',
                'integer',
                Rule::exists('dishes', 'id'),
            ],

            'lines.*.qty' => [
                'required',
                'integer',
                'between:1,50',
            ],
        ];
    }
}
