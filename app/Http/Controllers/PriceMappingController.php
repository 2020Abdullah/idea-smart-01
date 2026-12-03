<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use App\Models\Supplier;
use App\Models\SupplierPriceMapping;
use App\Models\Unit;
use Illuminate\Http\Request;

class PriceMappingController extends Controller
{
    public function index(Request $request){
        $supplier = null;

        if ($request->has('supplier_id') && $request->supplier_id !== null) {
            $supplier = Supplier::findOrFail($request->supplier_id);
            $list_price = SupplierPriceMapping::where('supplier_id', $request->supplier_id)
                            ->latest()
                            ->paginate(50);
        } else {
            $list_price = SupplierPriceMapping::latest()->paginate(50);
        }
        return view('suppliers.price.index', compact('list_price', 'supplier'));
    }
    public function add($id){
        $supplier = Supplier::findOrFail($id);
        $list_price = SupplierPriceMapping::where('supplier_id', $id)->get();
        $units = Unit::all();
        return view('suppliers.price.sync', compact('supplier', 'list_price', 'units'));
    }

    public function sync(Request $request){
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'prices' => 'required|array',
            'prices.*.category_id' => 'required|exists:categories,id',
            'prices.*.product_id'  => 'required|exists:products,id',
            'prices.*.price'       => 'required|numeric|min:0',
        ]);
    
        $supplier = Supplier::findOrFail($request->supplier_id);
        
        // نجهز البيانات لشكل يناسب sync()
        foreach ($request->prices as $price) {
            SupplierPriceMapping::updateOrCreate(
                [
                    'supplier_id' => $request->supplier_id,
                    'category_id' => $price['category_id'],
                    'product_id'  => $price['product_id'],
                ],
                [
                    'price' => $price['price'],
                    'unit_name' => $price['unit'],
                ]
            );
        }
    
        return redirect()->route('supplier.account.show', ['id' => $request->supplier_id, 'page' => 'prices'])->with('success', 'تم إضافة البيانات بنجاح');
    }

    public function updatePrice(Request $request)
    {
        $request->validate([
            'id'    => 'required|exists:supplier_price_mappings,id',
            'price' => 'required|numeric|min:0',
        ]);

        $price = SupplierPriceMapping::findOrFail($request->id);
        $price->update([
            'price' => $request->price,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'تم تحديث السعر بنجاح',
            'price' => number_format($price->price, 2)
        ]);
    }

    public function getSupplierPrice(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'category_id' => 'required|exists:categories,id',
            'product_id'  => 'required|exists:products,id',
        ]);


        $price = SupplierPriceMapping::where('supplier_id', $request->supplier_id)
            ->where('category_id', $request->category_id)
            ->where('product_id', $request->product_id)
            ->value('price');

        return response()->json(['price' => $price]);
    }


    public function getSuppliers()
    {
        $suppliers = Supplier::all();
        return response()->json([
            'status' => true,
            'data' => $suppliers
        ]);
    }

}
