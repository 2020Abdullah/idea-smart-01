<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerPriceMap;
use App\Models\Stock;
use Illuminate\Http\Request;

class CustomerPriceMapController extends Controller
{
    public function index(Request $request){
        $customer = null;

        if ($request->has('customer_id') && $request->customer_id !== null) {
            $customer = Customer::findOrFail($request->customer_id);
            $list_price = CustomerPriceMap::where('customer_id', $request->customer_id)
                            ->latest()
                            ->paginate(50);
        } else {
            $list_price = CustomerPriceMap::latest()->paginate(50);
        }
        return view('customer.price.index', compact('list_price', 'customer'));
    }

    public function add($id){
        $customer = Customer::findOrFail($id);
        $list_price = CustomerPriceMap::where('customer_id', $id)->get();
        return view('customer.price.sync', compact('customer', 'list_price'));
    }

    public function sync(Request $request){
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'prices' => 'required|array',
            'prices.*.category_id' => 'required|exists:categories,id',
            'prices.*.product_id'  => 'required|exists:products,id',
            'prices.*.price_sale'       => 'required|numeric|min:0',
        ]);
    
        $customer = Customer::findOrFail($request->customer_id);
        
        // نجهز البيانات لشكل يناسب sync()
        foreach ($request->prices as $price) {
            CustomerPriceMap::updateOrCreate(
                [
                    'customer_id' => $request->customer_id,
                    'category_id' => $price['category_id'],
                    'product_id'  => $price['product_id'],
                ],
                [
                    'price_sale' => $price['price_sale'],
                    'price_cost' => $price['price_cost'],
                ]
            );
        }
    
        return redirect()->route('customer.price.map', ['customer_id' => $customer->id])->with('success', 'تم إضافة البيانات بنجاح');
    }

    public function updatePrice(Request $request)
    {
        $request->validate([
            'id'    => 'required|exists:customer_price_maps,id',
            'price_sale' => 'required|numeric|min:0',
        ]);
    
        $price = CustomerPriceMap::findOrFail($request->id);
        $price->update([
            'price_sale' => $request->price_sale,
        ]);
    
        return response()->json([
            'status' => true,
            'message' => 'تم تحديث السعر بنجاح',
            'price_sale' => number_format($price->price_sale, 2),
            'price_cost' => number_format($price->price_cost, 2)
        ]);
    }

    public function getCustomerPrice(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'stock_id'  => 'required|exists:stocks,id',
        ]);

        $stock = Stock::with('category')->findOrFail($request->stock_id);

        $price = CustomerPriceMap::where('customer_id', $request->customer_id)
            ->where('category_id', $stock->category_id)
            ->where('product_id', $stock->product_id)
            ->value('price_sale');

        return response()->json([
            'price' => $price,
            'stock' => $stock
        ]);
    }

}
