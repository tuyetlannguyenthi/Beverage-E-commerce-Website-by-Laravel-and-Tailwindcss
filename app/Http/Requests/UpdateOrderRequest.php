<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Authorization thực sự được kiểm tra trong Service Layer
        return true;
    }

    public function rules(): array
    {
        return [
            // Thông tin giao hàng - khách được phép sửa
            'name'    => ['required', 'string', 'max:100'],
            'email'   => ['required', new \App\Rules\ValidEmail(false)],
            'phone'   => ['required', new \App\Rules\ValidPhone(false)],
            'address' => ['required', 'string', 'max:255'],
            'note'    => ['nullable', 'string', 'max:500'],

            // Danh sách sản phẩm hiện có
            'items'                => ['nullable', 'array'],
            'items.*.detail_id'    => ['required_with:items', 'integer', 'min:1'],
            'items.*.qty'          => ['required_with:items', 'integer', 'min:1'],

            // Danh sách sản phẩm bị xóa
            'deleted_items'        => ['nullable', 'array'],
            'deleted_items.*'      => ['integer', 'min:1'],

            // Sản phẩm mới thêm vào
            'new_items'            => ['nullable', 'array'],
            'new_items.*.product_id' => ['required_with:new_items', 'integer', 'min:1'],
            'new_items.*.qty'        => ['required_with:new_items', 'integer', 'min:1'],
            'new_items.*.variant'    => ['nullable', 'string', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'    => 'Vui lòng nhập họ tên người nhận.',
            'name.max'         => 'Họ tên không được vượt quá 100 ký tự.',
            'email.required'   => 'Vui lòng nhập email.',
            'email.email'      => 'Email không đúng định dạng.',
            'phone.required'   => 'Vui lòng nhập số điện thoại.',
            'address.required' => 'Vui lòng nhập địa chỉ giao hàng.',
            'address.max'      => 'Địa chỉ không được vượt quá 255 ký tự.',
            'note.max'         => 'Ghi chú không được vượt quá 500 ký tự.',
            'items.*.qty.min'  => 'Số lượng sản phẩm phải lớn hơn 0.',
            'new_items.*.qty.min' => 'Số lượng sản phẩm phải lớn hơn 0.',
        ];
    }
}
