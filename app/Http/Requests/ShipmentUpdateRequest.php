<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ShipmentUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isOperator());
    }

    public function rules(): array
    {
        return [
            'carrier_id' => 'sometimes|exists:carriers,id',
            'cargo_type' => 'sometimes|string|max:100',
            'total_weight_kg' => 'sometimes|numeric|min:0.1',
            'total_volume_cbm' => 'nullable|numeric|min:0.01',
            'expected_arrival' => 'sometimes|date',
            'estimated_arrival' => 'nullable|date',
            'current_status' => 'sometimes|in:CREATED,BOOKED,PICKED_UP,IN_TRANSIT,DELIVERED,EXCEPTION,CANCELLED',
            'special_instructions' => 'nullable|string|max:1000',
            'payment_method' => 'sometimes|in:VA_BCA,VA_MANDIRI,QRIS,CREDIT_CARD,LETTER_OF_CREDIT,COD_PORT',
            'shipping_cost' => 'sometimes|numeric|min:0',
            'payment_status' => 'sometimes|in:UNPAID,PENDING,PAID',
        ];
    }
}
