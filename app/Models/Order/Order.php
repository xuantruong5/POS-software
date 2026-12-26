<?php

namespace App\Models\Order;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'id_store',
        'id_branch',
        'id_user',
        'id_customer',
        'id_promotion',
        'order_code',
        // Thông tin tiền hàng
        'total_amount',
        'discount_amount',
        'tax_rate',
        'tax_amount',
        'shipping_fee',
        'actual_received',
        // Thông tin thanh toán
        'payment_method',
        'is_payment',
        'transaction_code',
        'paid_at',
        // Thông tin giao hàng
        'delivery_type',
        'delivery_status',
        'receiver_name',
        'receiver_phone',
        'shipping_address',
        'shipping_note',
        'shipping_provider',
        'tracking_code',
        'estimated_delivery_at',
        // Trạng thái và ghi chú
        'status',
        'note',
    ];

    // 'status',
    const DA_XAC_NHAN = 0;
    const DANG_XU_LY = 1;
    const HOAN_THANH = 2;
    const DA_HUY = 3;

    // is_payment
    const CHO_THANH_TOAN = 0;
    const DA_THANH_TOAN = 1;

    // delivery_type
    const TAI_CUA_HANG = 0;
    const GIAO_HANG = 1;

    // delivery_status
    const CHO_GIAO = 0;
    const DANG_GIAO = 1;
    const DA_GIAO = 2;
    const GIAO_THAT_BAI = 3;
    const DA_HOAN_HANG = 4;


}
