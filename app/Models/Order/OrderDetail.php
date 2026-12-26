<?php

namespace App\Models\Order;

use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
     protected $table = 'order_details';

    protected $fillable = [
        'id_order',
        'id_product_combo',
        'id_product',
        'id_customer',

        // Thông tin số lượng và giá bán
        'quantity',
        'unit_price',
        'discount_amount',

        // Thông tin thuế
        'tax_rate',
        'tax_amount',

        // Thành tiền
        'total_price',
    ];
}
