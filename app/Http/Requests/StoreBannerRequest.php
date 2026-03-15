<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBannerRequest extends FormRequest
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
            'name' => 'required|string|max:1000',
            'link' => 'nullable|url|max:1000',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'position' => 'required|in:slideshow,ads',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'status' => 'required|in:0,1',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên banner là bắt buộc.',
            'name.max' => 'Tên banner không được vượt quá 1000 ký tự.',
            'link.url' => 'Link phải là một URL hợp lệ.',
            'link.max' => 'Link không được vượt quá 1000 ký tự.',
            'image.required' => 'Hình ảnh là bắt buộc.',
            'image.image' => 'Tệp tải lên phải là hình ảnh.',
            'image.mimes' => 'Hình ảnh phải có định dạng jpeg, png, jpg, gif hoặc svg.',
            'image.max' => 'Hình ảnh không được vượt quá 2MB.',
            'position.required' => 'Vị trí là bắt buộc.',
            'position.in' => 'Vị trí không hợp lệ (chỉ cho phép slideshow hoặc ads).',
            'sort_order.integer' => 'Thứ tự phải là một số nguyên.',
            'status.required' => 'Trạng thái là bắt buộc.',
            'status.in' => 'Trạng thái không hợp lệ (chỉ chấp nhận 0 hoặc 1).',
        ];
    }
}
