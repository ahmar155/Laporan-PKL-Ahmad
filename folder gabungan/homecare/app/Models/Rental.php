<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    protected $fillable = [
        'product_id', 
        'login_id', 
        'tanggal_sewa', 
        'tanggal_kembali', 
        'status'
        ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
