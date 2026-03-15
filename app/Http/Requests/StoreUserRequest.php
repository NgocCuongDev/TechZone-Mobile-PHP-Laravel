<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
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
            'username'  => 'required|unique:user,username',
            'password'  => 'required|min:6',
            'fullname'  => 'required|max:15',
            'gende'     => 'required|in:Nam,Nữ,Khác',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'email'     => 'required|email|unique:user,email',
            'phone'     => 'required|string',
            'address'   => 'required|string',
            'roles'     => 'required|in:admin,customer',
            'status'    => 'required|numeric',
        ];
    }

    public function messages(): array
    {
        return [
            'username.required'  => 'Tên đăng nhập là bắt buộc.',
            'username.unique'    => 'Tên đăng nhập đã tồn tại.',
            'password.required'  => 'Mật khẩu là bắt buộc.',
            'password.min'       => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'fullname.required'  => 'Họ tên là bắt buộc.',
            'fullname.max'       => 'Họ tên không được vượt quá 15 ký tự.',
            'gende.required'     => 'Giới tính là bắt buộc.',
            'gende.in'           => 'Giới tính không hợp lệ.',
            'thumbnail.image'    => 'Tệp tải lên phải là hình ảnh.',
            'thumbnail.mimes'    => 'Hình ảnh phải thuộc định dạng jpg, jpeg, png, gif.',
            'thumbnail.max'      => 'Hình ảnh không được vượt quá 2MB.',
            'email.required'     => 'Email là bắt buộc.',
            'email.email'        => 'Email không đúng định dạng.',
            'email.unique'       => 'Email đã tồn tại.',
            'phone.required'     => 'Số điện thoại là bắt buộc.',
            'address.required'   => 'Địa chỉ là bắt buộc.',
            'roles.required'     => 'Vai trò là bắt buộc.',
            'roles.in'           => 'Vai trò không hợp lệ.',
            'status.required'    => 'Trạng thái là bắt buộc.',
            'status.numeric'     => 'Trạng thái phải là số.',
        ];
    }
}
