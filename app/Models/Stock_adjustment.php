<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock_adjustment extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function storeHouse(){
        return $this->belongsTo(StoreHouse::class, 'store_house_id');
    }

    public function items(){
        return $this->hasMany(Stock_adjustment_items::class, 'stock_adjustment_id');
    }

    public function user(){
        return $this->belongsTo(User::class, 'created_by');
    }

}
