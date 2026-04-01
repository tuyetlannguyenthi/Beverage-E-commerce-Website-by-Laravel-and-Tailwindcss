<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'name' => 'required',
            'slug' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp',
            'parent_id' => 'nullable',
            'sort_order' => 'nullable',
            'status' => 'required|in:1,2'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Tên danh mục bắt buộc nhập',
            'image.required' => 'Vui lòng chọn một hình ảnh',
            'image.image' => 'Tệp tải lên phải là một hình ảnh',
            'image.mimes' => 'Hình ảnh phải thuộc các định dạng: jpeg, png, jpg, gif, webp',
            'status.required' => 'Trạng thái bắt buộc chọn',
            'status.in' => 'Trạng thái không hợp lệ'
        ];
    }
}
