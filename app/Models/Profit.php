<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profit extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $appends = ['account_name', 'item_name'];

    public function ProfitItem()
    {
        return $this->belongsTo(ProfitItem::class, 'profit_item_id');
    }

    public function invoice()
    {
        return $this->belongsTo(CustomerInvoices::class, 'customer_invoice_id');
    }

    public function account()
    {
        return $this->belongsTo(Account::class, 'account_id');
    }

    public function getAccountNameAttribute()
    {
        return $this->account->name;
    }

    public function getItemNameAttribute()
    {
        return $this->ProfitItem->name;
    }


}
