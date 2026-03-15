<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
            'category_id' => 'required|exists:categories,id',
            'brand_id'    => 'required|exists:brand,id',
            'name'        => 'required|string|max:1000',
            'slug'        => 'required|string|max:1000|unique:product,slug',
            'description' => 'nullable|string',
            'content'     => 'nullable|string',
            'price_buy'   => 'required|numeric',
            'price_sale'  => 'required|numeric',
            'qty'         => 'required|integer|min:0',
            'thumbnail'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status'      => 'required|in:0,1',
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Danh mục là bắt buộc.',
            'category_id.exists'   => 'Danh mục không tồn tại.',
            'brand_id.required'    => 'Thương hiệu là bắt buộc.',
            'brand_id.exists'      => 'Thương hiệu không tồn tại.',
            'name.required'        => 'Tên sản phẩm là bắt buộc.',
            'slug.required'        => 'Slug là bắt buộc.',
            'slug.unique'          => 'Slug đã tồn tại.',
            'price_buy.required'   => 'Giá nhập là bắt buộc.',
            'price_buy.numeric'    => 'Giá nhập phải là số.',
            'price_sale.required'  => 'Giá bán là bắt buộc.',
            'price_sale.numeric'   => 'Giá bán phải là số.',
            'qty.required'         => 'Số lượng là bắt buộc.',
            'qty.integer'          => 'Số lượng phải là số nguyên.',
            'qty.min'              => 'Số lượng phải lớn hơn hoặc bằng 0.',
            'thumbnail.image'      => 'Tệp phải là hình ảnh.',
            'thumbnail.mimes'      => 'Ảnh chỉ được có định dạng jpeg, png, jpg, gif.',
            'thumbnail.max'        => 'Ảnh không được vượt quá 2MB.',
            'status.required'      => 'Trạng thái là bắt buộc.',
            'status.in'            => 'Trạng thái không hợp lệ.',
        ];
    }
}
