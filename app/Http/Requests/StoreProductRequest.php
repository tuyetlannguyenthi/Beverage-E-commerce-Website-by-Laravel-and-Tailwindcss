<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|max:255',
            'slug' => 'required|max:255|unique:products',
            'content' => 'required',
            'description' => 'nullable',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'additional_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'shop_id' => 'nullable|exists:shops,id',
            'variants_json' => 'required|string',
            'status' => 'required|in:1,2',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập tên sản phẩm',
            'slug.required' => 'Vui lòng nhập slug',
            'slug.unique' => 'Slug đã tồn tại trong hệ thống',
            'content.required' => 'Vui lòng nhập nội dung sản phẩm',
            'thumbnail.required' => 'Vui lòng chọn hình ảnh sản phẩm',
            'category_id.required' => 'Vui lòng chọn danh mục',
            'brand_id.required' => 'Vui lòng chọn thương hiệu',
            'variants_json.required' => 'Vui lòng thêm ít nhất một biến thể sản phẩm',
            'status.required' => 'Vui lòng chọn trạng thái',
        ];
    }
}
