<?php

namespace App\Models\Product;

use Illuminate\Database\Eloquent\Model;

class ProductUnit extends Model
{
    protected $table = 'product_units';
    protected $fillable = [
        'id_product',
        'ten_don_vi',
        'ty_le_quy_doi',
        'gia_ban_don_vi',
        'ban_truc_tiep',
        'la_don_vi_co_ban',
    ];

}
