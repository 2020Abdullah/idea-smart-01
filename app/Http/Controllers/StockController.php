<?php

namespace App\Http\Controllers;

use App\Models\App;
use App\Models\Category;
use App\Models\InvoiceProductCost;
use App\Models\Product;
use App\Models\Stock;
use App\Models\Stock_adjustment;
use App\Models\Stock_adjustment_items;
use App\Models\Stock_movement;
use App\Models\StoreHouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Mpdf\Mpdf;

class StockController extends Controller
{
    public function index(Request $request, $store_id)
    {
        // 1. جلب المستودع
        $store = StoreHouse::findOrFail($store_id);
    
        // 2. جلب التصنيفات والمنتجات الفريدة من جدول stock حسب المستودع
        $categories = Stock::where('store_house_id', $store_id)
            ->with('category')
            ->get()
            ->pluck('category')
            ->unique('id')
            ->filter();
    
        $products = Stock::where('store_house_id', $store_id)
            ->with('product')
            ->get()
            ->pluck('product')
            ->unique('id')
            ->filter();
    
        $stocks = Stock::where('store_house_id', $store_id)->paginate(100);
    
        return view('stocks.index', compact('stocks', 'store', 'categories', 'products'));
    }
    

    public function show($store_id, $stock_id){
        $data['store'] = StoreHouse::where('id', $store_id)->first();
        $data['stock'] = Stock::where('store_house_id', $store_id)->where('id', $stock_id)->first();
        $data['stock_movments'] = Stock_movement::where('stock_id', $stock_id)->paginate(100);
        return view('stocks.show', $data);
    }

    public function stockFilter(Request $request)
    {
        // 1. التحقق من وجود store_id
        $store_id = $request->store_id;
        $store = StoreHouse::findOrFail($store_id);

        // 2. جلب التصنيفات والمنتجات الخاصة بالمخزن
        $categories = Stock::where('store_house_id', $store_id)
            ->with('category')
            ->get()
            ->pluck('category')
            ->unique('id')
            ->filter();

        $products = Stock::where('store_house_id', $store_id)
            ->with('product')
            ->get()
            ->pluck('product')
            ->unique('id')
            ->filter();

        // 3. إنشاء الاستعلام المبدئي
        $query = Stock::where('store_house_id', $store_id)
            ->with(['category', 'product']);

        // 4. تطبيق الفلاتر
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->filled('size')) {
            $query->where('size', $request->size);
        }

        if ($request->filled('length')) {
            $query->where('length', $request->length);
        }

        // 5. تنفيذ الاستعلام
        $stocks = $query->paginate(100);

