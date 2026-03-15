<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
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
            'title'       => 'required|string|max:255',
            'slug'        => 'required|string|max:1000|unique:post,slug',
            'description' => 'nullable|string',
            'content'     => 'nullable|string',
            'thumbnail'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'type'        => 'required|in:post,page',
            'status'      => 'required|in:0,1',
            'topic_id'    => 'nullable|exists:topic,id',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'     => 'Tiêu đề là bắt buộc.',
            'slug.required'      => 'Slug là bắt buộc.',
            'slug.unique'        => 'Slug đã tồn tại.',
            'thumbnail.image'    => 'Tệp phải là hình ảnh.',
            'thumbnail.mimes'    => 'Ảnh chỉ được có định dạng jpeg, png, jpg, gif.',
            'thumbnail.max'      => 'Ảnh không được vượt quá 2MB.',
            'type.required'      => 'Loại bài viết là bắt buộc.',
            'type.in'            => 'Loại bài viết không hợp lệ.',
            'status.required'    => 'Trạng thái là bắt buộc.',
            'status.in'          => 'Trạng thái không hợp lệ.',
            'topic_id.exists'    => 'Chủ đề không tồn tại.',
        ];
    }
}
