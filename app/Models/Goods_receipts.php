<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Goods_receipts extends Model
{
    use HasFactory;

    public $guarded = [];

    public function related()
    {
        return $this->morphTo();
    }

    public function invoiceable()
    {
        return $this->morphTo();
    }

    public function items()
    {
        return $this->hasMany(Goods_receipts_items::class, 'goods_receipt_id');
    }
}
