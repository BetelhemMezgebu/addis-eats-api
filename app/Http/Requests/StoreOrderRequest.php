<?php

namespace App\Http\Requests;
use Illuminate\Validation\Rule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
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
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'delivery_type' => ['required', 'string'],
'driver_note' => ['required_if:delivery_type,scheduled', 'string'],
'contact' => ['required', 'string'],
'phone' => ['bail', 'required_unless:contact,email', 'regex:/^09\d{8}$/'],
'email' => ['required_without:phone', 'email'],
'area' => ['required', Rule::in($this->zones())],
 'promo_code' => ['exclude_if:area,Piassa', 'string', 'max:20'],
'lines' => ['required', 'array', 'min:1', 'max:30'],

'lines.*.dish_id' => ['required', 'integer', 'exists:dishes,id'],

'lines.*.qty' => ['required', 'integer', 'between:1,50'],
];

    }

    private function zones(): array
{
    return ['Bole', 'Piassa', 'Kazanchis', 'Megenagna'];
}
}
