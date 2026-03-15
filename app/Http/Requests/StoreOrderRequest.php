<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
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
            'name'    => 'required|string|max:1000',
            'email'   => 'required|email|max:1000',
            'phone'   => 'required|string|max:15',
            'address' => 'required|string|max:1000',
            'status'  => 'required|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'    => 'Tên khách hàng là bắt buộc.',
            'email.required'   => 'Email là bắt buộc.',
            'email.email'      => 'Email không đúng định dạng.',
            'phone.required'   => 'Số điện thoại là bắt buộc.',
            'address.required' => 'Địa chỉ là bắt buộc.',
            'status.required'  => 'Trạng thái đơn hàng là bắt buộc.',
            'status.integer'   => 'Trạng thái phải là một số.',
        ];
    }
}
