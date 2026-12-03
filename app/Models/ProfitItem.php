<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProfitItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    public function profits(){
        return $this->hasMany(Profit::class, 'profit_item_id');
    }
}
