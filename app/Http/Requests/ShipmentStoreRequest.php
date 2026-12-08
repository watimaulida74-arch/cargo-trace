<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ShipmentStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isOperator());
    }

    public function rules(): array
    {
        return [
            'customer_id' => 'required|exists:users,id',
            'carrier_id' => 'required|exists:carriers,id',
            'origin_id' => 'required|exists:locations,id|different:destination_id',
            'destination_id' => 'required|exists:locations,id',
            'cargo_type' => 'required|string|max:100',
            'total_weight_kg' => 'required|numeric|min:0.1',
            'total_volume_cbm' => 'nullable|numeric|min:0.01',
            'expected_departure' => 'required|date',
            'expected_arrival' => 'required|date|after:expected_departure',
            'estimated_arrival' => 'nullable|date|after:expected_departure',
            'special_instructions' => 'nullable|string|max:1000',
            'payment_method' => 'nullable|in:VA_BCA,VA_MANDIRI,QRIS,CREDIT_CARD,LETTER_OF_CREDIT,COD_PORT',
            'shipping_cost' => 'nullable|numeric|min:0',
            'payment_status' => 'nullable|in:UNPAID,PENDING,PAID',
            'items' => 'nullable|array',
            'items.*.item_name' => 'required_with:items|string|max:255',
            'items.*.quantity' => 'required_with:items|integer|min:1',
            'items.*.weight_kg' => 'required_with:items|numeric|min:0.01',
        ];
    }
}
