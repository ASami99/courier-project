<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourierRequest extends FormRequest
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
            'platform_id' => 'required|exists:platforms,id',
            'consignee_name' => 'required|string|max:255',
            'consignee_phone' => 'required|string|max:20',
            'consignee_address' => 'required|string|max:500',
            'destination_city' => 'required|string|max:100',
            'advance_payment' => 'nullable|numeric|min:0|required',
            'shipment_type' => 'required|string|max:100',
            // 'division' => 'required|string|max:100',
            'product_description' => 'nullable|string|max:500',
            'booked_packet_weight' => 'required|numeric|min:0.1',
            'booked_packet_no_piece' => 'required|integer|min:1',
            'booked_packet_collect_amount' => 'nullable|numeric|min:0',
            'order_id' => 'required|string|max:100|unique:shipments,order_id',
            'special_instructions' => 'nullable|string|max:500|required',
            // "weight" => "required",
            // "pieces" => "required",
            // "cod_amount" => "required",
            // "delivery_charges" => "required",
        ];
    }
}
