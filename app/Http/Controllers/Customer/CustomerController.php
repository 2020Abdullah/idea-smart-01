<?php

namespace App\Http\Controllers\Customer;

use App\Exports\CustomerTemplateExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\CustomerRequest;
use App\Imports\CustomerImport;
use App\Models\App;
use App\Models\Customer;
use App\Models\CustomerInvoices;
use App\Models\CustomerPriceMap;
use App\Models\Exponse;
use App\Models\paymentTransaction;
use App\Models\Warehouse;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Mpdf\Mpdf;

class CustomerController extends Controller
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
        $customer_list = Customer::latest()->paginate(50);
        return view('customer.index', compact('customer_list'));
    }

    public function add(){
        return view('customer.add');
    }

    public function edit($id){
        $customer = Customer::where('id', $id)->firstOrFail();
        return view('customer.edit', compact('customer'));
    }

    public function store(CustomerRequest $request){
        DB::beginTransaction();
        try {
            $customer = new Customer();
            $customer->name = $request->name;
            $customer->phone = $request->phone;
            $customer->busniess_name = $request->busniess_name;
            $customer->busniess_type = $request->busniess_type;
            $customer->whatsUp = $request->whatsUp;
            $customer->place = $request->place;
            $customer->notes = $request->notes;
            $customer->user_id = $this->user_id;
            $customer->save();

            $customer->account()->create([
                'name' => 'حساب العميل: ' . $customer->name,
                'type' => 'customer',
            ]);
            DB::commit();
        }
        catch(Exception $e){
            DB::rollBack();
            return back()->with('error', 'حدث خطأ ما برجاء الإتصال بالدعم للمساعدة');        
        }
        return redirect()->route('customer.index')->with('success', 'تم إضافة بيانات العميل بنجاح');
    }

    public function update(CustomerRequest $request){
        DB::beginTransaction();
        try {
            $customer = Customer::where('id', $request->id)
                                ->firstOrFail();
            $customer->name = $request->name;
            $customer->phone = $request->phone;
            $customer->busniess_name = $request->busniess_name;
            $customer->busniess_type = $request->busniess_type;
            $customer->whatsUp = $request->whatsUp;
            $customer->place = $request->place;
            $customer->notes = $request->notes;
            $customer->save();

            $customer->account()->update([
                'name' => 'حساب العميل: ' . $customer->name,
            ]);
            DB::commit();
        }
        catch(Exception $e){
            DB::rollBack();
            return back()->with('error', 'حدث خطأ ما برجاء الإتصال بالدعم للمساعدة');        
        }
        return redirect()->route('customer.index')->with('success', 'تم تحديث بيانات العميل بنجاح');
    }

    public function showAccount($id){
        $tab = request('tab');
        $data['warehouse_list'] = Warehouse::all();
        $data['customer'] = Customer::where('id', $id)
                                    ->firstOrFail();
        $data['payments'] = $data['customer']->paymentTransactions()->orderBy('payment_date', 'desc')->paginate(100);
        
        if($tab === 'la7amat'){
            $data['invoices_list'] = CustomerInvoices::where('category', 'la7amat')->where('customer_id', $id)
                                                    ->orderBy('date', 'desc')
                                                    ->paginate(100);
        }
        else {
            $data['invoices_list'] = CustomerInvoices::where('category', 'toridate')->where('customer_id', $id)
            ->orderBy('date', 'desc')
            ->paginate(100);
        }
        $data['list_price'] = CustomerPriceMap::where('customer_id', $id)
        ->latest()
        ->paginate(50);
        return view('customer.Account', $data);
    }

    public function searchPayement(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ]);

        $query = Customer::findOrFail($request->customer_id)
                    ->paymentTransactions();

        $query->whereBetween('payment_date', [
            $request->start_date,
            $request->end_date
        ]);

        $payments = $query->latest('payment_date')
                        ->paginate(50);

        return view('customer.payment.table', compact('payments'))->render();
    }

    public function exportAccount(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date',
        ]);

        $app = App::latest()->first();
        $customer = Customer::findOrFail($request->customer_id);

        // الفواتير خلال الفترة + تكاليفها خلال نفس الفترة
        $invoices = CustomerInvoices::with(['costs' => function ($q) use ($request) {
                $q->where('effect_cost', 'customer')
                ->whereBetween('date', [$request->start_date, $request->end_date]);
            }])
            ->where('customer_id', $customer->id)
            ->whereBetween('date', [$request->start_date, $request->end_date])
            ->orderBy('date')
            ->get();

        // المدفوعات خلال الفترة
        $payments = $customer->paymentTransactions()
            ->whereBetween('payment_date', [$request->start_date, $request->end_date])
            ->get();

        // المصروفات المباشرة (غير مرتبطة بفاتورة) خلال الفترة
        $expenses = Exponse::where('effect_cost', 'customer')
            ->whereNull('expenseable_id')
            ->whereBetween('date', [$request->start_date, $request->end_date])
            ->get();

        /*
        |===============================
        |       الملخص الشامل
        |===============================
        */

        // إجمالي الفواتير بعد الخصومات
        $total_invoices = $invoices->sum(function ($inv) {
            return ($inv->final_total ?? 0) - ($inv->discount_amount ?? 0);
        });

        $total_invoices_without_cash = $invoices->where('type', '!=' ,'cash')->sum(function ($inv) {
            return ($inv->final_total ?? 0) - ($inv->discount_amount ?? 0);
        });

        // إجمالي المدفوعات
        $total_payments = $payments->sum('amount');

        // إجمالي تكاليف الفواتير داخل الفترة
        $total_invoice_costs = $invoices->where('effect_cost', 'customer')->sum(function ($inv) {
            return $inv->costs->sum('amount');
        });

        // إجمالي المصروفات المباشرة
        $total_direct_expenses = $expenses->sum('amount');

        // إجمالي التكاليف الإضافية
        $total_expenses = $total_invoice_costs + $total_direct_expenses;

        // الرصيد النهائي
        $final_balance = $total_invoices_without_cash - $total_payments + $total_expenses;
        
        // رصيد الفترة
        $total_balance = $customer->balance;

        return response()->streamDownload(function () use (
            $app,
            $customer,
            $invoices,
            $payments,
            $expenses,
            $request,
            $total_invoices,
            $total_payments,
            $total_expenses,
            $total_balance,
            $final_balance
        ) {
            $html = view('customer.show_account_pdf', [
                'app'             => $app,
                'customer'        => $customer,
                'invoices'        => $invoices,
                'payments'        => $payments,
                'expenses'        => $expenses,

                'first_inv_date'  => $request->start_date,
                'last_inv_date'   => $request->end_date,

                // تمرير الملخص للواجهه
                'total_invoices'  => $total_invoices,
                'total_payments'  => $total_payments,
                'total_expenses'  => $total_expenses,
                'total_balance'   => $total_balance,
                'final_balance'   => $final_balance,
            ])->render();

            $mpdf = new \Mpdf\Mpdf([
                'mode' => 'utf-8',
                'format' => 'A4',
                'default_font' => 'Arial',
            ]);

            $mpdf->WriteHTML($html);
            echo $mpdf->Output('', 'I');
        }, 'account.pdf', [
            'Content-Type' => 'application/pdf',
        ]);
    }


    public function downloadTemplate(){
        return Excel::download(new CustomerTemplateExport, 'نموذج_العملاء.xlsx');
    }

    public function importData(Request $request){
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls',
        ]);

        Excel::import(new CustomerImport, $request->file('file'));

        return back()->with('success', 'تم استيراد العملاء بنجاح');
    }

    public function profile($id){
        $data['customer'] = Customer::findOrFail($id);
        return view('customer.profile', $data);
    }

    public function filter(Request $request)
    {
        $query = Customer::query();
    
        if ($request->filled('customer')) {
            $query->where('name', 'like', '%' . $request->customer . '%');
        }
    
        $customer_list = $query->orderBy('created_at', 'desc')->paginate(50);
    
        return view('customer.customer_list', ['customer_list' => $customer_list])->render();
    }

    public function delete(Request $request){
        $customer = Customer::findOrFail($request->customer_id);
        if($customer->invoices()->count() > 0 || $customer->balance > 0 || $customer->balance < 0){
            return back()->with('error', 'فشل الحذف لوجود رصيد لهذا العميل برجاء حذف الفواتير وإعادة المحاولة مرة أخرى');
        }
        $customer->delete();
        return back()->with('success', 'تم حذف العميل بنجاح');
    }
    
}
