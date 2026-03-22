<?php

namespace App\Http\Requests;

use App\Enums\ProductStatus;
use Illuminate\Foundation\Http\FormRequest;

class ProductStoreRequest extends FormRequest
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
            // 'name' => 'bail|required|string|max:255',
            'name' => 'bail|required|string|max:255|unique:products,name',
            // 'description' => 'bail|nullable|string',
            'description' => 'bail|required|string',
            'price' => 'bail|required|numeric|min:0',
            'stock' => 'bail|required|integer|min:0',
            'status' => 'bail|required|in:' . implode(',', ProductStatus::forMigration()),
        ];
    }
}
