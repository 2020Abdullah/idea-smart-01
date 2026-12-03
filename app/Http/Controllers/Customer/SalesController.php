<?php

namespace App\Http\Controllers\customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Invoices\customerInvoiceRequest;
use App\Models\Account_transactions;
use App\Models\App;
use App\Models\Category;
use App\Models\Customer;
use App\Models\CustomerInvoices;
use App\Models\CustomerPriceMap;
use App\Models\Exponse;
use App\Models\ExponseItem;
use App\Models\ExternalDebts;
use App\Models\paymentTransaction;
use App\Models\Profit;
use App\Models\ProfitItem;
use App\Models\Stock;
use App\Models\Stock_movement;
use App\Models\Unit;
use App\Models\Wallet;
use App\Models\Warehouse;
use DragonCode\PrettyArray\Services\Formatters\Json;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Mpdf\Mpdf;
use Illuminate\Support\Str;

class SalesController extends Controller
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

    public function index(){
        $data['invoices_list'] = CustomerInvoices::orderBy('date', 'DESC')
        ->paginate(100);
        return view('customer.invoices.index', $data);
    }
    public function add($id = null){
        $tab = request('tab');
        if($id){
            $data['customer'] = Customer::findOrFail($id);
        }
        else {
            $data['customer_list'] = Customer::all();
        }
        $data['stock_category'] = Stock::with('category')->get();
        $data['exponse_list'] = ExponseItem::all();
        $data['wallets'] = Wallet::all();
        if($tab === 'toridate'){
            return view('customer.invoices.toridate.add', $data);
        }
        elseif($tab == 'la7amat'){
            return view('customer.invoices.la7amat.add', $data);
        }
        return view('customer.sales.add', $data);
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


    public function edit($id){
        $tab = request('tab');
        $data['invoice'] = CustomerInvoices::findOrFail($id);
        $data['wallets'] = Wallet::all();
        $data['exponse_list'] = ExponseItem::all();
        $data['customer_list'] = Customer::all();
        if($tab === 'toridate'){
            return view('customer.invoices.toridate.edit', $data);
        }
        else {
            return view('customer.invoices.la7amat.edit', $data);
        }
        return view('customer.sales.edit', $data);
    }

    public function store(Request $request)
    {
        // التحقق من بيانات الخصم قبل بدء المعاملة
        $request->validate([
            'discount_type'  => 'nullable|in:EGP,%',
            'discount_value' => 'nullable|numeric|min:0',
        ]);

        $discountType  = $request->input('discount_type', 'EGP');
        $discountValue = $this->normalizeNumber($request->input('discount_value', 0));

        // لا تسمح بنسبة خصم أكبر من 100%
        if ($discountType === '%' && $discountValue > 100) {
            return response()->json([
                'success' => false,
                'message' => 'نسبة الخصم لا يمكن أن تزيد عن 100%',
            ], 422);
        }

        DB::beginTransaction();

        try {

            /*
            |--------------------------------------------------------------------------
            | 1. إنشاء الفاتورة
            |--------------------------------------------------------------------------
            */

            // توليد رقم الفاتورة مرة واحدة فقط
            $code = $this->generateNum();

            $invoice = new CustomerInvoices();

            $invoice->customer_id = $request->customer_id;
            $invoice->sequence = (int) substr($code, 3);
            $invoice->code = $code;
            $invoice->date = $request->date;
            $invoice->type = $request->invoice_type;
            $invoice->category = $request->category;
            $invoice->staute = 0;

            $invoice->wallet_id = $request->wallet_id ?? null;
            $invoice->notes = $request->notes ?? null;
            $invoice->user_id = $this->user_id;

            // تكاليف الفاتورة
            $invoice->additional_cost_customer = $this->normalizeNumber(
                $request->input('additional_cost_customer', 0)
            );

            $invoice->additional_cost_warehouse = $this->normalizeNumber(
                $request->input('additional_cost_warehouse', 0)
            );

            // بيانات الخصم
            $invoice->discount_type = $discountType;
            $invoice->discount_value = $discountValue;
            $invoice->discount_amount = 0;

            $invoice->total_profit = 0;
            $invoice->final_total = 0;

            $invoice->save();


            /*
            |--------------------------------------------------------------------------
            | 2. إضافة أصناف الفاتورة وحركات المخزن
            |--------------------------------------------------------------------------
            */

            if (in_array($request->invoice_type, ['cash', 'credit'])) {

                foreach ($request->items ?? [] as $item) {

                    $stock = Stock::findOrFail($item['stock_id']);

                    $unit = Unit::find($item['unit_id'] ?? null);

                    $category = Category::find($stock->category_id);

                    $qty = 0;

                    // إذا كانت الوحدة بالسنتيمتر
                    if ($unit && $unit->symbol === 'cm') {

                        $qty = $this->normalizeNumber($item['length'] ?? 0);

                    } else {

                        // إذا كانت الفاتورة لحام خاص
                        if ($invoice->category === 'la7amat') {

                            $size = $this->normalizeNumber($item['size'] ?? 0);

                            if (($item['type'] ?? null) === 'hot') {
                                $qty = ($size / 100) * 1500;
                            } else {
                                $qty = ($size / 100) * 800;
                            }

                        } else {

                            // إذا كان الصنف أو القسم الأب من أقسام اللحام
                            if ($this->isWeldingCategory($category)) {

                                $qty = $this->normalizeNumber(
                                    ($item['quantity'] ?? 0) * 1000
                                );

                            } else {

                                $qty = $this->normalizeNumber(
                                    $item['quantity'] ?? 0
                                );
                            }
                        }
                    }

                    // تجهيز القيم الرقمية
                    $data = [
                        'size' => $this->normalizeNumber($item['size'] ?? 0),
                        'cost_stock' => $this->normalizeNumber($item['cost_stock'] ?? 0),
                        'length' => $this->normalizeNumber($item['length'] ?? 0),
                        'sale_price' => $this->normalizeNumber($item['sale_price'] ?? 0),

                        'total_price_before_tax' => $this->normalizeNumber(
                            $item['total_price_before_tax'] ?? 0
                        ),

                        'tax_rate' => $this->normalizeNumber($item['tax_rate'] ?? 0),

                        'total_price_after_tax' => $this->normalizeNumber(
                            $item['total_price_after_tax'] ?? 0
                        ),

                        'profit_unit' => $this->normalizeNumber($item['profit_unit'] ?? 0),

                        'stock_available' => $this->normalizeNumber(
                            $item['stock_available'] ?? 0
                        ),

                        'required_grams' => $this->normalizeNumber(
                            $item['required_grams'] ?? 0
                        ),

                        'total_profit_item' => $this->normalizeNumber(
                            $item['total_profit_item'] ?? 0
                        ),
                    ];

                    // حفظ صنف الفاتورة
                    $invoice->items()->create([
                        'category_id' => $stock->category_id,
                        'product_id' => $stock->product_id,
                        'stock_id' => $stock->id,

                        'unit_id' => $item['unit_id'] ?? null,
                        'type' => $item['type'] ?? null,

                        'size' => $data['size'],
                        'quantity' => $item['quantity'] ?? $data['required_grams'],
                        'length' => $data['length'],

                        'cost_stock' => $data['cost_stock'],
                        'sale_price' => $data['sale_price'],

                        // تم إصلاح الخطأ: قبل الضريبة يأخذ قيمة قبل الضريبة
                        'total_price_before_tax' => $data['total_price_before_tax'],

                        'tax_rate' => $data['tax_rate'],
                        'total_price_after_tax' => $data['total_price_after_tax'],

                        'profit_unit' => $data['profit_unit'],
                        'total_profit_item' => $data['total_profit_item'],
                        'stock_available' => $data['stock_available'],
                        'required_grams' => $data['required_grams'],
                    ]);

                    // تسجيل حركة خروج من المخزن
                    Stock_movement::create([
                        'stock_id' => $stock->id,
                        'related_type' => Customer::class,
                        'related_id' => $request->customer_id,
                        'type' => 'out',
                        'quantity' => $qty,
                        'note' => 'فاتورة مبيعات',
                        'source_code' => $invoice->code,
                        'date' => $request->date,
                        'user_id' => $this->user_id,
                    ]);

                    // تحديث سعر الصنف الخاص بالعميل
                    CustomerPriceMap::updateOrCreate(
                        [
                            'customer_id' => $request->customer_id,
                            'category_id' => $stock->category_id,
                            'product_id' => $stock->product_id,
                        ],
                        [
                            'price_sale' => $data['sale_price'],
                            'price_cost' => $data['cost_stock'],
                        ]
                    );
                }
            }


            /*
            |--------------------------------------------------------------------------
            | 3. تحديد الخزنة والمخزن والحساب
            |--------------------------------------------------------------------------
            */

            $wallet = Wallet::find($request->wallet_id);

            if (!$wallet) {
                $wallet = Wallet::where('is_default', 1)->first();
            }

            if (!$wallet) {
                throw new \Exception('لم يتم العثور على خزنة افتراضية.');
            }

            if ($request->category === 'la7amat') {
                $warehouse = Warehouse::where('is_default', 0)->first();
            } else {
                $warehouse = Warehouse::where('is_default', 1)->first();
            }

            if (!$warehouse) {
                throw new \Exception('لم يتم العثور على المخزن المطلوب.');
            }

            if (!$warehouse->account) {
                throw new \Exception('الحساب المرتبط بالمخزن غير موجود.');
            }


            /*
            |--------------------------------------------------------------------------
            | 4. تسجيل تكاليف الفاتورة
            |--------------------------------------------------------------------------
            */

            $invoice->costs()->delete();

            if ($request->has('costs') && is_array($request->costs)) {

                $this->syncInvoiceCosts(
                    $invoice,
                    $request->costs,
                    $warehouse,
                    $wallet
                );

                // إعادة تحميل بيانات الفاتورة إذا كانت الدالة تحدث حقول التكاليف
                $invoice->refresh();
            }


            /*
            |--------------------------------------------------------------------------
            | 5. حساب إجمالي الفاتورة والخصم وصافي الربح
            |--------------------------------------------------------------------------
            */

            if (in_array($request->invoice_type, ['cash', 'credit'])) {

                // مجموع الأصناف شامل الضريبة وقبل الخصم
                $subtotal = (float) $invoice->items()
                    ->sum('total_price_after_tax');

                // حساب الخصم
                $discountAmount = $this->calculateInvoiceDiscount(
                    $subtotal,
                    $discountType,
                    $discountValue
                );

                // حفظ بيانات الخصم
                $invoice->discount_type = $discountType;
                $invoice->discount_value = $discountValue;
                $invoice->discount_amount = $discountAmount;

                // إجمالي الفاتورة بعد الخصم
                $subtotalAfterDiscount = $subtotal - $discountAmount;

                // إضافة التكاليف التي يتحملها العميل فقط
                $customerCosts = $this->normalizeNumber(
                    $invoice->additional_cost_customer ?? 0
                );

                $invoice->final_total = round(
                    $subtotalAfterDiscount + $customerCosts,
                    2
                );

                // حساب صافي الربح بعد الخصم
                $totalProfit = $this->normalizeNumber(
                    $request->input('total_profit', 0)
                );

                $invoice->total_profit = round(
                    max(0, $totalProfit - $discountAmount),
                    2
                );

            } else {

                // الأنواع الأخرى تحتفظ بالإجمالي المرسل كما في النظام الحالي
                $invoice->discount_type = $discountType;
                $invoice->discount_value = $discountValue;
                $invoice->discount_amount = 0;

                $invoice->final_total = $this->normalizeNumber(
                    $request->input('final_total', 0)
                );

                $invoice->total_profit = $this->normalizeNumber(
                    $request->input('total_profit', 0)
                );
            }

            $invoice->wallet_id = $wallet->id;
            $invoice->save();


            /*
            |--------------------------------------------------------------------------
            | 6. تسجيل حركة الفاتورة النقدية أو الآجلة
            |--------------------------------------------------------------------------
            */

            if ($request->invoice_type !== 'cash') {

                // معالجة الفاتورة الآجلة
                $this->updateCreditInvoice($invoice);

            } else {

                // تسجيل تحصيل الفاتورة النقدية
                Account_transactions::updateOrCreate(
                    [
                        'source_code' => $invoice->code,
                    ],
                    [
                        'account_id' => $warehouse->account->id,
                        'direction' => 'in',
                        'wallet_id' => $wallet->id,
                        'amount' => $invoice->final_total,
                        'profit_amount' => $invoice->total_profit,
                        'transaction_type' => 'sale',
                        'related_type' => CustomerInvoices::class,
                        'related_id' => $invoice->id,
                        'description' => $request->notes ?? 'تحصيل فواتير مبيعات',
                        'date' => $invoice->date,
                        'user_id' => $this->user_id,
                    ]
                );

                $invoice->update([
                    'paid_amount' => $invoice->final_total,
                    'staute' => 1,
                ]);
            }


            /*
            |--------------------------------------------------------------------------
            | 7. توزيع الأرباح
            |--------------------------------------------------------------------------
            */

            if ($invoice->type !== 'tax') {
                $this->ProfitDistribution($invoice);
            }


            /*
            |--------------------------------------------------------------------------
            | 8. إنهاء العملية
            |--------------------------------------------------------------------------
            */

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'تم حفظ الفاتورة بنجاح',
                'redirect' => route('customer.account.show', [
                    'id' => $request->customer_id,
                    'tab' => $request->category,
                ]),
            ]);

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request)
    {
        DB::beginTransaction();

        try {

            /*
            |--------------------------------------------------------------------------
            | 1. التحقق من البيانات
            |--------------------------------------------------------------------------
            */

            $request->validate([
                'invoice_id' => 'required|exists:customer_invoices,id',
                'customer_id' => 'required|exists:customers,id',
                'date' => 'required|date',
                'invoice_type' => 'required|string',
                'discount_type' => 'nullable|in:EGP,%',
                'discount_value' => 'nullable|numeric|min:0',
                'additional_cost_customer' => 'nullable|min:0',
                'additional_cost_warehouse' => 'nullable|min:0',
                'items' => 'required_unless:invoice_type,opening_balance|array',
                'costs' => 'nullable|array',
            ]);

            /*
            |--------------------------------------------------------------------------
            | 2. تحميل الفاتورة وتحديث بياناتها الأساسية
            |--------------------------------------------------------------------------
            */

            $invoice = CustomerInvoices::findOrFail($request->invoice_id);

            $invoice->customer_id = $request->customer_id;
            $invoice->date = $request->date;
            $invoice->type = $request->invoice_type;

            $invoice->additional_cost_customer = $this->normalizeNumber(
                $request->additional_cost_customer ?? 0
            );

            $invoice->additional_cost_warehouse = $this->normalizeNumber(
                $request->additional_cost_warehouse ?? 0
            );

            $invoice->wallet_id = $request->wallet_id;
            $invoice->notes = $request->notes ?? null;
            $invoice->user_id = $this->user_id;

            $code = $this->generateNum();
            $invoice->sequence = (int) substr($code, 3);

            /*
            |--------------------------------------------------------------------------
            | 3. تحديث الأصناف وحركات المخزن
            |--------------------------------------------------------------------------
            */

            if ($request->invoice_type !== 'opening_balance') {

                $this->syncInvoiceItems($request, $invoice);

            } else {

                // الرصيد الافتتاحي لا يحتوي على أصناف أو خصومات بيع.
                $invoice->items()->delete();

                Stock_movement::where('source_code', $invoice->code)->delete();

            }

            /*
            |--------------------------------------------------------------------------
            | 4. حساب الخصم والإجمالي النهائي
            |--------------------------------------------------------------------------
            */

            if ($request->invoice_type !== 'opening_balance') {

                // إجمالي الأصناف بعد الضريبة وقبل الخصم.
                $subtotal = (float) $invoice->items()
                    ->sum('total_price_after_tax');

                $discountType = $request->input('discount_type', 'EGP');

                $discountValue = $this->normalizeNumber(
                    $request->input('discount_value', 0)
                );

                // حساب الخصم الفعلي.
                $discountAmount = $this->calculateInvoiceDiscount(
                    $subtotal,
                    $discountType,
                    $discountValue
                );

                // حفظ بيانات الخصم في قاعدة البيانات.
                $invoice->discount_type = $discountType;
                $invoice->discount_value = $discountValue;
                $invoice->discount_amount = $discountAmount;

                // صافي الأصناف بعد الخصم.
                $subtotalAfterDiscount = $subtotal - $discountAmount;

                // إضافة التكاليف التي يتحملها العميل فقط.
                $invoice->final_total = $subtotalAfterDiscount
                    + (float) $invoice->additional_cost_customer;

                // الخصم يقلل ربح الفاتورة.
                $invoice->total_profit = $this->normalizeNumber(
                    $request->total_profit ?? 0
                ) - $discountAmount;

            } else {

                // الرصيد الافتتاحي.
                $invoice->discount_type = 'EGP';
                $invoice->discount_value = 0;
                $invoice->discount_amount = 0;

                $invoice->final_total = $this->normalizeNumber(
                    $request->final_total ?? 0
                );

                $invoice->total_profit = 0;

            }

            $invoice->save();


            /*
            |--------------------------------------------------------------------------
            | 5. تحديد الخزنة والمخزن
            |--------------------------------------------------------------------------
            */

            $wallet = Wallet::find($request->wallet_id);

            if (!$wallet) {
                $wallet = Wallet::where('is_default', 1)->first();
            }

            if (!$wallet) {
                throw new \Exception('لم يتم العثور على خزنة افتراضية.');
            }

            if ($invoice->category === 'la7amat') {

                $warehouse = Warehouse::where('is_default', 0)->first();

            } else {

                $warehouse = Warehouse::where('is_default', 1)->first();

            }

            if (!$warehouse || !$warehouse->account) {
                throw new \Exception('لم يتم العثور على حساب المخزن المرتبط بالفاتورة.');
            }


            /*
            |--------------------------------------------------------------------------
            | 6. حذف الحركات المالية القديمة
            |--------------------------------------------------------------------------
            */

            if ($invoice->related()) {
                $invoice->related()->delete();
            }


            /*
            |--------------------------------------------------------------------------
            | 7. تحديث تكاليف الفاتورة
            |--------------------------------------------------------------------------
            */

            $invoice->costs()->delete();

            if ($request->has('costs') && is_array($request->costs)) {

                $this->syncInvoiceCosts(
                    $invoice,
                    $request->costs,
                    $warehouse,
                    $wallet
                );

            }


            /*
            |--------------------------------------------------------------------------
            | 8. تحديث التحصيل النقدي أو الفاتورة الآجلة
            |--------------------------------------------------------------------------
            */

            if ($request->invoice_type !== 'cash') {

                $this->updateCreditInvoice($invoice);

            } else {

                Account_transactions::updateOrCreate(
                    [
                        'source_code' => $invoice->code,
                    ],
                    [
                        'account_id' => $warehouse->account->id,
                        'direction' => 'in',
                        'wallet_id' => $wallet->id,
                        'amount' => $invoice->final_total,
                        'profit_amount' => $invoice->total_profit,
                        'transaction_type' => 'sale',
                        'related_type' => CustomerInvoices::class,
                        'related_id' => $invoice->id,
                        'description' => $request->notes ?? 'تحصيل فواتير مبيعات',
                        'date' => $invoice->date,
                        'user_id' => $this->user_id,
                    ]
                );

                $invoice->update([
                    'paid_amount' => $invoice->final_total,
                    'staute' => 1,
                ]);

            }


            /*
            |--------------------------------------------------------------------------
            | 9. توزيع الأرباح
            |--------------------------------------------------------------------------
            */

            if ($request->invoice_type !== 'tax') {

                $this->ProfitDistribution($invoice);

            }


            /*
            |--------------------------------------------------------------------------
            | 10. إنهاء العملية
            |--------------------------------------------------------------------------
            */

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'تم تحديث الفاتورة بنجاح',
                'redirect' => route('customer.account.show', [
                    'id' => $request->customer_id,
                    'tab' => $invoice->category
                ])
            ]);

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);

        }
    }


    private function calculateInvoiceDiscount(
        float $subtotal,
        string $type,
        float $value
    ): float {

        if ($subtotal <= 0 || $value <= 0) {
            return 0;
        }

        if ($type === '%') {

            $discount = $subtotal * ($value / 100);

        } else {

            $discount = $value;

        }

        // لا تسمح بأن يكون الخصم أكبر من إجمالي الفاتورة.
        $discount = min($discount, $subtotal);

        return round($discount, 2);
    }


    /**
     * حذف وإعادة إنشاء أصناف الفاتورة وحركات المخزن.
     */
    private function syncInvoiceItems(Request $request, CustomerInvoices $invoice)
    {
        // حذف الأصناف والحركات القديمة.
        $invoice->items()->delete();

        Stock_movement::where('source_code', $invoice->code)->delete();

        foreach ($request->items as $item) {

            $stock = Stock::findOrFail($item['stock_id']);

            $unit = Unit::find($item['unit_id'] ?? null);

            $category = Category::find($stock->category_id);

            /*
            |--------------------------------------------------------------------------
            | حساب الكمية المخصومة من المخزن
            |--------------------------------------------------------------------------
            */

            if ($unit && $unit->symbol === 'cm') {

                $qty = $this->normalizeNumber($item['length'] ?? 0);

            } elseif ($invoice->category === 'la7amat') {

                $size = $this->normalizeNumber($item['size'] ?? 0);

                $qty = ($size / 100) * (
                    ($item['type'] ?? null) === 'hot' ? 1500 : 800
                );

            } elseif ($this->isWeldingCategory($category)) {

                $qty = $this->normalizeNumber(
                    ($item['quantity'] ?? 0) * 1000
                );

            } else {

                $qty = $this->normalizeNumber(
                    $item['quantity'] ?? 0
                );

            }


            /*
            |--------------------------------------------------------------------------
            | تجهيز بيانات الصنف
            |--------------------------------------------------------------------------
            */

            $data = [
                'size' => $this->normalizeNumber($item['size'] ?? 0),

                'cost_stock' => $this->normalizeNumber(
                    $item['cost_stock'] ?? 0
                ),

                'length' => $this->normalizeNumber(
                    $item['length'] ?? 0
                ),

                'sale_price' => $this->normalizeNumber(
                    $item['sale_price'] ?? 0
                ),

                'total_price_before_tax' => $this->normalizeNumber(
                    $item['total_price_before_tax'] ?? 0
                ),

                'tax_rate' => $this->normalizeNumber(
                    $item['tax_rate'] ?? 0
                ),

                'total_price_after_tax' => $this->normalizeNumber(
                    $item['total_price_after_tax'] ?? 0
                ),

                'profit_unit' => $this->normalizeNumber(
                    $item['profit_unit'] ?? 0
                ),

                'stock_available' => $this->normalizeNumber(
                    $item['stock_available'] ?? 0
                ),

                'required_grams' => $this->normalizeNumber(
                    $item['required_grams'] ?? 0
                ),

                'total_profit_item' => $this->normalizeNumber(
                    $item['total_profit_item'] ?? 0
                ),
            ];


            /*
            |--------------------------------------------------------------------------
            | حفظ الصنف
            |--------------------------------------------------------------------------
            */

            $invoice->items()->create([

                'category_id' => $stock->category_id,
                'product_id' => $stock->product_id,
                'stock_id' => $stock->id,

                'unit_id' => $item['unit_id'] ?? null,
                'type' => $item['type'] ?? null,

                'size' => $data['size'],

                'quantity' => $item['quantity'] ?? $data['required_grams'],

                'length' => $data['length'],

                'cost_stock' => $data['cost_stock'],

                'sale_price' => $data['sale_price'],

                // إصلاح الخطأ: حفظ السعر قبل الضريبة في مكانه الصحيح.
                'total_price_before_tax' => $data['total_price_before_tax'],

                'tax_rate' => $data['tax_rate'],

                'total_price_after_tax' => $data['total_price_after_tax'],

                'profit_unit' => $data['profit_unit'],

                'total_profit_item' => $data['total_profit_item'],

                'stock_available' => $data['stock_available'],

                'required_grams' => $data['required_grams'],

            ]);


            /*
            |--------------------------------------------------------------------------
            | تسجيل حركة المخزن
            |--------------------------------------------------------------------------
            */

            Stock_movement::create([

                'stock_id' => $stock->id,

                'related_type' => Customer::class,

                'related_id' => $request->customer_id,

                'type' => 'out',

                'quantity' => $qty,

                'note' => 'فاتورة مبيعات',

                'source_code' => $invoice->code,

                'date' => $request->date,

                'user_id' => $this->user_id,

            ]);


            /*
            |--------------------------------------------------------------------------
            | تحديث سعر العميل
            |--------------------------------------------------------------------------
            */

            CustomerPriceMap::updateOrCreate(

                [
                    'customer_id' => $request->customer_id,
                    'category_id' => $stock->category_id,
                    'product_id' => $stock->product_id,
                ],

                [
                    'price_sale' => $data['sale_price'],
                    'price_cost' => $data['cost_stock'],
                ]

            );

        }
    }

    private function syncInvoiceCosts($invoice, $costs, $warehouse, $wallet)
    {
        // حذف حركات المصروفات السابقة الخاصة بهذه الفاتورة فقط
        Account_transactions::where('related_type', CustomerInvoices::class)
            ->where('related_id', $invoice->id)
            ->where('source_code', $invoice->code)
            ->where('transaction_type', 'expense')
            ->delete();

        // حذف تفاصيل التكاليف السابقة وإعادة مزامنتها
        $invoice->costs()->delete();

        $isCreditInvoice = $invoice->type !== 'cash';

        foreach ($costs as $cost) {

            $amount = $this->normalizeNumber($cost['amount'] ?? 0);
            $isCustomer = ($cost['effect_cost'] ?? 'warehouse') === 'customer';

            // حفظ التكلفة في جدول التكاليف
            $invoice->costs()->create([
                'expense_item_id' => $cost['exponse_item'],
                'account_id'      => $warehouse->account->id,
                'effect_cost'     => $isCustomer ? 'customer' : 'warehouse',
                'amount'          => $isCustomer ? $amount : -$amount,
                'note'            => $isCustomer
                    ? 'تكاليف إضافية على العميل'
                    : 'تكاليف إضافية على الخزنة',
                'date'            => $invoice->date,
                'source_code'     => $invoice->code,
                'user_id'         => $this->user_id,
            ]);

            /*
            * الفاتورة الآجلة:
            * لا تسجل تكلفة العميل كتحصيل مالي.
            *
            * تكلفة الخزنة الفعلية تظل حركة مصروف.
            */
            if ($isCreditInvoice && $isCustomer) {
                continue;
            }

            // تسجيل الحركة المالية
            Account_transactions::create([
                'account_id'       => $warehouse->account->id,
                'wallet_id'        => $wallet->id,
                'direction'        => $isCustomer ? 'in' : 'out',
                'amount'           => $isCustomer ? $amount : -$amount,
                'transaction_type' => 'expense',
                'related_type'     => CustomerInvoices::class,
                'related_id'       => $invoice->id,
                'description'      => $isCustomer
                    ? 'مصروفات فواتير على العميل'
                    : 'مصروفات فواتير على الخزنة',
                'source_code'      => $invoice->code,
                'exponse_item_id'  => $cost['exponse_item'],
                'date'             => $invoice->date,
                'user_id'          => $this->user_id,
            ]);
        }
    }

    protected function normalizeNumber($number, $max = 9999999999999.99)
    {
        $number = str_replace(',', '', trim((string) $number));

        if (!is_numeric($number)) {
            return 0;
        }

        $value = (float) $number;

        return max(0, min($value, $max));
    }


    
    protected function generateNum(): string
    {
        return DB::transaction(function () {

            $last = DB::table('customer_invoices')
                ->lockForUpdate()
                ->max('sequence');

            $next = $last ? $last + 1 : 1;

            return 'INV' . str_pad($next, 6, '0', STR_PAD_LEFT);
        });
    }

    
    /**
     * تحديث حالة فاتورة آجلة واحدة فقط.
     * لا تعيد توزيع المدفوعات ولا تعدل أي فاتورة أخرى.
     */
    protected function updateCreditInvoice(CustomerInvoices $invoice): void
    {
        $finalTotal = max(
            0,
            $this->normalizeNumber($invoice->final_total ?? 0)
        );

        // لا توجد مديونية إذا كان صافي الفاتورة صفرًا
        if ($finalTotal <= 0) {
            $invoice->dues()->delete();

            $invoice->update([
                'paid_amount' => 0,
                'staute'      => 1,
            ]);

            return;
        }

        // الفاتورة الآجلة لم يتم تحصيل أي مبلغ منها
        $invoice->update([
            'paid_amount' => 0,
            'staute'      => 0,
        ]);

        // تحديث مستحق هذه الفاتورة فقط أو إنشاؤه
        $due = $invoice->dues()->first();

        $dueData = [
            'description' => 'مستحقات لنا عند العميل',
            'amount'      => $finalTotal,
            'paid_amount' => 0,
            'status'      => 0,
            'user_id'     => $this->user_id,
        ];

        if ($due) {
            $due->update($dueData);
        } else {
            $invoice->dues()->create(array_merge($dueData, [
                'due_date' => now(),
            ]));
        }
    }


    protected function updateInvoiceState($request)
    {
        $customer = Customer::findOrFail($request->customer_id);
    
        // مجموع المدفوعات المتاحة
        $available = $this->normalizeNumber(
            $customer->paymentTransactions()->sum(DB::raw('ABS(amount)'))
        );
    
        // معالجة الفواتير على دفعات لتجنب استهلاك الذاكرة
        CustomerInvoices::where('customer_id', $customer->id)
            ->where('type', '!=', 'cash')
            ->orderBy('date', 'asc')
            ->chunkById(500, function ($invoices) use (&$available, $request) {
    
                foreach ($invoices as $invoice) {
    
                    $invoiceAmount = $this->normalizeNumber($invoice->final_total);
    
                    // جلب المستحق الحالي إذا وجد
                    $due = $invoice->dues()->first();
    
                    // لا يوجد رصيد يغطي الفاتورة
                    if ($available <= 0) {
                        if (!$due) {
                            $invoice->dues()->create([
                                'description' => 'مستحقات لنا عند العميل',
                                'amount'      => $invoiceAmount,
                                'paid_amount' => 0,
                                'due_date'        => now(),
                                'status'        => 0,
                                'user_id'     => $this->user_id,
                            ]);
                        } else {
                            // تحديث إذا كان موجودًا
                            $due->update([
                                'amount'      => $invoiceAmount,
                                'paid_amount' => 0,
                                'status'      => 0,
                            ]);
                        }
                        $invoice->update(['paid_amount' => 0, 'staute' => 0]);
                        continue;
                    }
    
                    // الفاتورة مدفوعة بالكامل
                    if ($available >= $invoiceAmount) {
                        $invoice->update(['paid_amount' => $invoiceAmount, 'staute' => 1]);
                        if ($due) {
                            $due->delete();
                        }
                        $available -= $invoiceAmount;
                        continue;
                    }
    
                    // الفاتورة مدفوعة جزئيًا
                    if ($available > 0 && $available < $invoiceAmount) {
                        $paidNow = $available;
    
                        $invoice->update(['paid_amount' => $paidNow, 'staute' => 2]);
    
                        if ($due) {
                            $due->update([
                                'amount'      => $invoiceAmount,
                                'paid_amount' => $paidNow,
                                'status'      => 2,
                            ]);
                        } else {
                            $invoice->dues()->create([
                                'description' => 'مستحقات لنا عند العميل',
                                'amount'      => $available,
                                'paid_amount' => 0,
                                'due_date'        => now(),
                                'status'        => 0,
                                'user_id'     => $this->user_id,
                            ]);
                        }
    
                        $available = 0;
                        continue;
                    }
                }
            });
    
        // إدارة الدين الخارجي
        if ($available > 0) {
            $customer->debts()->updateOrCreate(
                ['debtable_id' => $customer->id, 'debtable_type' => Customer::class],
                [
                    'description' => 'مستحقات زائدة للعميل',
                    'amount'      => $available,
                    'paid'        => 0,
                    'remaining'   => $available,
                    'is_paid'     => 0,
                    'date'        => now(),
                    'user_id'     => $this->user_id,
                ]
            );
        } else {
            $customer->debts()->delete();
        }
    }
    
    protected function ProfitDistribution($invoice)
    {
        // لو الفاتورة محذوفة (soft deleted) نحذف كل الأرباح ونخرج فورًا
        if ($invoice->trashed()) {
            Profit::where('customer_invoice_id', $invoice->id)
                ->where('user_id', $this->user_id)
                ->delete();
            return;
        }
    
        //  لو مفيش ربح أصلاً
        if (!$invoice->total_profit || $invoice->total_profit <= 0) {
            Profit::where('customer_invoice_id', $invoice->id)
                ->where('user_id', $this->user_id)
                ->delete();
            return;
        }
    
        // جلب بنود الربح
        $profitItems = ProfitItem::all();
        if ($profitItems->isEmpty()) return;
    
        // حساب صافي الربح
        $netProfit = $invoice->total_profit;
        if ($netProfit <= 0) {
            Profit::where('customer_invoice_id', $invoice->id)
                ->where('user_id', $this->user_id)
                ->delete();
            return;
        }
    
        // حذف أي توزيعات قديمة
        Profit::where('customer_invoice_id', $invoice->id)
            ->where('user_id', $this->user_id)
            ->delete();
    
        // تحديد المستودع حسب الفئة
        if ($invoice->category === 'la7amat') {
            $warehouse = Warehouse::where('is_default', 0)->first();
        } else {
            $warehouse = Warehouse::where('is_default', 1)->first();
        }
    
        // تحديد نصيب كل بند (توزيع متساوي)
        $shareAmount = $netProfit / $profitItems->count();
    
        // إنشاء توزيعات الأرباح الجديدة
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
    

    protected function generateUniquePaymentCode()
    {
        do {
            // مثال: PAY-20251015-XXXXX (التاريخ + رقم عشوائي)
            $code = 'PAY-' . date('Ymd') . '-' . strtoupper(Str::random(5));
        } while (paymentTransaction::where('code', $code)->exists());

        return $code;
    }

    public function payment(Request $request){
        $warehouse = Warehouse::where('id', $request->warehouse_id)->first();
        $amount = $this->normalizeNumber($request->amount);
        $paymentCode = $this->generateUniquePaymentCode();
        // تسجيل حركة معاملة في الخزنة
        Account_transactions::create([
            'source_code' => $paymentCode,
            'account_id' => $warehouse->account->id,
            'direction'  => 'in',
            'wallet_id'     => $request->wallet_id,
            'amount'     => $amount,
            'transaction_type' => 'payment',
            'related_type' => Customer::class,  
            'related_id' => $request->customer_id,
            'description' => $request->description ?? 'دفعة من العميل',
            'date' => $request->payment_date ?? now()->toDateString(),
            'user_id' => $this->user_id,
        ]);
        
        // تسجيل دفعة للعميل
        paymentTransaction::create([
            'related_type' => Customer::class,
            'related_id' => $request->customer_id,
            'direction' => 'in',
            'amount' => $amount,
            'payment_date' => $request->payment_date ?? now()->toDateString(),
            'wallet_id' => $request->wallet_id,
            'description' => $request->description ?? 'دفعة من العميل',
            'user_id' => $this->user_id,
            'code' => $paymentCode,
        ]);

        $this->updateInvoiceState($request);
    
        return back()->with('success', 'تم دفع الدفعة بنجاح');
    }  
    public function paymentUpdate(Request $request){
        // 1. تحديث بيانات الدفعة 
        $pay = paymentTransaction::findOrFail($request->payment_id);
        $pay->amount = $this->normalizeNumber($request->amount);
        $pay->payment_date = $request->payment_date;
        $pay->description = $request->description;
        $pay->save();

        // 2. تحديث حركات المعاملة في الخزنة 
        $transaction = Account_transactions::where('source_code', $pay->code)->first();
        $transaction->amount = $this->normalizeNumber($request->amount);
        $transaction->date = $request->payment_date;
        $transaction->description = $request->description ?? 'دفعة من العميل';
        $transaction->save();
        
        // 3. تحديث الفواتير بعد تحديث الدفعة
        $this->updateInvoiceState($request);


        return redirect()->route('customer.account.show', ['id' => $request->customer_id, 'tab' => 'payments'])->with('success', 'تم تحديث الدفعة بنجاح');
    }  

    public function paymentDelete(Request $request){
        // 1. بيانات الدفعة 
        $pay = paymentTransaction::findOrFail($request->payment_id);

        // 2. حذف حركة المعاملة في الخزنة 
        $transaction = Account_transactions::where('source_code', $pay->code)->first();

        if($transaction){
            $transaction->delete();
        }
        

        // 3. حذف الدفعة
        $pay->delete();

        // 3. تحديث الفواتير بعد حذف الدفعة
        $this->updateInvoiceState($request);

        return redirect()->route('customer.account.show', ['id' => $request->customer_id, 'tab' => 'payments'])->with('success', 'تم حذف الدفعة بنجاح');
    }  
    public function filter(Request $request){
        $query = CustomerInvoices::query();

        if ($request->filled('searchText')) {
            $searchText = $request->searchText;
    
            $query->where(function ($q) use ($searchText) {
                $q->where('code', 'like', '%' . $searchText . '%')
                  ->orWhereHas('customer', function($q2) use ($searchText) {
                      $q2->where('name', 'like', '%' . $searchText . '%');
                  });
            });
        }
        
        if ($request->filled('start_date')) {
            $query->whereDate('date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('date', '<=', $request->end_date);
        }

        if ($request->filled('invoice_category')) {
            $query->where('category', $request->invoice_category);
        }

        $invoices_list = $query->orderBy('date', 'desc')->paginate(100);

        return view('customer.invoices.invoice_table', ['invoices_list' => $invoices_list])->render();
    }

    public function filterByCustomer(Request $request)
    {
        $query = CustomerInvoices::query()
            ->where('customer_id', $request->customer_id); // شرط العميل ثابت
    
        if ($request->filled('searchCode')) {
            $query->where('code', $request->searchCode);
        }
    
        if ($request->filled('invoice_type')) {
            $query->where('type', $request->invoice_type);
        }
    
        if ($request->filled('invoice_staute')) {
            if ($request->invoice_staute === 'unpaid') {
                $query->where(function ($q) {
                    $q->where('staute', 0)
                      ->orWhere('staute', 2);
                });
            } else {
                $query->where('staute', $request->invoice_staute);
            }
        }
    
        if ($request->filled('start_date')) {
            $query->whereDate('date', '>=', $request->start_date);
        }
    
        if ($request->filled('end_date')) {
            $query->whereDate('date', '<=', $request->end_date);
        }
    
        $invoices_list = $query->orderBy('date', 'desc')->paginate(100);
    
        return view('customer.invoices.invoice_table', [
            'invoices_list' => $invoices_list
        ])->render();
    }
    
    public function show($code)
    {
        // جلب الفاتورة سواء كانت محذوفة softdelete أو لا
        $invoice = CustomerInvoices::withTrashed()->where('code', $code)->firstOrFail();
    
        // جلب التكاليف المرتبطة بها
        $nonProfitCosts = $invoice->costs()->get();
    
        // جلب آخر إعدادات التطبيق
        $app = App::latest()->first();
    
        return view('customer.invoices.show', compact('invoice', 'app', 'nonProfitCosts'));
    }
    

    public function deleteInv(Request $request)
    {
        DB::beginTransaction();
        try {
            $invoice = CustomerInvoices::findOrFail($request->id);
            $customer = Customer::findOrFail($request->customer_id);
    
            if ($invoice->dues()->exists()) {
                // فاتورة آجل: حذف المستحقات فقط
                $invoice->dues()->delete();
            } else {
                // فاتورة كاش: عمل مرتجع لكل حركة خزنة مرتبطة بالفاتورة
                $transactions = Account_transactions::where('source_code', $invoice->code)->get(); // أو Transaction::where('source_code', $invoice->code)->get();
    
                foreach ($transactions as $trans) {
                    $trans->replicate()->fill([
                        'amount' => -$trans->amount,
                        'direction' => $trans->direction === 'in' ? 'out' : 'in',
                        'transaction_type' => 'refund',
                        'description' => 'مرتجع فاتورة بيع '.$invoice->code,
                        'date' => now(),
                    ])->save();
                }
            }
    
            // حذف حركة الستوك المتعلقة بالفاتورة
            Stock_movement::where('source_code', $invoice->code)->delete();
            
            // حذف الأرباح 
            $this->ProfitDistribution($invoice);
    
            // حذف الفاتورة نفسها
            $invoice->delete();

    
            DB::commit();
    
            return redirect()->route('customer.account.show', $customer->id)
                             ->with('success', 'تم عمل مرتجع للفاتورة بنجاح');
    
        } catch (\Exception $e) {
            DB::rollBack();
            return $e->getMessage();
        }
    }

    public function returnedInvoices(){
        $invoices_list = CustomerInvoices::onlyTrashed()->orderBy('deleted_at', 'desc')->paginate(100);
        return view('customer.invoices.returned', compact('invoices_list'));
    }

   public function download($id)
{
    $invoice = CustomerInvoices::with([
        'customer',
        'supplier',
        'items.product.category',  // عناصر الفاتورة
        'costs.expenseItem'
    ])->findOrFail($id);

    $app = App::latest()->first();

    // التكاليف التي على العميل فقط
    $costs = $invoice->costs->where('effect_cost', 'customer');
    $customerCosts = $costs->sum(fn($c) => abs($c->amount));

    // الإجمالي النهائي للعميل
    $totalWithCustomerCosts = $invoice->final_total + $customerCosts;

    // تحديد نوع الفاتورة
    $isLa7amat = $invoice->category === 'la7amat';

    // تمرير المتغيرات حسب نوع الفاتورة
    $html = view('customer.invoices.invoice-pdf', compact(
        'invoice',
        'app',
        'costs',
        'customerCosts',
        'totalWithCustomerCosts',
        'isLa7amat'
    ))->render();

    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4',
        'default_font' => 'dejavusans',
        'margin_left' => 10,
        'margin_right' => 10,
        'margin_top' => 15,
        'margin_bottom' => 15,
    ]);

    $mpdf->WriteHTML($html);

    return response($mpdf->Output('invoice_'.$invoice->code.'.pdf', 'I'), 200)
        ->header('Content-Type', 'application/pdf');
}


}
