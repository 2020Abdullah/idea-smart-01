<?php

namespace App\Http\Controllers;

use App\Models\Profit;
use App\Models\ProfitItem;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class ProfitItemController extends Controller
{
    public function index(){
        $profitItems = ProfitItem::all();
        return view('profits.index', compact('profitItems'));
    }
    public function store(Request $request){
        $profitItem = new ProfitItem();
        $profitItem->name = $request->name;
        $profitItem->save();
        return back()->with('success', 'تم إضافة البيانات بنجاح');
    }
    public function update(Request $request){
        $profitItem = ProfitItem::findOrFail($request->id);
        $profitItem->name = $request->name;
        $profitItem->save();
        return back()->with('success', 'تم تحديث البيانات بنجاح');
    }
    public function delete(Request $request){
        $profitItem = ProfitItem::findOrFail($request->id);
        $profitItem->delete();
        return back()->with('success', 'تم تحديث البيانات بنجاح');
    }

    public function show($id){
        $profitItems = ProfitItem::findOrFail($id);
        $profits = Profit::where('profit_item_id' ,$id)->with('invoice')->paginate(100);
        $warehouses = Warehouse::all();
        $amounts = $profitItems->profits->sum('amount');
        return view('profits.show', compact('profitItems', 'profits', 'warehouses', 'amounts'));
    }

    public function filter(Request $request)
    {
        $profitItems = ProfitItem::findOrFail($request->item_id);

        $query = Profit::where('profit_item_id', $profitItems->id);

        // فلترة بالحساب
        if ($request->filled('account_id')) {
            $query->where('account_id', $request->account_id);
        }

        // فلترة من تاريخ
        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }

        // فلترة إلى تاريخ
        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        // حساب إجمالي المبلغ بنفس الفلترة
        $amounts = (clone $query)->sum('amount');

        // عرض البيانات
        $profits = $query->latest()->paginate(100);

        $warehouses = Warehouse::all();

        return view('profits.data_items', compact(
            'profits',
            'amounts',
            'profitItems',
            'warehouses'
        ))->render();
    }
}
