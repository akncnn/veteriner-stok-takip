<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'user_id',
        'customer_name',
        'medicine_id',
        'quantity',
        'sale_price',
        'profit',
        'profit_margin_percentage'
    ];
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
    // Satışın hangi ilaca ait olduğunu bağlayalım
    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }
    protected static function booted()
    {
        // Bir satış silindiğinde stoğu otomatik olarak geri yükle
        static::deleted(function ($sale) {
            $sale->medicine->increment('stock_quantity', $sale->quantity);
        });
    }
}