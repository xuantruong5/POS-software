<?php

namespace App\Http\Requests\Product\Products;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
         return [
            'id_category' => 'required|integer|exists:categories,id',
            'loai_hang' => 'required|string',
            'ten_san_pham' => 'required|string|max:255',
            'ma_san_pham' => 'nullable|string|max:100',

            'ma_vach' => 'nullable|string|max:100',
            'hinh_anh' => 'nullable|string',
            'id_brand' => 'nullable|integer|exists:brands,id',
            'don_vi_tinh' => 'nullable|string|max:100',
            'trong_luong' => 'nullable|numeric',

            'gia_von' => 'nullable|numeric|min:0',
            'gia_ban' => 'nullable|numeric|min:0',

            'so_luong_ton' => 'nullable|numeric|min:0',
            'ton_kho_toi_thieu' => 'nullable|numeric|min:0',
            'ton_kho_toi_da' => 'nullable|numeric|min:0',

            'vi_tri_de_hang' => 'nullable|integer|exists:vi_tri_de_hang,id',
        ];
    }
    public function messages(): array
    {
        return [
            'id_category.required' => 'Vui lòng chọn danh mục sản phẩm.',
            'id_category.exists' => 'Danh mục sản phẩm không tồn tại.',

            'loai_hang.required' => 'Vui lòng nhập loại hàng.',
            'ten_san_pham.required' => 'Vui lòng nhập tên sản phẩm.',
            'ten_san_pham.max' => 'Tên sản phẩm tối đa 255 ký tự.',

            'ma_san_pham.max' => 'Mã sản phẩm tối đa 100 ký tự.',

            'gia_von.numeric' => 'Giá vốn phải là số.',
            'gia_von.min' => 'Giá vốn không được âm.',

            'gia_ban.numeric' => 'Giá bán phải là số.',
            'gia_ban.min' => 'Giá bán không được âm.',

            'so_luong_ton.numeric' => 'Số lượng tồn phải là số.',
            'so_luong_ton.min' => 'Số lượng tồn không được âm.',

            'vi_tri_de_hang.integer' => 'Vị trí để hàng không hợp lệ.',
            'vi_tri_de_hang.exists' => 'Vị trí để hàng không tồn tại.',
        ];
    }
}
