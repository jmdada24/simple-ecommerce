<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    //
    use SoftDeletes;
    use HasFactory;

    protected $fillable = [
        'name' ,
        'description',
        'price',
        'stock_quantity',
        'category',
        'image_url',
        
    ];

    // public function inventoryLogs(): HasMany{
    //     return $this->hasMany(InventoryLog::class);

    // }

}
