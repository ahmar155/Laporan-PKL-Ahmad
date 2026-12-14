<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rodaempat extends Model
{
    protected $fillable = [
        'image',
        'title',
        'description',
        'price',
        'stock'
    ];
}
