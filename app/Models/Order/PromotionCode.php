<?php

namespace App\Models\Order;

use Illuminate\Database\Eloquent\Model;

class PromotionCode extends Model
{
    protected $table = 'promotion_codes';
    protected $fillable = [
        // Store and branch information
        'id_store',
        'id_branch',
        'is_store',
        'id_user',

        // Promotion information
        'code',
        'description',

        // Discount information
        'discount_type',
        'discount_value',
        'max_discount',

        // Usage information
        'quantity',
        'used_quantity',

        // Promotion validity period
        'start_at',
        'end_at',

        // Status
        'status',
    ];
        // Phạm vi áp dụng khuyến mãi
    const CHI_NHANH = 0;
    const TOAN_CUA_HANG = 1;

    // Loại giảm giá
    const GIAM_THEO_PHAN_TRAM = 0;
    const GIAM_THEO_SO_TIEN = 1;

    // Trạng thái khuyến mãi
    const KHONG_HOAT_DONG = 0;
    const DANG_HOAT_DONG = 1;

}
