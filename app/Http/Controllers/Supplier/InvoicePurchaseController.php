<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Invoices\supplierInvoiceRequest;
use App\Http\Requests\PaymentInvoiceRequest;
use App\Models\Account_transactions;
use App\Models\App;
use App\Models\Category;
use App\Models\CustomerInvoices;
use App\Models\Exponse;
use App\Models\ExponseItem;
use App\Models\ExternalDebts;
use App\Models\InvoiceProductCost;
use App\Models\paymentTransaction;
use App\Models\Product;
use App\Models\Profit;
use App\Models\ProfitItem;
use App\Models\Size;
use App\Models\Stock;
use App\Models\Stock_movement;
use App\Models\StoreHouse;
use App\Models\Supplier;
use App\Models\Supplier_invoice;
use App\Models\SupplierPriceMapping;
use App\Models\Unit;
use App\Models\Wallet;
use App\Models\Warehouse;
use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Mpdf\Mpdf;
use Illuminate\Support\Str;

class InvoicePurchaseController extends Controller
{
    protected $user_id;

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (auth()->check()) {
                $this->user_id = auth()->user()->id; 
            } else {
                $this->user_id = null;
                auth()->logout();
            }
            return $next($request);
        });
    }
    
    public function index()
    {
        $data['invoices_list'] = Supplier_invoice::orderBy('invoice_date', 'desc')->paginate(100);
        $data['warehouse_list'] = Warehouse::all();
        return view('suppliers.invoices.index', $data);
    }
    
 
    public function add($id = null)
    {
        $data['wallet_list'] = Wallet::all();
        if ($id) {
            $data['supplier'] = Supplier::findOrFail($id);
        } else {
            $data['suppliers_list'] = Supplier::all();
        }
        $data['main_categories'] = Category::whereNull('parent_id')->get();
        $data['exponse_list'] = ExponseItem::all();

        return view('suppliers.invoices.add', $data);
    }

    public function edit($id){
        $data['wallet_list'] = Wallet::all();
        $data['invoice'] = Supplier_invoice::findOrFail($id);
        $data['suppliers_list'] = Supplier::all();
        $data['finalCategories'] = Category::doesntHave('children')->get();
        $data['products'] = Product::with('category')->get();
        $data['units'] = Unit::all();
        $data['sizes'] = Size::all();
        $data['exponse_list'] = ExponseItem::all();
        return view('suppliers.invoices.edit', $data);
    }

    public function show($code){
        $invoice = Supplier_invoice::withTrashed()
        ->with([
            'supplier',
            'costs.expenseItem',
            'items.product.category',
            'items.unit'
        ])
        ->where('invoice_code', $code)
        ->firstOrFail();
        $app = App::latest()->first();
        return view('suppliers.invoices.show', compact('invoice', 'app'));
    }


    public function store(supplierInvoiceRequest $request)
    {
        DB::beginTransaction();
        try {

            if ($request->invoice_type === 'opening_balance') {
                $exists = Supplier_invoice::where([
                    'supplier_id' => $request->supplier_id,
                    'invoice_type' => $request->invoice_type,
                ])->exists();
            
                if ($exists) {
                    return response()->json([
                        'success' => false,
                        'message' => 'هذا المورد لديه رصيد افتتاحي من قبل'
                    ], 200);
                }
            }
            

            $warehouse = Warehouse::where('is_default', 1)->first();
            $total_amount_invoice = $this->normalizeNumber($request->total_amount_invoice);
            $cost_price = $this->normalizeNumber($request->additional_cost);
            $wallet = Wallet::where('id', $request->wallet_id)->first();

            if($wallet == null){
                $wallet = Wallet::where('is_default', 1)->first();
            }

            // 1. تسجيل الفاتورة
            $invoice = new Supplier_invoice();
            $invoice->supplier_id = $request->supplier_id;
            $invoice->invoice_code = $this->generateNum();
            $invoice->invoice_date = $request->invoice_date;
            $invoice->invoice_type = $request->invoice_type;
            $invoice->total_amount_invoice = $total_amount_invoice;
            $invoice->cost_price = $cost_price;
            $invoice->notes = $request->notes;
            $invoice->wallet_id = $wallet->id;
            $invoice->user_id = $this->user_id;
            if($request->invoice_type != 'cash'){
                $invoice->invoice_staute = 0;
            }
            else {
                $invoice->invoice_staute = 1;
                $invoice->paid_amount = $total_amount_invoice;
            }
            $invoice->save();

            if ($invoice->invoice_type != 'cash') {
                $this->addInvoiceToDue($invoice);    
            }
            else {
                Account_transactions::create([
                    'account_id' => $warehouse->account->id,
                    'wallet_id' => $request->wallet_id,
                    'direction'  => 'out',
                    'amount'     => -$total_amount_invoice,
                    'transaction_type' => 'purchase',
                    'related_type' => Supplier::class,  
                    'related_id' => $request->supplier_id,
                    'description' => $request->notes ?? 'دفع فاتورة مورد كاش',
                    'source_code' => $invoice->invoice_code,
                    'date' => $invoice->invoice_date,
                    'user_id'        => $this->user_id,
                ]);    
            }
            
            // إضافة التكاليف وحركات المخزن
            $this->updateCost($request, $invoice);

            // تحديث حالة الفواتير ورصيد المورد أولاً بأول
            $this->updateInvoiceState($request);

            // تحديث المخزون
            $this->updateStock($request, $invoice);

            DB::commit();
    
            return response()->json([
                'success' => true,
                'message' => 'تم حفظ الفاتورة بنجاح',
                'redirect' => route('supplier.account.show', ['id' => $request->supplier_id, 'tab' => 'invoices'])
            ]);
    
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function update(supplierInvoiceRequest $request)
    {
        DB::beginTransaction();
        try {
            $total_amount_invoice = $this->normalizeNumber($request->total_amount_invoice);
            $cost_price = $this->normalizeNumber($request->additional_cost);
            $wallet = Wallet::where('id', $request->wallet_id)->first();
            if($wallet == null){
                $wallet = Wallet::where('is_default', 1)->first();
            }

            // 1. تحديث الفاتورة
            $invoice = Supplier_invoice::findOrFail($request->id);
            $invoice->invoice_date = $request->invoice_date;
            $invoice->total_amount_invoice = $total_amount_invoice;
            $invoice->cost_price = $cost_price;
            $invoice->notes = $request->notes;
            $invoice->wallet_id = $wallet->id;
            if($request->invoice_type != 'cash'){
                $invoice->invoice_staute = 0;
            }
            else {
                $invoice->invoice_staute = 1;
                $invoice->paid_amount = $total_amount_invoice;
            }
            $invoice->save();

            // تحديث قيمة الفاتورة في الخزنة

            if ($invoice->invoice_type != 'cash') {
                $this->addInvoiceToDue($invoice);    
            }
            else {
                Account_transactions::where('source_code', $invoice->invoice_code)->update([
                    'amount' => -$total_amount_invoice,
                    'date' => $invoice->invoice_date,
                ]);
            }

            // إضافة التكاليف وحركات المخزن
            $this->updateCost($request, $invoice);

            // تحديث حالة الفواتير ورصيد المورد أولاً بأول
            $this->updateInvoiceState($request);

            // تحديث المخزون
            $this->updateStock($request, $invoice);

            DB::commit();
    
            return response()->json([
                'success' => true,
                'message' => 'تم حفظ الفاتورة بنجاح',
                'redirect' => route('supplier.account.show', ['id' => $request->supplier_id, 'tab' => 'invoices'])
            ]);
    
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }    

    protected function updateStock($request, $invoice)
    {
        $invoice_items = $request->input('items');
    
        if (!$invoice_items || !is_array($invoice_items)) {
            return;
        }
    
        // ==================== حذف الأصناف القديمة ====================
        $invoice->items()->delete();
        Stock_movement::where('source_code', $invoice->invoice_code)->delete();
        InvoiceProductCost::where('supplier_invoice_id', $invoice->id)->orWhereNull('stock_id')->delete();
        Stock::whereDoesntHave('movements')
        ->delete();

        // ==================== التعامل مع كل صنف ====================
        foreach ($invoice_items as $item) {
            $unit = Unit::findOrFail($item['unit_id']);

            // لو وحدة الطول وداخل طول × عدد
            if ($unit->symbol === 'cm') {
                $quantity_to_add = $item['length'] * $item['quantity'] * $unit->conversion_factor;
            }
            else {
                $quantity_to_add = $item['quantity'] * $unit->conversion_factor;
            }

            // حفظ الأصناف في فاتورة المورد
            $invoice->items()->create([
                'supplier_invoice_id' => $invoice->id,
                'category_id'         => $item['category_id'],
                'product_id'          => $item['product_id'],
                'unit_id'             => $item['unit_id'],
                'size'                => $item['size'] ?? null,
                'quantity'            => $item['quantity'],
                'pricePerMeter'       => $item['pricePerMeter'] ?? 0,
                'length'              => $item['length'] ?? 0,
                'purchase_price'      => $this->normalizeNumber($item['purchase_price']),
                'cost_stock'      => $this->normalizeNumber($item['cost_stock']),
                'total_price'         => $this->normalizeNumber($item['total_price']),
            ]);

            // لحام أم توريد 
            $category = Category::find($item['category_id']);

            if ($category && str_contains($category->name, 'لحام')) {
                $store = StoreHouse::where('type', 'la7amat')->first();
            } else {
                $store = StoreHouse::where('type', 'toridate')->first();
            }

            // إنشاء ستوك جديد
            if($unit->symbol === 'cm'){
                $stock = Stock::firstOrCreate(
                    [
                        'category_id' => $item['category_id'],
                        'product_id'  => $item['product_id'],
                        'size'  => $item['size'] ?? 0,
                        'store_house_id'  => $store->id,
                    ],
                    [
                        'unit_id' => $item['unit_id'],
                        'length'  =>    0,
                        'store_house_id'  => $store->id,
                        'date'            => $request->invoice_date,
                        'user_id'         => $this->user_id,
                    ]
                );
            }
            else {
                $stock = Stock::firstOrCreate(
                    [
                        'category_id' => $item['category_id'],
                        'product_id'  => $item['product_id'],
                        'size'  => $item['size'],
                        'length'  =>   $item['length'],
                        'store_house_id'  => $store->id,
                    ],
                    [
                        'unit_id' => $item['unit_id'],
                        'store_house_id'  => $store->id,
                        'date'            => $request->invoice_date,
                        'user_id'         => $this->user_id,
                    ]
                );
            }

            // إنشاء حركة ستوك 

            $stock_move = Stock_movement::create(
                [
                    'related_type' => Supplier::class,
                    'related_id'   => $request->supplier_id,
                    'type'         => 'in',
                    'quantity'     => $quantity_to_add,
                    'note'         => 'فاتورة مشتريات',
                    'date'         => $invoice->invoice_date,
                    'user_id'      => $this->user_id,
                    'source_code' => $invoice->invoice_code,
                    'stock_id'    => $stock->id,
                ]
            );

            // وضع سعر تكلفة الصنف وحفظه + حفظ السعر في قائمة السعر
            if($unit->symbol === 'cm'){
                
                InvoiceProductCost::updateOrCreate(
                    [
                        'supplier_invoice_id' => $invoice->id,
                        'stock_id'            => $stock->id,
                    ],
                    [
                        'base_cost'   => $this->normalizeNumber($item['pricePerMeter']),
                        'cost_share'  => $this->normalizeNumber($item['cost_stock']),
                        'source_code' => $invoice->invoice_code,
                        'date'        => $invoice->invoice_date,
                    ]
                );
            }
            else {
                
                InvoiceProductCost::updateOrCreate(
                    [
                        'supplier_invoice_id' => $invoice->id,
                        'stock_id'            => $stock->id,
                    ],
                    [
                        'base_cost'   => $this->normalizeNumber($item['purchase_price']),
                        'cost_share'  => $this->normalizeNumber($item['cost_stock']),
                        'source_code' => $invoice->invoice_code,
                        'date'        => $invoice->invoice_date,
                    ]
                );
            }
            SupplierPriceMapping::updateOrCreate(
                [
                    'supplier_id' => $request->supplier_id,
                    'category_id' => $item['category_id'],
                    'product_id'  => $item['product_id'],
                ],
                [
                    'price' => $this->normalizeNumber($item['purchase_price']),
                ]
            );
        }
    }
    

    protected function generateNum()
    {
        return DB::transaction(function () {

            $year = date('Y');

            $lastInvoice = Supplier_invoice::where('invoice_code', 'like', 'SU-' . $year . '%')
                ->lockForUpdate() 
                ->orderByDesc('id')
                ->first();

            if ($lastInvoice) {
                $lastNumber = (int) str_replace('SU-' . $year, '', $lastInvoice->invoice_code);
                $newNumber = $lastNumber + 1;
            } else {
                $newNumber = 1;
            }

            return 'SU-' . $year . $newNumber;
        });
    }

    protected function normalizeNumber($number, $max = 9999999999999.99)
    {
        // إزالة الفواصل وتحويل لعدد
        $value = (float) str_replace(',', '', trim($number));
    
        // لو القيمة سالبة، نعيدها صفر
        if ($value < 0) {
            $value = 0;
        }
    
        // تحديد الحد الأقصى حتى لا يحدث Overflow
        if ($value > $max) {
            $value = $max;
        }
    
        // إرجاع الرقم مع خانتين عشريتين فقط
        return round($value, 2);
    }
    

    protected function updateCost($request, $invoice)
    {
        $costs = $request->input('costs');
        $default_warehouse = Warehouse::where('is_default', 1)->first();
        $default_wallet = Wallet::where('is_default', 1)->first();

        if ($costs && is_array($costs)) {
            // امسح التكاليف القديمة كلها
            $invoice->costs()->delete();

            // أضف التكاليف الجديدة
            foreach ($costs as $cost) {
                $invoice->costs()->create([
                    'expense_item_id' => $cost['exponse_id'],
                    'account_id'      => $default_warehouse->account->id,
                    'amount'          => -$this->normalizeNumber($cost['amount']),
                    'note'            => $cost['note'] ?? 'تكاليف إضافية علي الخزنة',
                    'date'            => $cost['date'] ?? $invoice->invoice_date,
                    'source_code'     => $invoice->invoice_code,
                    'user_id'     => $this->user_id,
                ]);
            }

            // تحديث أو إنشاء معاملة مالية
            if ($invoice->transaction) {
                $invoice->transaction()->update([
                    'amount' => -$this->normalizeNumber($request->additional_cost),
                    'exponse_item_id'      => $cost['exponse_id'],
                ]);
            } else {
                Account_transactions::create([
                    'account_id'       => $default_warehouse->account->id,
                    'direction'        => 'out',
                    'wallet_id'        => $default_wallet->id,
                    'amount'           => -$this->normalizeNumber($request->additional_cost),
                    'transaction_type' => 'expense',
                    'related_type'     => Supplier_invoice::class,
                    'related_id'       => $invoice->id,
                    'description'      => $request->notes ?? 'مصروفات فواتير توريد',
                    'source_code'      => $invoice->invoice_code,
                    'exponse_item_id'      => $cost['exponse_id'],
                    'date'             => $invoice->invoice_date,
                    'user_id'             => $this->user_id,
                ]);
            }

        } 
        else {
            // لو مفيش تكاليف → احذف الترانزكشن لو موجود
            $transaction = Account_transactions::where('source_code', $invoice->invoice_code)->first();
            if ($transaction) {
                $transaction->delete();
            }
        }
    }


    protected function addInvoiceToDue(Supplier_invoice $invoice)
    {
        $supplier = $invoice->supplier;

        // حساب المبلغ الإجمالي الجديد للفاتورة
        $newInvoiceAmount = $this->normalizeNumber($invoice->total_amount_invoice);

        // جلب أو إنشاء المستحق الحالي للمورد
        $due = $supplier->dues()->firstOrCreate(
            [
                'debtable_id' => $supplier->id,
                'debtable_type' => Supplier::class,
            ],
            [
                'description' => 'مستحق على المورد',
                'amount' => 0,
                'paid_amount' => 0,
                'due_date' => now(),
                'status' => 0,
                'user_id' => $this->user_id,
            ]
        );

        // التحقق مما إذا كانت الفاتورة معدّلة بالفعل (أي كانت لها قيمة سابقة)
        $oldInvoiceAmount = 0;
        if ($invoice->wasChanged('total_amount_invoice')) {
            $original = $invoice->getOriginal('total_amount_invoice');
            $oldInvoiceAmount = $this->normalizeNumber($original);
        }

        // حساب الفرق بين القيمة القديمة والجديدة لتعديل المستحقات فقط بالفرق
        $difference = $newInvoiceAmount - $oldInvoiceAmount;

        // تحديث المبلغ الإجمالي للمستحقات
        $due->update([
            'amount' => $due->amount + $difference,
            'remaining' => ($due->amount + $difference) - $due->paid_amount,
        ]);
    }

    protected function updateInvoiceState($request)
    {
        $supplier = Supplier::findOrFail($request->supplier_id);
    
        // مجموع المدفوعات المتاحة
        $available = $this->normalizeNumber(
            $supplier->paymentTransactions()->sum(DB::raw('ABS(amount)'))
        );
    
        // معالجة الفواتير على دفعات لتجنب استهلاك الذاكرة
        Supplier_invoice::where('supplier_id', $supplier->id)
            ->where('invoice_type', '!=', 'cash')
            ->orderBy('invoice_date', 'asc')
            ->chunkById(500, function ($invoices) use (&$available, $supplier) {

            foreach ($invoices as $invoice) {

                $invoiceAmount = $this->normalizeNumber($invoice->total_amount_invoice);

                // جلب الدين الحالي إذا وجد
                $debt = $invoice->debts()->first();

                // لا يوجد مبلغ متاح بعد الآن
                if ($available <= 0) {
                    if (!$debt) {
                        $invoice->debts()->create([
                            'description' => 'دين كامل على الفاتورة للمورد ' . $supplier->name,
                            'amount'      => -$invoiceAmount,
                            'paid'        => 0,
                            'remaining'   => $invoiceAmount,
                            'is_paid'     => 0,
                            'date'        => $invoice->invoice_date,
                            'user_id'     => $this->user_id,
                        ]);
                    } else {
                        $debt->update([
                            'amount'    => -$invoiceAmount,
                            'paid'      => 0,
                            'remaining' => $invoiceAmount,
                            'is_paid'   => 0,
                        ]);
                    }
                    $invoice->update(['paid_amount' => 0, 'invoice_staute' => 0]);
                    continue;
                }

                // دفع كامل
                if ($available >= $invoiceAmount) {
                    $invoice->update(['paid_amount' => $invoiceAmount, 'invoice_staute' => 1]);
                    if ($debt) {
                        $debt->delete();
                    }
                    $available -= $invoiceAmount;
                    continue;
                }

                // دفع جزئي
                if ($available > 0 && $available < $invoiceAmount) {
                    $paidNow = $available;
                    $invoice->update(['paid_amount' => $paidNow, 'invoice_staute' => 2]);

                    if ($debt) {
                        $debt->update([
                            'amount'    => -$invoiceAmount,
                            'paid'      => $paidNow,
                            'remaining' => $invoiceAmount - $paidNow,
                            'is_paid'   => 0,
                        ]);
                    } else {
                        $invoice->debts()->create([
                            'description' => 'دين جزئي على الفاتورة للمورد ' . $supplier->name,
                            'amount'      => -$invoiceAmount,
                            'paid'        => $paidNow,
                            'remaining'   => $invoiceAmount - $paidNow,
                            'is_paid'     => 0,
                            'date'        => $invoice->invoice_date,
                            'user_id'     => $this->user_id,
                        ]);
                    }

                    $available = 0;
                    continue;
                }
            }
            if ($available > 0) {
                $supplier->dues()->updateOrCreate(
                    ['debtable_id' => $supplier->id, 'debtable_type' => Supplier::class],
                    [
                        'description' => 'مستحقات لنا عند المورد',
                        'amount'      => $available,
                        'paid_amount' => 0,
                        'due_date'        => now(),
                        'status'        => 0,
                        'user_id'     => $this->user_id,
                    ]
                );
            } else {
                $supplier->dues()->delete();
            }
        });
    }
    
    public function download($id){
        $invoice = Supplier_invoice::findOrFail($id);
        $app = App::latest()->first();

        $html = view('suppliers.invoices.invoice-pdf', compact('invoice', 'app'))->render();

        // إعداد mPDF بدعم RTL واللغة العربية
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'default_font' => 'dejavusans',
            'default_font_size' => 12
        ]);

        $mpdf->WriteHTML($html);

        return response($mpdf->Output('invoice_'.$invoice->invoice_code.'.pdf', 'I'), 200)
            ->header('Content-Type', 'application/pdf');
    }

    protected function generateUniquePaymentCode()
    {
        do {
            // مثال: PAY-20251015-XXXXX (التاريخ + رقم عشوائي)
            $code = 'PAY-' . date('Ymd') . '-' . strtoupper(Str::random(5));
        } while (paymentTransaction::where('code', $code)->exists());

        return $code;
    }

    public function payment(PaymentInvoiceRequest $request){
        $supplier = Supplier::findOrFail($request->supplier_id);
        $warehouse = Warehouse::where('id', $request->warehouse_id)->first();
    
        $amount = $this->normalizeNumber($request->amount);

        $paymentCode = $this->generateUniquePaymentCode();
        
        // تسجيل دفعة للمورد
        paymentTransaction::create([
            'code' => $paymentCode,
            'related_type' => Supplier::class,
            'related_id' => $supplier->id,
            'direction' => 'out',
            'amount' => $amount,
            'payment_date' => $request->payment_date ?? now()->toDateString(),
            'wallet_id' => $request->wallet_id,
            'description' => $request->description ?? 'دفعة من المورد',
            'user_id'        => $this->user_id,
        ]);

        // تسجيل حركة معاملة في الخزنة
        Account_transactions::create([
            'source_code' => $paymentCode,
            'account_id' => $warehouse->account->id,
            'direction'  => 'out',
            'wallet_id'     => $request->wallet_id,
            'amount'     => -$amount,
            'transaction_type' => 'payment',
            'related_type' => Supplier::class,  
            'related_id' => $supplier->id,
            'description' => $request->description ?? 'دفعة من المورد',
            'date' => $request->payment_date ?? now()->toDateString(),
            'user_id'        => $this->user_id,
        ]);
        

        $this->updateInvoiceState($request);
        return redirect()->route('supplier.account.show', ['id' => $request->supplier_id, 'tab' => 'payments'])->with('success', 'تم دفع الدفعة بنجاح');
    }  

    public function paymentUpdate(Request $request){
        // 1. تحديث بيانات الدفعة 
        $pay = paymentTransaction::findOrFail($request->payment_id);
        $pay->amount = -$request->amount;
        $pay->payment_date = $request->payment_date;
        $pay->description = $request->description;
        $pay->save();

        // 2. تحديث حركات المعاملة في الخزنة 
        $transaction = Account_transactions::where('source_code', $pay->code)->first();
        $transaction->amount = $pay->amount;
        $transaction->date = $request->payment_date;
        $transaction->description = $request->description;
        $transaction->save();

        
        // 3. تحديث الفواتير بعد تحديث الدفعة
        $this->updateInvoiceState($request);


        return redirect()->route('supplier.account.show', ['id' => $request->supplier_id, 'tab' => 'payments'])->with('success', 'تم تحديث الدفعة بنجاح');
    }  

    public function paymentDelete(Request $request){
        // 1. بيانات الدفعة 
        $pay = paymentTransaction::findOrFail($request->payment_id);

        // 2. حذف حركة المعاملة في الخزنة 
        $transaction = Account_transactions::where('source_code', $pay->code)->first();
        
        $transaction->delete();

        // 3. حذف الدفعة
        $pay->delete();

        // 3. تحديث الفواتير بعد حذف الدفعة
        $this->updateInvoiceState($request);

        return redirect()->route('supplier.account.show', ['id' => $request->supplier_id, 'tab' => 'payments'])->with('success', 'تم حذف الدفعة بنجاح');
    }  

    public function filter(Request $request){
        $query = Supplier_invoice::query()->where('user_id', $this->user_id);

        if ($request->filled('searchText')) {
            $searchText = $request->searchText;
    
            $query->where(function ($q) use ($searchText) {
                $q->where('invoice_code', 'like', '%' . $searchText . '%')
                  ->orWhereHas('supplier', function($q2) use ($searchText) {
                      $q2->where('name', 'like', '%' . $searchText . '%');
                  });
            });
        }
        
        if ($request->filled('start_date')) {
            $query->whereDate('invoice_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('invoice_date', '<=', $request->end_date);
        }

        $invoices_list = $query->orderBy('invoice_date', 'desc')->paginate(100);

        return view('suppliers.invoices.invoice_table', ['invoices_list' => $invoices_list])->render();
    }

    public function filterBySupplier(Request $request)
    {
        $query = Supplier_invoice::query()
            ->where('supplier_id', $request->supplier_id); 
        if ($request->filled('searchCode')) {
            $query->where('invoice_code', $request->searchCode);
        }
    
        if ($request->filled('invoice_type')) {
            $query->where('invoice_type', $request->invoice_type);
        }
    
        if ($request->filled('invoice_staute')) {
            if ($request->invoice_staute === 'unpaid') {
                $query->where(function ($q) {
                    $q->where('invoice_staute', 0)
                      ->orWhere('invoice_staute', 2);
                });
            } else {
                $query->where('invoice_staute', $request->invoice_staute);
            }
        }
    
        if ($request->filled('start_date')) {
            $query->whereDate('invoice_date', '>=', $request->start_date);
        }
    
        if ($request->filled('end_date')) {
            $query->whereDate('invoice_date', '<=', $request->end_date);
        }
    
        $invoices_list = $query->orderBy('invoice_date', 'desc')->paginate(100);
    
        return view('suppliers.invoices.invoice_table', [
            'invoices_list' => $invoices_list
        ])->render();
    }
    

    public function deleteInv(Request $request)
    {
        DB::beginTransaction();
        try {
            $invoice = Supplier_invoice::findOrFail($request->id);
            $supplier = Supplier::findOrFail($request->supplier_id);
            $warehouse = Warehouse::where('is_default' , 1)->first();
    
            // حذف الدين أو المعاملة المالية حسب حالة الفاتورة
            if ($invoice->debts) {
                $invoice->debts()->delete();
            } else {
                $invoice->transaction()->create([
                    'account_id' => $warehouse->account->id,
                    'direction' => 'in',
                    'wallet_id' => $invoice->wallet_id,
                    'transaction_type' => 'refund',
                    'amount' => $invoice->total_amount_invoice,
                    'related_type' => Supplier::class,
                    'related_id' => $supplier->id,
                    'description' => 'مرتجع',
                    'source_code' => $invoice->invoice_code,
                    'date' => now(),
                    'user_id'        => $this->user_id,
                ]);
                $supplier->paymentTransactions()->delete();
            }

            // حذف حركة الستوك المتعلقة بالفاتورة
            Stock_movement::where('source_code', $invoice->invoice_code)->delete();

            // التأكد أن stock ليس فيه اى حركات سابقة لو فيه يمسحه 
            foreach($invoice->items() as $index => $item){
                $stock = Stock::where([
                    'category_id' => $item['category_id'],
                    'product_id'  => $item['product_id'],
                    'length'      => $item['length'],
                    'size'       => $item['size'],
                ])->first();

                if($stock->movements()->count() === 0){
                    $stock->delete();
                }
            }

            // حذف البضاعة 
            InvoiceProductCost::where('supplier_invoice_id', $invoice->id)->delete();

            // حذف التكاليف 
            $invoice->costs()->delete();

            // حذف الفاتورة نفسها
            $invoice->delete();

            // لو المورد ليس له اى فاتورة يتم مسح قائمة الأسعار الخاصة به كاملة
            if($supplier->invoices()->count() == 0){
                $supplier->prices()->delete();
            }

            DB::commit();
    
            return redirect()->route('supplier.account.show', $supplier->id)
                             ->with('success', 'تم حذف الفاتورة وتحديث الإستوك بنجاح');
    
        } catch (\Exception $e) {
            DB::rollBack();
            return $e->getMessage();
        }
    }

    public function returnedInvoices(){
        $invoices_list = Supplier_invoice::onlyTrashed()->where('user_id', $this->user_id)->orderBy('deleted_at', 'desc')->paginate(100);
        return view('suppliers.invoices.returned', compact('invoices_list'));
    }

    public function filterReturn(Request $request){
        $query = Supplier_invoice::onlyTrashed()->where('user_id', $this->user_id);

        if ($request->filled('searchText')) {
            $searchText = $request->searchText;
    
            $query->where(function ($q) use ($searchText) {
                $q->where('invoice_code', 'like', '%' . $searchText . '%')
                  ->orWhereHas('supplier', function($q2) use ($searchText) {
                      $q2->where('name', 'like', '%' . $searchText . '%');
                  });
            });
        }
        
        if ($request->filled('start_date')) {
            $query->whereDate('invoice_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('invoice_date', '<=', $request->end_date);
        }

        $invoices_list = $query->orderBy('deleted_at', 'desc')->paginate(100);

        return view('suppliers.invoices.invoice_return_table', ['invoices_list' => $invoices_list])->render();
    }

    /*  
        تحديث إمكانية عمل فاتورة مبيعات للموردين 
        =============================
    */

    public function addSales(Request $request){
        $id = $request->id;
        $data['wallets'] = Wallet::all();
        if ($id) {
            $data['supplier'] = Supplier::findOrFail($id);
        } else {
            $data['suppliers_list'] = Supplier::all();
        }
        $data['main_categories'] = Category::whereNull('parent_id')->get();
        $data['exponse_list'] = ExponseItem::all();

        if($request->tab === 'toridate'){
            return view('suppliers.pages.toridate.add', $data);
        }
        return view('suppliers.pages.la7amat.add', $data);
    }

    public function storeSales(Request $request){
         DB::beginTransaction();
        try {
            $code = $this->generateNum();
            // 1. تسجيل الفاتورة 
            $invoice = new CustomerInvoices();
            $invoice->supplier_id = $request->supplier_id;
            $invoice->sequence = (int) substr($code, 3);
            $invoice->code = $this->generateNum();
            $invoice->date = $request->date;
            $invoice->type = $request->invoice_type;
            $invoice->category = $request->category;
            $invoice->staute = 0;
            $final_total = 0;
            $additional_cost = $this->normalizeNumber($request->additional_cost);
            $invoice->cost_price = $additional_cost;
    
            // جهز أرقام الدخول التي قد تأتي من الواجهة (مع تطبيع)
            $inv_total_num = $this->normalizeNumber($request->inv_total ?? 0);
            $start_balance_num = $this->normalizeNumber($request->start_Balance ?? 0);
            $total_profit = $this->normalizeNumber($request->total_profit ?? 0);

            //  حساب الخصم (اختياري)
            if ($request->has('enable_discount') && $request->enable_discount) {
                $invoice->discount_type = $request->discount_type;
                $invoice->discount_value = $this->normalizeNumber($request->discount_value ?? 0);
    
                $discount_value_num = $this->normalizeNumber($request->discount_value ?? 0);
    
                if ($invoice->discount_type === '%') {
                    $invoice->discount_amount = $this->normalizeNumber($inv_total_num * ($discount_value_num / 100));
                } else {
                    $invoice->discount_amount = $this->normalizeNumber($discount_value_num);
                }
    
                $final_total = $this->normalizeNumber($inv_total_num - $invoice->discount_amount);
            } else {
                // لا يوجد خصم
                $invoice->discount_type = null;
                $invoice->discount_value = 0;
                $invoice->discount_amount = 0;
                $final_total = $this->normalizeNumber($inv_total_num);
            }
    
            // في حالة الرصيد الافتتاحي (يعطي أولوية للقيمة start_Balance)
            if ($request->invoice_type == 'opening_balance') {
                $final_total = $this->normalizeNumber($start_balance_num);
                // في حالة الرصيد الافتتاحي نرغب عادة بعدم وجود خصم، فنتأكد من مسح بيانات الخصم
                $invoice->discount_type = null;
                $invoice->discount_value = 0;
                $invoice->discount_amount = 0;
            }
    
            // حفظ الإجماليات (استخدام final_total المحسوب)
            $invoice->final_total = $final_total;
    
            // حساب صافي الربح 
            $invoice->total_profit = $this->normalizeNumber($total_profit ?? 0);
    
            $invoice->wallet_id = $request->wallet_id ?? null;
            $invoice->notes = $request->notes ?? null;
            $invoice->user_id = $this->user_id;
            $invoice->save();
            
            // 2. إضافة أصناف الفاتورة + خصم من المخزن + تحديث قائمة الأسعار
            if($request->invoice_type !== 'opening_balance'){

                $invoice->items()->delete();

                // امسح الحركات مرة واحدة بس
                Stock_movement::where('source_code', $invoice->code)->delete();

                foreach($request->items as $item){

                    $stock = Stock::findOrFail($item['stock_id']);
                    $unit  = Unit::find($item['unit_id']);
                    $category = Category::find($stock->category_id);

                    $qty = 0;

                    // 1️⃣ لو وحدة بالسنتي
                    if ($unit && $unit->symbol === 'cm') {

                        $qty = $this->normalizeNumber($item['length'] ?? 0);

                    } else {

                        // 2️⃣ لو الفاتورة لحام خاص
                        if($invoice->category === 'la7amat'){

                            if($item['type'] === 'hot'){
                                $qty = ($item['size'] / 100) * 1500;
                            } else {
                                $qty = ($item['size'] / 100) * 800;
                            }

                        } else {

                            // 3️⃣ لو الصنف أو الأب فيه "لحام"
                            if($this->isWeldingCategory($category)){

                                $qty = $this->normalizeNumber(($item['quantity'] ?? 0) * 1000);

                            } else {

                                $qty = $this->normalizeNumber($item['quantity'] ?? 0);
                            }
                        }
                    }

                    // تأمين القيم
                    $data = [
                        'size' => $this->normalizeNumber($item['size'] ?? 0),
                        'cost_stock' => $this->normalizeNumber($item['cost_stock'] ?? 0),
                        'length' => $this->normalizeNumber($item['length'] ?? 0),
                        'sale_price' => $this->normalizeNumber($item['sale_price'] ?? 0),
                        'total_price_before_tax' => $this->normalizeNumber($item['total_price_before_tax'] ?? 0),
                        'tax_rate' => $this->normalizeNumber($item['tax_rate'] ?? 0),
                        'total_price_after_tax' => $this->normalizeNumber($item['total_price_after_tax'] ?? 0),
                        'profit_unit' => $this->normalizeNumber($item['profit_unit'] ?? 0),
                        'stock_available' => $this->normalizeNumber($item['stock_available'] ?? 0),
                        'required_grams' => $this->normalizeNumber($item['required_grams'] ?? 0),
                        'total_profit_item' => $this->normalizeNumber($item['total_profit_item'] ?? 0),
                    ];

                    // حفظ عنصر الفاتورة
                    $invoice->items()->create([
                        'category_id' => $stock->category_id,
                        'product_id' => $stock->product_id,
                        'stock_id' => $stock->id,
                        'unit_id' => $item['unit_id'] ?? null,
                        'type' => $item['type'] ?? null,
                        'size' => $item['size'] ?? 0,
                        'quantity' => $item['quantity'] ?? $data['required_grams'],
                        'length' => $data['length'],
                        'cost_stock' => $data['cost_stock'],
                        'sale_price' => $data['sale_price'],
                        'total_price_before_tax' => $data['total_price_after_tax'],
                        'tax_rate' => $data['tax_rate'],
                        'total_price_after_tax' => $data['total_price_after_tax'],
                        'profit_unit' => $data['profit_unit'],
                        'total_profit_item' => $data['total_profit_item'],
                        'stock_available' => $data['stock_available'],
                        'required_grams' => $data['required_grams'],
                    ]);

                    // حركة المخزن
                    Stock_movement::create([
                        'stock_id' => $stock->id,
                        'related_type' => Supplier::class,
                        'related_id' => $request->supplier_id,
                        'type' => 'out',
                        'quantity' => $qty,
                        'note' => "فاتورة مبيعات لمورد",
                        'source_code' => $invoice->code,
                        'date' => $request->date,
                        'user_id' => $this->user_id,
                    ]);

                    // تحديث سعر المورد
                    SupplierPriceMapping::updateOrCreate(
                    [
                        'supplier_id' => $request->supplier_id,
                        'category_id' => $stock->category_id,
                        'product_id'  => $stock->product_id,
                    ],
                    [
                        'price' => $this->normalizeNumber($item['sale_price']),
                    ]
            );
                }
            }


            // تحديد الخزنة الافتراضية في حالة عدم وجود واحدة محددة
            $wallet = Wallet::where('id', $request->wallet_id)->first();
            if ($wallet == null) {
                $wallet = Wallet::where('is_default', 1)->first();
            }
    
            if ($request->category === 'la7amat') {
                $warehouse = Warehouse::where('is_default', 0)->first();
            } else {
                $warehouse = Warehouse::where('is_default', 1)->first();
            }       
            // 3. عمل حركة تكاليف حسب من سيدفع
            $invoice->costs()->delete();
            if ($request->has('costs') && is_array($request->costs)) {
                $this->syncInvoiceCosts($invoice, $request->costs, $warehouse, $wallet);
            }
    
            // 4. فحص الفاتورة لو كانت كاش او غيرها وعمل حركة 
            if ($request->invoice_type !== 'cash') {
                $this->updateInvoiceState($request);
            } else {
                Account_transactions::create([
                    'account_id' => $warehouse->account->id,
                    'direction' => 'in',
                    'wallet_id' => $wallet->id,
                    'amount' => $this->normalizeNumber($final_total),
                    'profit_amount' => $invoice->total_profit,
                    'transaction_type' => 'sale',
                    'related_type' => Supplier_invoice::class,
                    'related_id' => $invoice->id,
                    'description' => $request->notes ?? 'تحصيل فواتير مبيعات الموردين',
                    'source_code' => $invoice->code,
                    'date' => $invoice->date,
                    'user_id' => $this->user_id,
                ]);
    
                $invoice->update([
                    'paid_amount' => $this->normalizeNumber($final_total),
                    'staute' => 1,
                ]);
            }
    
            // 5. توزيع الربحية بالتساوى علي أصول الربح
            $this->ProfitDistribution($invoice);
    
            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'تم حفظ الفاتورة بنجاح',
                'redirect' => route('supplier.account.show', ['id' => $request->supplier_id, 'tab' => 'sales_' . $request->category])
            ]);
        }
        catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    public function deleteSales(Request $request){
        DB::beginTransaction();
        try {
            $invoice = CustomerInvoices::findOrFail($request->id);
    
            if ($invoice->dues()->exists()) {
                // فاتورة آجل: حذف المستحقات فقط
                $invoice->dues()->delete();
            } else {
                // فاتورة كاش: عمل مرتجع لكل حركة خزنة مرتبطة بالفاتورة
                $transactions = Account_transactions::where('source_code', $invoice->code)->delete();
            }
    
            // حذف حركة الستوك المتعلقة بالفاتورة
            Stock_movement::where('source_code', $invoice->code)->delete();
            
            // حذف الأرباح 
            $this->ProfitDistribution($invoice);
    
            // حذف الفاتورة نفسها
            $invoice->delete();

    
            DB::commit();
    
            return redirect()->route('supplier.account.show', ['id' => $request->supplier_id, 'tab' => 'home'])->with('success', 'تم عمل حذف للفاتورة بنجاح');
    
        } catch (\Exception $e) {
            DB::rollBack();
            return $e->getMessage();
        }
    }

    public function editSales(Request $request){
        $id = $request->id;
        $tab = request('tab');
        $data['invoice'] = CustomerInvoices::findOrFail($id);
        $data['wallets'] = Wallet::all();
        $data['exponse_list'] = ExponseItem::all();
        $data['supplier_list'] = Supplier::all();
        if($tab === 'toridate'){
            return view('suppliers.pages.toridate.edit', $data);
        }
        return view('suppliers.pages.la7amat.edit', $data);
    }

    public function updateSales(Request $request){
          DB::beginTransaction();
        try {
            $code = $this->generateNum();
             // 1. تحديث الفاتورة 
             $invoice = CustomerInvoices::findOrFail($request->invoice_id);
             $invoice->customer_id = $request->customer_id;
             $invoice->sequence = (int) substr($code, 3);
             $invoice->date = $request->date;
             $invoice->type = $request->invoice_type;
            $additional_cost = $this->normalizeNumber($request->additional_cost);
            $invoice->cost_price = $additional_cost;

             $inv_total_num = $this->normalizeNumber($request->inv_total ?? 0);
             $start_balance_num = $this->normalizeNumber($request->start_Balance ?? 0);
             $total_profit = $this->normalizeNumber($request->total_profit ?? 0);
     
             // حساب الخصم (اختياري)
             $final_total = 0;
             if ($request->has('enable_discount') && $request->enable_discount) {
                 $invoice->discount_type = $request->discount_type;
                 $invoice->discount_value = $this->normalizeNumber($request->discount_value ?? 0);
     
                 $discount_value_num = $this->normalizeNumber($request->discount_value ?? 0);
     
                 if ($invoice->discount_type === '%') {
                     $invoice->discount_amount = $this->normalizeNumber($inv_total_num * ($discount_value_num / 100));
                 } else {
                     $invoice->discount_amount = $this->normalizeNumber($discount_value_num);
                 }
     
                 $final_total = $this->normalizeNumber($inv_total_num - $invoice->discount_amount);
             } else {
                 // لا يوجد خصم
                 $invoice->discount_type = null;
                 $invoice->discount_value = 0;
                 $invoice->discount_amount = 0;
                 $final_total = $this->normalizeNumber($inv_total_num);
             }
     
             if ($request->invoice_type == 'opening_balance') {
                 $final_total = $start_balance_num;
                 // في حالة الرصيد الافتتاحي نرغب عادة بعدم وجود خصم، فنتأكد من مسح بيانات الخصم
                 $invoice->discount_type = null;
                 $invoice->discount_value = 0;
                 $invoice->discount_amount = 0;
             }

             
             $invoice->final_total = $final_total;
             $invoice->total_profit = $this->normalizeNumber($total_profit);
             $invoice->wallet_id = $request->wallet_id;
             $invoice->notes = $request->notes ?? null;
             $invoice->user_id = $this->user_id;
             $invoice->save();

            // 2. تحديث أصناف الفاتورة + تحديث الخصم من المخزن + تحديث قائمة الأسعار
            if($request->invoice_type !== 'opening_balance'){

                $invoice->items()->delete();

                // امسح الحركات مرة واحدة بس
                Stock_movement::where('source_code', $invoice->code)->delete();

                foreach($request->items as $item){

                    $stock = Stock::findOrFail($item['stock_id']);
                    $unit  = Unit::find($item['unit_id']);
                    $category = Category::find($stock->category_id);

                    $qty = 0;

                    // لو وحدة بالسنتي
                    if ($unit && $unit->symbol === 'cm') {

                        $qty = $this->normalizeNumber($item['length'] ?? 0);

                    } else {

                        // لو الفاتورة لحام خاص
                        if($invoice->category === 'la7amat'){

                            if($item['type'] === 'hot'){
                                $qty = ($item['size'] / 100) * 1500;
                            } else {
                                $qty = ($item['size'] / 100) * 800;
                            }

                        } else {

                            // لو الصنف أو الأب فيه "لحام"
                            if($this->isWeldingCategory($category)){

                                $qty = $this->normalizeNumber(($item['quantity'] ?? 0) * 1000);

                            } else {

                                $qty = $this->normalizeNumber($item['quantity'] ?? 0);
                            }
                        }
                    }

                    // تأمين القيم
                    $data = [
                        'size' => $this->normalizeNumber($item['size'] ?? 0),
                        'cost_stock' => $this->normalizeNumber($item['cost_stock'] ?? 0),
                        'length' => $this->normalizeNumber($item['length'] ?? 0),
                        'sale_price' => $this->normalizeNumber($item['sale_price'] ?? 0),
                        'total_price_before_tax' => $this->normalizeNumber($item['total_price_before_tax'] ?? 0),
                        'tax_rate' => $this->normalizeNumber($item['tax_rate'] ?? 0),
                        'total_price_after_tax' => $this->normalizeNumber($item['total_price_after_tax'] ?? 0),
                        'profit_unit' => $this->normalizeNumber($item['profit_unit'] ?? 0),
                        'stock_available' => $this->normalizeNumber($item['stock_available'] ?? 0),
                        'required_grams' => $this->normalizeNumber($item['required_grams'] ?? 0),
                        'total_profit_item' => $this->normalizeNumber($item['total_profit_item'] ?? 0),
                    ];

                    // حفظ عنصر الفاتورة
                    $invoice->items()->create([
                        'category_id' => $stock->category_id,
                        'product_id' => $stock->product_id,
                        'stock_id' => $stock->id,
                        'unit_id' => $item['unit_id'] ?? null,
                        'type' => $item['type'] ?? null,
                        'size' => $item['size'] ?? 0,
                        'quantity' => $item['quantity'] ?? $data['required_grams'],
                        'length' => $data['length'],
                        'cost_stock' => $data['cost_stock'],
                        'sale_price' => $data['sale_price'],
                        'total_price_before_tax' => $data['total_price_after_tax'],
                        'tax_rate' => $data['tax_rate'],
                        'total_price_after_tax' => $data['total_price_after_tax'],
                        'profit_unit' => $data['profit_unit'],
                        'total_profit_item' => $data['total_profit_item'],
                        'stock_available' => $data['stock_available'],
                        'required_grams' => $data['required_grams'],
                    ]);


                    // حركة المخزن
                    Stock_movement::create([
                        'stock_id' => $stock->id,
                        'related_type' => Supplier::class,
                        'related_id' => $request->supplier_id,
                        'type' => 'out',
                        'quantity' => $qty,
                        'note' => "فاتورة مبيعات",
                        'source_code' => $invoice->code,
                        'date' => $request->date,
                        'user_id' => $this->user_id,
                    ]);

                    // تحديث سعر المورد
                    SupplierPriceMapping::updateOrCreate(
                        [
                            'supplier_id' => $request->supplier_id,
                            'category_id' => $stock->category_id,
                            'product_id'  => $stock->product_id,
                        ],
                        [
                            'price'  => $data['sale_price'],
                            'unit_name'  => $stock->unit->name,
                            'cost_price'  => $data['cost_stock'],
                        ]
                    );
                }
            }


             $wallet = Wallet::where('id', $request->wallet_id)->first();

             if($wallet == null){
                 $wallet = Wallet::where('is_default', 1)->first();
             }
 
             if($request->category === 'la7amat'){
                 $warehouse = Warehouse::where('is_default', 0)->first();
             }
             else {
                 $warehouse = Warehouse::where('is_default', 1)->first();
             }

             // مسح الحركات في الخزنة القديمة لو كانت موجودة  
            if($invoice->related()){
                $invoice->related()->delete();
            }

            // 3. عمل حركة تكاليف حسب من سيدفع
            $invoice->costs()->delete();
             if ($request->has('costs') && is_array($request->costs)) {
                $this->syncInvoiceCosts($invoice, $request->costs, $warehouse, $wallet);
             }
 
             // 4. فحص الفاتورة لو كانت كاش او غيرها وعمل حركة 
             if($request->invoice_type !== 'cash'){
                 $this->updateInvoiceState($request);
             }
             else {
                Account_transactions::updateOrcreate(
                [
                    'source_code'      => $invoice->code,
                ],
                 [
                     'account_id'       => $warehouse->account->id,
                     'direction'        => 'in',
                     'wallet_id'        => $wallet->id,
                     'amount'           => $invoice->final_total,
                     'profit_amount' => $invoice->total_profit,
                     'transaction_type' => 'sale',
                     'related_type'     => CustomerInvoices::class,
                     'related_id'       => $invoice->id,
                     'description'      => $request->notes ?? 'تحصيل فواتير مبيعات',
                     'source_code'      => $invoice->code,
                     'date'             => $invoice->date,
                     'user_id'     => $this->user_id,
                 ]);
 
                 $invoice->update([
                     'paid_amount' => $invoice->final_total,
                     'staute' => 1,
                 ]);
             }
 
             // 5. توزيع الربحية بالتساوى علي أصول الربح
             $this->ProfitDistribution($invoice);
 
            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'تم تحديث الفاتورة بنجاح',
                'redirect' => route('supplier.account.show', ['id' => $request->supplier_id, 'tab' => 'sales_' . $request->category])
            ]);
        }
        catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    protected function ProfitDistribution($invoice)
    {
        // 🔹 لو الفاتورة محذوفة (soft deleted) نحذف كل الأرباح ونخرج فورًا
        if ($invoice->trashed()) {
            Profit::where('customer_invoice_id', $invoice->id)
                ->where('user_id', $this->user_id)
                ->delete();
            return;
        }
    
        // 🔹 لو مفيش ربح أصلاً
        if (!$invoice->total_profit || $invoice->total_profit <= 0) {
            Profit::where('customer_invoice_id', $invoice->id)
                ->where('user_id', $this->user_id)
                ->delete();
            return;
        }
    
        // 🔹 جلب بنود الربح
        $profitItems = ProfitItem::all();
        if ($profitItems->isEmpty()) return;
    
        // 🔹 حساب صافي الربح
        $netProfit = $invoice->total_profit;
        if ($netProfit <= 0) {
            Profit::where('customer_invoice_id', $invoice->id)
                ->where('user_id', $this->user_id)
                ->delete();
            return;
        }
    
        // 🔹 حذف أي توزيعات قديمة
        Profit::where('customer_invoice_id', $invoice->id)
            ->where('user_id', $this->user_id)
            ->delete();
    
        // 🔹 تحديد المستودع حسب الفئة
        if ($invoice->category === 'la7amat') {
            $warehouse = Warehouse::where('is_default', 0)->first();
        } else {
            $warehouse = Warehouse::where('is_default', 1)->first();
        }
    
        // 🔹 تحديد نصيب كل بند (توزيع متساوي)
        $shareAmount = $netProfit / $profitItems->count();
    
        // 🔹 إنشاء توزيعات الأرباح الجديدة
        foreach ($profitItems as $item) {
            Profit::create([
                'customer_invoice_id' => $invoice->id,
                'profit_item_id'      => $item->id,
                'account_id'          => $warehouse->account->id ?? null,
                'amount'              => $this->normalizeNumber($shareAmount),
                'note'                => 'نصيب الربحية' . ' ' . $shareAmount,
                'date'                => $invoice->date,
                'source_code'         => $invoice->code,
                'user_id'             => $this->user_id,
            ]);
        }
    }

    private function syncInvoiceCosts($invoice, $costs, $warehouse, $wallet)
    {
        Account_transactions::where('related_type', CustomerInvoices::class)
            ->where('related_id', $invoice->id)
            ->where('source_code', $invoice->code)
            ->where('transaction_type', 'expense')
            ->delete();

        foreach ($costs as $cost) {

            $amount = $this->normalizeNumber($cost['amount']);
            $isSupplier = $cost['effect_cost'] === 'supplier';

            // ===== جدول التكاليف =====
            $invoice->costs()->create([
                'expense_item_id' => $cost['exponse_item'],
                'account_id'      => $warehouse->account->id,
                'effect_cost'     => $isSupplier ? 'supplier' : 'warehouse',
                'amount'          => $isSupplier ? $amount : -$amount,
                'note'            => $isSupplier
                                    ? 'تكاليف إضافية علي المورد'
                                    : 'تكاليف إضافية علي الخزنة',
                'date'            => $invoice->date,
                'source_code'     => $invoice->code,
                'user_id'         => $this->user_id,
            ]);

            // ===== الحركة المالية =====
            Account_transactions::create([
                'account_id'       => $warehouse->account->id,
                'wallet_id'        => $wallet->id,
                'direction'        => $isSupplier ? 'in' : 'out',
                'amount'           => $isSupplier ? $amount : -$amount,
                'transaction_type' => 'expense',
                'related_type'     => CustomerInvoices::class,
                'related_id'       => $invoice->id,
                'description'      => $isSupplier
                                    ? 'مصروفات فواتير علي المورد'
                                    : 'مصروفات فواتير علي الخزنة',
                'source_code'      => $invoice->code,
                'exponse_item_id'  => $cost['exponse_item'],
                'date'             => $invoice->date,
                'user_id'          => $this->user_id,
            ]);
        }
    }
     
    public function showInv(Request $request)
    {
        $code = $request->code;
        // جلب الفاتورة سواء كانت محذوفة softdelete أو لا
        $invoice = CustomerInvoices::withTrashed()->where('code', $code)->firstOrFail();
    
        // جلب التكاليف المرتبطة بها
        $nonProfitCosts = $invoice->costs()->get();
    
        // جلب آخر إعدادات التطبيق
        $app = App::latest()->first();
    
        return view('suppliers.show_inv', compact('invoice', 'app', 'nonProfitCosts'));
    }

    private function isWeldingCategory($category)
    {
        while ($category) {
            if (str_contains($category->name, 'لحام')) {
                return true;
            }
            $category = $category->parent; // علاقة الأب
        }
        return false;
    }


}

