<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $appends = [
        'balance',
        'total_purchase',
        'total_sales',
        'total_payments',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    public function account()
    {
        return $this->morphOne(Account::class, 'accountable');
    }

    public function invoices()
    {
        return $this->hasMany(Supplier_invoice::class, 'supplier_id');
    }

    public function sales()
    {
        return $this->hasMany(CustomerInvoices::class, 'supplier_id');
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'supplier_price_mappings')
            ->withPivot(['category_id', 'price'])
            ->withTimestamps();
    }

    public function prices()
    {
        return $this->hasMany(SupplierPriceMapping::class, 'supplier_id');
    }

    public function paymentTransactions()
    {
        return $this->morphMany(paymentTransaction::class, 'related');
    }

    public function relatedPayments()
    {
        return $this->paymentTransactions();
    }

    public function dues()
    {
        return $this->morphOne(Due::class, 'debtable');
    }

    public function debts()
    {
        return $this->morphOne(ExternalDebts::class, 'debtable');
    }

    public function movements()
    {
        return $this->morphMany(Stock_movement::class, 'related');
    }

    public function related()
    {
        return $this->morphOne(Stock_movement::class, 'related');
    }

    public function goodsReceipts()
    {
        return $this->morphMany(Goods_receipts::class, 'related');
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    /**
     * إجمالي المشتريات الآجلة فقط
     */
    public function getTotalPurchaseAttribute()
    {
        return $this->invoices()
            ->where('invoice_type', '!=', 'cash')
            ->sum('total_amount_invoice');
    }

    /**
     * إجمالي المبيعات للمورد
     */
    public function getTotalSalesAttribute()
    {
        return $this->sales()
            ->sum('final_total');
    }

    /**
     * إجمالي المدفوعات للمورد
     */
    public function getTotalPaymentsAttribute()
    {
        return $this->paymentTransactions()
            ->sum('amount');
    }

    /**
     * الرصيد النهائي
     *
     * موجب = للمورد فلوس عندنا
     * سالب = علينا فلوس للمورد
     */
    public function getBalanceAttribute()
    {
        return (
            $this->total_payments
            + $this->total_sales
            - $this->total_purchase
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Events
    |--------------------------------------------------------------------------
    */

    protected static function booted()
    {
        static::created(function ($supplier) {

            $supplier->account()->create([
                'name' => 'حساب مورد: ' . $supplier->name,
                'type' => 'Supplier',
            ]);

        });
    }
}