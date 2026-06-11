<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    // Kaydedilmesine izin verilen alanlar
    protected $fillable = [
        'name',
        'stock_quantity',
        'critical_stock',
        'purchase_price',
        'sales_type',
        'is_active',
        'retail_sale_price',
        'spot_sale_price',
        'expiry_date',
    ];

    // Daha önce yazdığımız kâr hesaplama fonksiyonu burada durabilir
    public function calculateTargetPrice($profitPercentage)
    {
        return $this->purchase_price * (1 + ($profitPercentage / 100));
    }
}