        // 6. عرض نفس صفحة index ولكن بالنتائج المفلترة
        return view('stocks.stock_table', compact('stocks', 'store', 'categories', 'products'))
            ->with([
                'filters' => [
                    'start_date' => $request->start_date,
                    'end_date'   => $request->end_date,
                    'category_id' => $request->category_id,
                    'product_id' => $request->product_id,
                ]
            ]);
    }


    public function transctionFilter(Request $request){
        $query = Stock_movement::query();
        $stock = Stock::where('id', $request->stock_id)->first();

        if ($request->filled('moveType')) {
            $moveType = $request->moveType;
            $query->where('type', $moveType);
        }
        
        if ($request->filled('start_date')) {
            $query->whereDate('invoice_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('invoice_date', '<=', $request->end_date);
        }

        $stock_movments = $query->orderBy('date', 'desc')->paginate(100);

        return view('stocks.transaction_table', ['stock_movments' => $stock_movments, 'stock' => $stock])->render();
    
    }

    public function getStockProducts(){
        $store = StoreHouse::where('type', 'toridate')->first();
        $stocks = Stock::with('product', 'category', 'unit')->select('id', 'product_id', 'category_id', 'size', 'length' ,'unit_id')->get();
        return response()->json([
            'status' => true,
            'data' => $stocks
        ]);
    }

    public function getStockLa7amat(){
        $store = StoreHouse::where('type', 'la7amat')->first();
        $stocks = Stock::where('store_house_id', $store->id)->with('product', 'category')->select('id', 'product_id', 'category_id', 'size')->get();
        return response()->json([
            'status' => true,
            'data' => $stocks
        ]);
    }

    public function getStocks(Request $request)
    {
        $stock = Stock::with('category', 'unit')->findOrFail($request->stock_id);

        // إجمالي الكمية الخارجة
        $totalOut = $stock->movements()->where('type', 'out')->sum('quantity');

        // كل الشحنات الداخلة (مرتبة بالأقدم)
        $ins = $stock->movements()
            ->where('type', 'in')
            ->orderBy('date', 'asc')
            ->get(['id', 'quantity', 'source_code']);

        $currentCost = 0;
        $availableQty = 0; // الكمية المتاحة في الشحنة الحالية

        foreach ($ins as $in) {

            if ($totalOut < $in->quantity) {

                // // *** هذه هي الشحنة الحالية المتبقي منها كمية ***
                // $availableQty = $in->quantity - $totalOut;

                // جلب التكلفة من جدول costs
                $costRow = InvoiceProductCost::where('source_code', $in->source_code)
                    ->where('stock_id', $stock->id)
                    ->first();

                $currentCost = $costRow->cost_share ?? 0;

                break; 
            }

            // الشحنة خلصت
            $totalOut -= $in->quantity;
        }

        // لو خلصت كل الشحنات بالكامل
        if ($currentCost == 0) {
            $costRow = InvoiceProductCost::where('stock_id', $stock->id)
                ->latest('id')
                ->first();

            $currentCost = $costRow->cost_share ?? 0;
            // $availableQty = 0; // لا يوجد شحنة بها كمية متبقية
        }

        $all_in = $stock->movements()->where('type', 'in')->sum('quantity');
        $all_out = $stock->movements()->where('type', 'out')->sum('quantity');
        $availableQty = $all_in - $all_out;

        return response()->json([
            'status'             => true,
            'stock'              => $stock,
            'cost'               => (float) $currentCost,
            'available_quantity' => (float) $availableQty,   // ← الكمية المتاحة
        ]);
    }
    
    public function getProductCost(Request $request)
    {
        $productId  = $request->product_id;
        $categoryId = $request->category_id;
    
        // 1- هات الـ stock بناءً على المنتج والتصنيف
        $stock = Stock::where('product_id', $productId)
            ->where('category_id', $categoryId)
            ->first();
    
        if (!$stock) {
            // مفيش stock → يعني مفيش توريد سابق
            return response()->json([
                'status' => true,
                'data'   => [
                    'cost_share' => 0
                ]
            ]);
        }
    
        // 2- هات أول سعر تكلفة من جدول invoice_product_costs
        $lastCost = InvoiceProductCost::where('stock_id', $stock->id) // خلي بالك هنا لازم تستخدم id مش stock_id
            ->orderBy('id', 'asc')
            ->first();
    
        if ($lastCost) {
            return response()->json([
                'status' => true,
                'data'   => [
                    'cost_share' => $lastCost->cost_share
                ]
            ]);
        }
    
        // لو stock موجود بس مفيش تكلفة مسجلة له → رجع صفر
        return response()->json([
            'status' => true,
            'data'   => [
                'cost_share' => 0
            ]
        ]);
    }

    public function addStock(Request $request, $store_id)
    {
        $store = StoreHouse::findOrFail($store_id);

        $category = null;
        $product  = null;
    
        if ($request->cat_id) {
            $category = Category::find($request->cat_id);
        }
    
        if ($request->product_id) {
            $product = Product::find($request->product_id);
        }
    
        $data = [
            'store'    => $store,
            'category' => $category,
            'product'  => $product,
            'size'     => $request->size ?? '',
            'length'   => $request->length ?? '',
        ];
    
        return view('stocks.add', $data)->with('data', $data);
    }

    public function storeStock(Request $request)
    {
            $request->validate([
        'items' => 'required|array|min:1',
        'items.*.category_id' => 'required|integer|exists:categories,id',
        'items.*.product_id' => 'required|integer|exists:products,id',
        'items.*.size' => 'required',
        'items.*.length' => 'required',
        'items.*.quantity' => 'required|numeric|min:0.01',
        'items.*.movement_source' => 'required|in:inventory_surplus,inventory_shortage',
    ], [
        // رسائل عامة
        'items.required' => 'يجب إضافة بند واحد على الأقل.',
        'items.array' => 'البيانات المرسلة غير صحيحة.',
        'items.min' => 'يجب إضافة بند واحد على الأقل.',

        // category
        'items.*.category_id.required' => 'حقل الفئة مطلوب.',
        'items.*.category_id.integer' => 'حقل الفئة يجب أن يكون رقم صحيح.',
        'items.*.category_id.exists' => 'الفئة المحددة غير موجودة.',

        // product
        'items.*.product_id.required' => 'حقل المنتج مطلوب.',
        'items.*.product_id.integer' => 'حقل المنتج يجب أن يكون رقم صحيح.',
        'items.*.product_id.exists' => 'المنتج المحدد غير موجود.',

        // size & length
        'items.*.size.required' => 'حقل الطول مطلوب.',
        'items.*.length.required' => 'حقل العرض مطلوب.',

        // quantity
        'items.*.quantity.required' => 'حقل الكمية مطلوب.',
        'items.*.quantity.numeric' => 'الكمية يجب أن تكون رقم.',
        'items.*.quantity.min' => 'الكمية يجب أن تكون أكبر من صفر.',

        // movement_source
        'items.*.movement_source.required' => 'حقل نوع الإذن مطلوب.',
        'items.*.movement_source.in' => 'نوع الإذن غير صالح.',
    ]);
    
        foreach ($request->items as $item) {
    
            // البحث عن السطر في جدول الستوك
            $stock = Stock::where([
                'category_id' => $item['category_id'],
                'product_id'  => $item['product_id'],
                'size'        => $item['size'],
                'length'      => $item['length'],
            ])->first();
    
            // لو الستوك مش موجود → تجاهل أو اعمل throw error
            if (!$stock) {
                // ممكن ترجع رسالة خطأ
                // return back()->with('error', 'Stock record not found.');
                continue;
            }
    
            // حساب كمية المخزون النهائية بعد تحويل الوحدة
            $qty = $item['quantity'] * $stock->unit->conversion_factor;
    
            // تحديد نوع الحركة تلقائياً حسب movement_source
            // فائض → إضافة في المخزون
            // عجز → خصم من المخزون
            $movementType = match ($item['movement_source']) {
                'inventory_surplus'  => 'in',
                'inventory_shortage' => 'out',
                default => 'in', // fallback
            };
    
            // كتابة ملاحظة تلقائية حسب نوع الإذن
            $note = match ($item['movement_source']) {
                'inventory_surplus'  => 'إذن فائض جرد',
                'inventory_shortage' => 'إذن عجز جرد',
                default => 'حركة مخزون',
            };
    
            // إنشاء الحركة
            Stock_movement::create([
                'related_type'    => null,
                'related_id'      => null,
                'stock_id'        => $stock->id,
                'type'            => $movementType,  // in | out
                'quantity'        => $qty,
                'note'            => $note,
                'source_code'     => null,
                'movement_source' => $item['movement_source'],
                'date'            => now(),
                'user_id'         => auth()->user()->id,
            ]);
            
            return redirect()->route('stocks.view', $stock->store_house_id)->with('success', 'تم إضافة الإذن بنجاح');
        }
    }
    
    public function adjustmentView(){
        $Stocks_adjustment = Stock_adjustment::all();
        $store_list = StoreHouse::all();
        return view('adjustment.index',compact('Stocks_adjustment', 'store_list'));
    }

    public function adjustmentShow(Request $request){
        $id = $request->id;
        $adjustment = Stock_adjustment::where('id', $id)->first();
        $company = App::first();
        return view('adjustment.show',compact('adjustment', 'company'));
    }

    public function adjustmentDelete(Request $request){
        $id = $request->id;
        Stock_adjustment::where('id', $id)->delete();
        return back()->with('success', 'تم حذف الجرد بنجاح');
    }

    public function adjustmentexportPdf(Request $request){
        $id = $request->id;
        $inventory = Stock_adjustment::findOrFail($id); // جلب بيانات الجرد
        $company = App::first();

        // إعدادات mPDF
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_top' => 10,
            'margin_bottom' => 10,
        ]);

        // دعم الخطوط العربية (تأكد من إعداد الخطوط في mPDF إذا لزم الأمر)
        $mpdf->autoScriptToLang = true;
        $mpdf->autoLangToFont = true;

        // تحميل صفحة الـ Blade (استخدم مسار العرض الخاص بك)
        $html = view('adjustment.pdf_template', compact('inventory', 'company'))->render();
        
        $mpdf->WriteHTML($html);
        $mpdf->Output('adjustment.pdf_template', 'I'); // 'I' للعرض في المتصفح، 'D' للتحميل المباشر
    }

    public function adjustmentAdd(){
        $store_list = StoreHouse::all();
        return view('adjustment.add', compact('store_list'));
    }

    public function adjustmentFilter(Request $request){
        $query = Stock_adjustment::query();

        if ($request->filled('store_id')) {
            $store_id = $request->store_id;
            $query->where('store_house_id', $store_id);
        }
        
        if ($request->filled('date')) {
            $query->where('date', $request->start_date);
        }

        $Stocks_adjustment = $query->orderBy('date', 'desc')->paginate(100);
        $store_list = StoreHouse::all();

        return view('adjustment.adjustment_table', ['Stocks_adjustment' => $Stocks_adjustment, 'store_list' => $store_list])->render();
    
    }

    public function getCateByStore(Request $request){
        $request->validate([
            'store_id' => 'required|exists:store_houses,id',
        ]);
        
        $store_id = $request->store_id;
    
        $stocks = Stock::with('category')
                ->where('store_house_id', $store_id)
                ->select('category_id')
                ->distinct()
                ->get();    

        return response()->json([
            'status' => true,
            'data' => $stocks
        ]);
    }

    public function getDataStocks(Request $request)
    {
        $query = Stock::with([
            'category',
            'product',
            'unit',
        ])
        ->withSum([
            'movements as total_in' => function ($q) {
                $q->where('type', 'in');
            }
        ], 'quantity')
        ->withSum([
            'movements as total_out' => function ($q) {
                $q->where('type', 'out');
            }
        ], 'quantity')
        ->where('store_house_id', $request->store_id);

        // إذا اختار المستخدم Stock معين
        if (!empty($request->cate_id)) {
            $query->where('category_id', $request->cate_id);
        }

        $stocks = $query->get();

        return response()->json([
            'status' => true,
            'data'   => $stocks,
        ]);
    }

    public function saveAdjustment(Request $request)
    {
        DB::beginTransaction();

        try {

            $adjustment = Stock_adjustment::create([
                'store_house_id' => $request->store_id,
                'date' => $request->date ?? now(),
                'note' => $request->note ?? '',
                'created_by' => auth()->user()->id,
            ]);

            foreach ($request->items as $item) {

                $difference =
                    $item['actual_qty'] - $item['system_qty'];

                Stock_adjustment_items::create([
                    'stock_adjustment_id' => $adjustment->id,
                    'stock_id'      => $item['stock_id'],
                    'system_qty'    => $item['system_qty'],
                    'actual_qty'    => $item['actual_qty'],
                    'difference'    => $difference,
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'data' => $request->store_id,
                'message' => 'تم حفظ الجرد واعتماد التسويات بنجاح.'
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
 
}
