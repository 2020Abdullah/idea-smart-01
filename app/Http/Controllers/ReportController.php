<?php

namespace App\Http\Controllers;

use App\Models\Exponse;
use App\Models\ExponseItem;
use App\Models\Profit;
use App\Models\ProfitItem;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(){
        return view('reports.index');
    }

    public function getReportItem(Request $request){
        $report_type = $request->report_type;   
        $items = '';
        if($report_type === 'expense'){
            $items = ExponseItem::all();
            return response()->json([
                'data' => $items
            ]);
        }
        $items = ProfitItem::all();
        return response()->json([
            'data' => $items
        ]);
    }

    public function reportCreate(Request $request){
        if ($request->report_type === 'expense') {

            $query = Exponse::query();

            // لو طلب كل العناصر
            if ($request->report_item == null) {

                if ($request->filled('date_from')) {
                    $query->whereDate('date', '>=', $request->date_from);
                }
                if ($request->filled('date_to')) {
                    $query->whereDate('date', '<=', $request->date_to);
                }

            } else {
                // لو اختار عنصر معين
                $query->where('expense_item_id', $request->report_item);

                if ($request->filled('date_from')) {
                    $query->whereDate('date', '>=', $request->date_from);
                }
                if ($request->filled('date_to')) {
                    $query->whereDate('date', '<=', $request->date_to);
                }
            }
        }
        else {
            $query = Profit::query();
            // لو طلب كل العناصر
            if ($request->report_item == null) {

                if ($request->filled('date_from')) {
                    $query->whereDate('date', '>=', $request->date_from);
                }
                if ($request->filled('date_to')) {
                    $query->whereDate('date', '<=', $request->date_to);
                }

            } else {
                // لو اختار عنصر معين
                $query->where('profit_item_id', $request->report_item);

                if ($request->filled('date_from')) {
                    $query->whereDate('date', '>=', $request->date_from);
                }
                if ($request->filled('date_to')) {
                    $query->whereDate('date', '<=', $request->date_to);
                }
            }
        }

        $report_list = $query->orderBy('date', 'desc')->get();

        return response()->json([
            'data' => $report_list,
            'report_type' => $request->report_type
        ]);
    }
}
