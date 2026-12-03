<?php

namespace App\Http\Controllers;

use App\Http\Requests\Product\ProductRequest;
use App\Models\Category;
use App\Models\InvoiceProductCost;
use App\Models\Product;
use App\Models\Stock;
use App\Models\Supplier_invoice;
use App\Models\Supplier_invoice_item;
use App\Models\Unit;
use Exception;
use Illuminate\Http\Request;

class ProductController extends Controller
{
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

    public function index(){
        $products = Product::all();
        $categories = Category::all();
        return view('product.index', compact('products', 'categories'));
    }

    public function add(){
        $data['categories'] = Category::all();
        $data['units'] = Unit::all();
        return view('product.add', $data);
    }

    public function edit($id){
        $data['categories'] = Category::doesntHave('children')->get();
        $data['product'] = Product::findOrFail($id);
        return view('product.edit', $data);
    }

    public function store(ProductRequest $request){
        try {
            $product = new Product();
            $product->category_id = $request->final_category_id;
            $product->name = $request->name;
            $product->save();
            return redirect()->route('product.index')->with('success', 'تم حفظ البيانات بنجاح');
        }
        catch(Exception $e){
            return $e->getMessage();
        }
    }

    public function update(ProductRequest $request){
        try {
            $product = Product::findOrFail($request->id);
            $product->category_id = $request->final_category_id;
            $product->name = $request->name;
            $product->save();
            return redirect()->route('product.index')->with('success', 'تم تحديث البيانات بنجاح');
        }
        catch(Exception $e){
            return $e->getMessage();
        }
    }

    public function delete(Request $request){
        try {
            $product = Product::findOrFail($request->id);

            $hasTransactions = Stock::whereIn('product_id', [$product->id])->exists();
            $hasPurchases = Supplier_invoice_item::whereIn('product_id', [$product->id])->exists();
    
            if ($hasTransactions || $hasPurchases) {
                return back()->with('error', 'غير مسموح بحذف هذا المنتج لأنه مرتبط بحركات بيع/توريد.');
            }

            $product->delete();
            return back()->with('success', 'تم حذف البيانات بنجاح');
        }
        catch(Exception $e){
            return $e->getMessage();
        }
    }

    public function filterProduct(Request $request)
    {
        $query = Product::query()->with('category.parent');

        // فلترة حسب التصنيف (يشمل الأبناء)
        if ($request->filled('category_id')) {

            $categoryIds = Category::where('id', $request->category_id)
                ->orWhere('parent_id', $request->category_id)
                ->pluck('id');

            $query->whereIn('category_id', $categoryIds);
        }

        // فلترة حسب المنتج
        if ($request->filled('product_id')) {
            $query->where('id', $request->product_id);
        }

        $products = $query->latest()->get();

        return view('product.product_table', compact('products'))->render();
    }

    public function getProducts(Request $request)
    {
        $products = Product::where('category_id', $request->category_id)->get();
    
        return response()->json([
            'data' => $products
        ]);
    }

    public function showPrice(){
        $data['ProductCost'] = InvoiceProductCost::with('invoice', 'stock')->paginate(100);
        $data['categories'] = Stock::
        with('category')
        ->get()
        ->pluck('category')
        ->unique('id')
        ->filter();

        $data['products'] = Stock::
             with('product')
            ->get()
            ->pluck('product')
            ->unique('id')
            ->filter();
        return view('product.price', $data);
    }

    public function setCost(Request $request)
    {
        $selected = InvoiceProductCost::findOrFail($request->id);
    
        $selected->base_cost = $this->normalizeNumber($request->base_cost);
        $selected->cost_share = $this->normalizeNumber($request->cost_share);
        $selected->save();
    
        // اجلب الفاتورة كموديل
        $invoice = Supplier_invoice::find($selected->supplier_invoice_id);
    
        if ($invoice) {
            $invoice->items()
                ->where('category_id', $selected->category_id)
                ->where('product_id', $selected->product_id)
                ->update([
                    'cost_stock' => $this->normalizeNumber($request->cost_share)
                ]);
        }
    
        return back()->with('success', 'تم تعيين سعر الشراء والتكلفة بنجاح');
    }
    

    public function filterPrice(Request $request){
        $query = InvoiceProductCost::query();
    
        if ($request->filled('start_date')) {
            $query->whereDate('date', '>=', $request->start_date);
        }
    
        if ($request->filled('end_date')) {
            $query->whereDate('date', '<=', $request->end_date);
        }
    
        if ($request->filled('supplier')) {
            $query->whereHas('invoice.supplier', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->supplier . '%');
            });
        }

        if ($request->filled('category_id')) {
            $query->whereHas('stock.category', function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        if ($request->filled('product_id')) {
            $query->whereHas('stock.product', function ($q) use ($request) {
                $q->where('product_id', $request->product_id);
            });
        }
    
        $ProductCost = $query->with([
            'invoice.supplier',
            'stock.category',
            'stock.product',
            'stock.unit'
        ])
        ->orderBy('date', 'desc')
        ->paginate(100);
    
        return view('product.price_table', compact('ProductCost'))->render();
    }
    
}
