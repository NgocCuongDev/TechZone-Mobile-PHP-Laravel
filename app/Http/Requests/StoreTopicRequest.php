<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTopicRequest extends FormRequest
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
            'name'        => 'required|string|max:1000',
            'slug'        => 'required|string|max:1000|unique:topic,slug',
            'sort_order'  => 'nullable|integer',
            'description' => 'nullable|string',
            'status'      => 'required|boolean',
            'created_by'  => 'required|exists:user,id',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'       => 'Tên chủ đề là bắt buộc.',
            'slug.required'       => 'Slug là bắt buộc.',
            'slug.unique'         => 'Slug đã tồn tại.',
            'sort_order.integer'  => 'Thứ tự phải là số nguyên.',
            'status.required'     => 'Trạng thái là bắt buộc.',
            'status.boolean'      => 'Trạng thái phải là true hoặc false.',
            'created_by.required' => 'Người tạo là bắt buộc.',
            'created_by.exists'   => 'Người tạo không tồn tại trong hệ thống.',
        ];
    }
}
