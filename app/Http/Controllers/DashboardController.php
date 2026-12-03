<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerInvoices;
use App\Models\Due;
use App\Models\Exponse;
use App\Models\ExternalDebts;
use App\Models\Supplier;
use App\Models\Supplier_invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index(){
        $data['suppliersCount'] = Supplier::count();
        $data['total_Purchase'] = Supplier_invoice::sum('total_amount_invoice');
        $data['customerCount'] = Customer::count();
        $data['customerInvoiceCount'] = CustomerInvoices::count();
        $data['total_sales'] = CustomerInvoices::sum('final_total');
        $data['profitCount'] = CustomerInvoices::sum('total_profit');
        $data['receivables'] = Due::sum('amount') - Due::sum('paid_amount');
        $data['payables'] = ExternalDebts::sum('amount') - ExternalDebts::sum('paid');
        $data['totalExpenses'] = Exponse::where('effect_cost', 'warehouse')->sum('amount');
        return view('dashboard', $data);
    }

    public function salesChart(Request $request)
    {
        try {
            $user = auth()->user();
    
            // if ($user->type != 1) {
            //     return response()->json(['error' => 'غير مسموح بعرض الإحصائيات البيانية'], 403);
            // }
    
            $start = $request->input('start');
            $end   = $request->input('end');
    
            // إجمالي المبيعات اليومية (بعد الخصومات)
            $salesQuery = DB::table('customer_invoices')
                ->selectRaw('DATE(date) as day, SUM(final_total) as total_sales')
                ->groupBy('day')
                ->orderBy('day', 'ASC');
    
            if ($start && $end) {
                $salesQuery->whereBetween('date', [$start, $end]);
            }
    
            $salesData = $salesQuery->get()->keyBy('day');
    
            // إجمالي المشتريات + التكاليف اليومية
            $costsQuery = DB::table('supplier_invoices')
                ->selectRaw('DATE(invoice_date) as day, SUM(total_amount_invoice + cost_price) as total_costs')
                ->groupBy('day')
                ->orderBy('day', 'ASC');
    
            if ($start && $end) {
                $costsQuery->whereBetween('invoice_date', [$start, $end]);
            }
    
            $costsData = $costsQuery->get()->keyBy('day');
    
            // دمج الأيام
            $allDays = collect(array_unique(array_merge(
                $salesData->keys()->toArray(),
                $costsData->keys()->toArray()
            )))->sort();
    
            $chartData = $allDays->map(function($day) use ($salesData, $costsData) {
                return [
                    'day'         => $day,
                    'total_sales' => (float) ($salesData[$day]->total_sales ?? 0),
                    'total_costs' => (float) ($costsData[$day]->total_costs ?? 0),
                ];
            });
    
            return response()->json($chartData->values()->all());
    
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    
    
    public function profitLossChart()
    {
        $user = auth()->user();
    
        // if ($user->type != 1) {
        //     return response()->json(['error' => 'غير مسموح بعرض الإحصائيات البيانية'], 403);
        // }
    
        // إجمالي المشتريات (فاتورة المورد + التكاليف)
        $totalPurchases = Schema::hasTable('supplier_invoices')
            ? (float) DB::table('supplier_invoices')->selectRaw('SUM(total_amount_invoice + cost_price) as total')->value('total')
            : 0;
    
        $totalCosts = $totalPurchases; // الآن التكاليف الإجمالية
    
        // صافي الربح من المبيعات
        $netProfit = (Schema::hasTable('customer_invoices') && Schema::hasColumn('customer_invoices', 'total_profit'))
            ? (float) DB::table('customer_invoices')->sum('final_total')
            : 0;
    
        // بيانات الرسم البياني
        $pieData = [
            'labels' => ['إجمالي التكاليف', 'المبيعات'],
            'datasets' => [[
                'data' => [round($totalCosts, 2), round($netProfit, 2)],
                'backgroundColor' => ['#f87171', '#34d399'] // أحمر للتكاليف / أخضر للربح
            ]]
        ];
    
        return response()->json([
            'summary' => [
                'period' => 'حتى الآن',
                'total_costs' => round($totalCosts, 2),
                'net_profit' => round($netProfit, 2),
            ],
            'pie_chart' => $pieData,
        ]);
    }
    
    
    
    
}
