<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFoodRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'sodium' => 'nullable|string',
            'fiber' => 'nullable|string',
            'vitamin_c' => 'nullable|string',
            'description' => 'required|string',
            'image' => 'nullable|url',
        ];
    }
    
    public function messages(): array
    {
        return [
            'name.required' => 'Bạn phải nhập tên sản phẩm.',
            'category.required' => 'Bạn phải chọn danh mục.',
            'price.required' => 'Bạn phải nhập giá.',
            'price.numeric' => 'Giá phải là số.',
            'description.required' => 'Bạn phải nhập mô tả.',
            'image.url' => 'Hình ảnh phải là một URL hợp lệ.',
        ];
    }
}
