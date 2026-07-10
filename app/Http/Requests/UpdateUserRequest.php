<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('user');
        return [
            'fullname' => 'required|max:255',
            'username' => 'required|max:255|unique:users,username,' . $userId,
            'email' => ['required', new \App\Rules\ValidEmail(true, $userId)],
            'phone' => ['required', new \App\Rules\ValidPhone(true, $userId)],
            'address' => 'nullable|string|max:500',
            'gender' => 'required|string|max:20',
            'roles' => 'required|in:admin,customer',
            'password' => 'nullable|min:6',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'status' => 'required|in:1,2'
        ];
    }

    public function messages(): array
    {
        return [
            'fullname.required' => 'Vui lòng nhập họ tên',
            'fullname.max' => 'Họ tên không được vượt quá 255 ký tự',
            'username.required' => 'Vui lòng nhập tên đăng nhập',
            'username.max' => 'Tên đăng nhập không được vượt quá 255 ký tự',
            'email.required' => 'Vui lòng nhập email',
            'email.email' => 'Email không đúng định dạng',
            'phone.required' => 'Vui lòng nhập số điện thoại',
            'address.required' => 'Vui lòng nhập địa chỉ',
            'roles.required' => 'Vui lòng chọn quyền',
            'thumbnail.image' => 'File phải là hình ảnh',
            'thumbnail.mimes' => 'Hình ảnh phải có định dạng: jpeg, png, jpg, gif',
            'thumbnail.max' => 'Kích thước hình ảnh tối đa là 2MB',
            'status.required' => 'Vui lòng chọn trạng thái',
            'status.in' => 'Trạng thái không hợp lệ'
        ];
    }
} 