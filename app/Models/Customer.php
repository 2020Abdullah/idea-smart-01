<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Customer extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $appends = ['balance'];

    public function account()
    {
        return $this->morphOne(Account::class, 'accountable');
    }

    public function invoices()
    {
        return $this->hasMany(CustomerInvoices::class, 'customer_id');
    }

    public function paymentTransactions()
    {
        return $this->morphMany(paymentTransaction::class, 'related');
    }

    public function dues()
    {
        return $this->morphOne(Due::class, 'debtable');
    }

    public function movements(){
        return $this->morphMany(Stock_movement::class, 'related');
    }

    public function debts(){
        return $this->morphOne(ExternalDebts::class, 'debtable');
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function goodsReceipts()
    {
        return $this->morphMany(Goods_receipts::class, 'related');
    }

    public function getInvoicesExpensesTotal()
    {
        return Exponse::where('expenseable_type', CustomerInvoices::class)
            ->where('effect_cost', 'customer')
            ->whereHasMorph(
                'expenseable',
                [CustomerInvoices::class],
                function ($q) {
                    $q->where('customer_id', $this->id)
                    ->where('type', '!=', 'cash'); 
                }
            )
            ->sum(DB::raw('ABS(amount)'));
    }

    public function getInvoicesDiscountTotal()
    {
        return (float) $this->invoices()->sum('discount_amount');
    }

    public function getBalanceAttribute()
    {
        // إجمالي الفواتير
        $totalInvoices = (float) $this->invoices()
            ->where('type', '!=', 'cash')
            ->sum('final_total');
    
        // إجمالي الخصومات
        $totalDiscounts = (float) $this->getInvoicesDiscountTotal();
    
        // التكاليف اللي على العميل فقط
        $totalCustomerExpenses = (float) $this->getInvoicesExpensesTotal();
    
        // المدفوعات
        $totalPayments = (float) $this->paymentTransactions()->sum('amount');
    
        return $totalInvoices
             + $totalDiscounts
             - $totalDiscounts
             + $totalCustomerExpenses
             - $totalPayments;
    }

    protected static function booted()
    {
        static::created(function ($customer) {
            $customer->account()->create([
                'name'     => 'حساب عميل: ' . $customer->name,
                'type' => 'Supplier',
            ]);
        });
    }
}
