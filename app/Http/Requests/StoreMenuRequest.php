<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMenuRequest extends FormRequest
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
            'name'       => 'required|string|max:1000',
            'link'       => 'required|string|max:1000',
            'type'       => 'required|in:custom,category,brand,topic,page',
            'position'   => 'required|in:mainmenu,footermenu',
            'table_id'   => 'nullable|numeric',
            'sort_order' => 'nullable|numeric',
            'parent_id'  => 'nullable|numeric',
            'status'     => 'required|in:0,1',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên menu là bắt buộc.',
            'link.required' => 'Liên kết là bắt buộc.',
            'type.required' => 'Loại menu là bắt buộc.',
            'type.in' => 'Loại menu không hợp lệ.',
            'position.required' => 'Vị trí hiển thị là bắt buộc.',
            'position.in' => 'Vị trí không hợp lệ.',
            'table_id.numeric' => 'ID bảng phải là số.',
            'sort_order.numeric' => 'Thứ tự phải là số.',
            'parent_id.numeric' => 'ID cha phải là số.',
            'status.required' => 'Trạng thái là bắt buộc.',
            'status.in' => 'Trạng thái không hợp lệ.',
        ];
    }
}
