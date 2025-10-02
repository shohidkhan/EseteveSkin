<?php

namespace App\Http\Requests\Coupon;

use Illuminate\Foundation\Http\FormRequest;

class CouponRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'code' => 'required|string|max:10',
            'type' => 'required|string|in:fixed,percentage',
            'amount' => 'required|numeric',
            'usage_limit' => 'nullable|integer',
            'starts_at' => 'required|date|after_or_equal:today',
            'expires_at' => 'required|date|after_or_equal:starts_at',
        ];
    }
}
