<?php

namespace App\Http\Requests\Warehouse;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
   public function authorize(): bool
{
    return auth()->user()->can('item.store');
}

public function rules(): array
{
    return [
        'name' => 'required|string|max:255',
        'section_id' => 'required|exists:sections,id',
        'unit_id' => 'required|exists:units,id',
        'price' => 'required|numeric|min:0',
        'is_raw_material' => 'required|boolean',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ];
}
}
