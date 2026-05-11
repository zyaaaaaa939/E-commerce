<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'jumlah',
        'total_harga',
        'status_pembayaran'
    ];

    // relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // relasi ke product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    public function orderUpdates()
    {
        return $this->hasMany(OrderUpdate::class);
    }
}
