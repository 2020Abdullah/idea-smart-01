<?php

namespace App\Http\Controllers\Supplier;
use App\Http\Controllers\Controller;
use App\Exports\SuppliersDataExport;
use App\Exports\SuppliersTemplateExport;
use App\Imports\SuppliersImport;
use App\Models\App;
use App\Models\CustomerInvoices;
use App\Models\Exponse;
use App\Models\Supplier;
use App\Models\Supplier_invoice;
use App\Models\SupplierPriceMapping;
use App\Models\Warehouse;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Mpdf\Mpdf;

class SupplierController extends Controller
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
        $suppliers_list = Supplier::paginate(50);
        return view('suppliers.index', compact('suppliers_list'));
    }

    public function add(){
        return view('suppliers.add');
    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required'
        ],[
            'name.required' => 'يجب إدخال اسم المورد !'
        ]);
        try {
            $Supplier = new Supplier();
            $Supplier->name = $request->name;
            $Supplier->phone = $request->phone;
            $Supplier->busniess_name = $request->busniess_name;
            $Supplier->busniess_type = $request->busniess_type;
            $Supplier->whatsUp = $request->whatsUp;
            $Supplier->place = $request->place;
            $Supplier->notes = $request->notes;
            $Supplier->user_id = $this->user_id;
            $Supplier->save();
        }
        catch(Exception $e){
            return $e->getMessage();
        }
        return redirect()->route('supplier.index')->with('success', 'تم إضافة مورد بنجاح');
    }

    public function edit($id){
        $supplier = Supplier::findOrFail($id);
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request){
        $request->validate([
            'name' => 'required'
        ],[
            'name.required' => 'يجب إدخال اسم المورد !'
        ]);
        try {
            $Supplier = Supplier::findOrFail($request->id);
            $Supplier->name = $request->name;
            $Supplier->phone = $request->phone;
            $Supplier->busniess_name = $request->busniess_name;
            $Supplier->busniess_type = $request->busniess_type;
            $Supplier->whatsUp = $request->whatsUp;
            $Supplier->place = $request->place;
            $Supplier->notes = $request->notes;
            $Supplier->save();

            // edit account name
            $Supplier->account()->update([
                'name' => 'حساب المورد: ' . $request->name,
            ]);
        }
        catch(Exception $e){
            return $e->getMessage();
        }
        return redirect()->route('supplier.index')->with('success', 'تم تعديل بيانات المورد بنجاح');
    }

    public function downloadTemplate(){
        return Excel::download(new SuppliersTemplateExport, 'نموذج_الموردين.xlsx');
    }

    public function importSuppliers(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls',
        ]);

        Excel::import(new SuppliersImport, $request->file('file'));

        return back()->with('success', 'تم استيراد الموردين بنجاح');
    }

    public function exportData(Request $request){
        $ids = json_decode($request->recardsIds[0]); 

        if (empty($ids)) {
            return redirect()->back()->with('error', 'لم يتم تحديد موردين');
        }

        return Excel::download(new SuppliersDataExport($ids),'بيانات الموردين.xlsx');
    }

    public function showAccount($id){
        $data['warehouse_list'] = Warehouse::all();
        $data['supplier'] = Supplier::findOrFail($id);
        $data['list_price'] = SupplierPriceMapping::query()
        ->join('stocks', function ($join) {
            $join->on('stocks.product_id', '=', 'supplier_price_mappings.product_id')
                ->on('stocks.category_id', '=', 'supplier_price_mappings.category_id');
        })
        ->where('supplier_price_mappings.supplier_id', $id)
        ->select(
            'supplier_price_mappings.*',
            'stocks.size as size'
        )
        ->latest('supplier_price_mappings.id')
        ->paginate(50);

        $data['payments'] = $data['supplier']->paymentTransactions()->orderBy('payment_date', 'desc')->paginate(100);
        $data['invoices_list'] = Supplier_invoice::where('supplier_id', $id)
        ->orderBy('invoice_date', 'desc')
        ->paginate(50);
        $data['invoices_list_la7amat'] = CustomerInvoices::where('category', 'la7amat')->where('supplier_id', $id)
        ->orderBy('date', 'desc')
        ->paginate(50);
        $data['invoices_list_toridate'] = CustomerInvoices::where('category', 'toridate')->where('supplier_id', $id)
        ->orderBy('date', 'desc')
        ->paginate(50);
        return view('suppliers.Account', $data);
    }

    public function searchPayement(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ]);

        $query = Supplier::findOrFail($request->supplier_id)
                    ->paymentTransactions();

        $query->whereBetween('payment_date', [
            $request->start_date,
            $request->end_date
        ]);

        $payments = $query->latest('payment_date')
                        ->paginate(50);

        return view('suppliers.payment.table', compact('payments'))->render();
    }

    public function profile($id){
        $data['supplier'] = Supplier::findOrFail($id);
        return view('suppliers.profile', $data);
    }

    public function exportAccount(Request $request)
    {
        // =========================
        // Validation
        // =========================
        $data = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
        ]);

        // =========================
        // Load Data
        // =========================
        $app = App::latest()->first();

        $supplier = Supplier::findOrFail($data['supplier_id']);

        // الفواتير
        $invoices = Supplier_invoice::
            where('supplier_id', $supplier->id)
            ->whereBetween('invoice_date', [$data['start_date'], $data['end_date']])
            ->orderBy('invoice_date')
            ->get();

        // المدفوعات
        $payments = $supplier->paymentTransactions()
            ->whereBetween('payment_date', [$data['start_date'], $data['end_date']])
            ->get();

        // =========================
        // Calculations
        // =========================

        // إجمالي الفواتير
        $totalInvoices = $invoices->sum('total_amount_invoice');

        // بدون الكاش
        $totalInvoicesWithoutCash = $invoices
            ->where('type', '!=', 'cash')
            ->sum('total_amount_invoice');

        // المدفوعات
        $totalPayments = $payments->sum('amount');

        // الرصيد النهائي
        $finalBalance = $supplier->balance;
        
        // رصيد الفترة
        $total_balance = $totalInvoicesWithoutCash - $totalInvoices;

        // =========================
        // Generate HTML
        // =========================
        $html = view('suppliers.show_account_pdf', [
            'app'            => $app,
            'supplier'       => $supplier,
            'invoices'       => $invoices,
            'payments'       => $payments,
            'first_inv_date' => $data['start_date'],
            'last_inv_date'  => $data['end_date'],

            // summary
            'total_invoices' => $totalInvoices,
            'total_payments' => $totalPayments,
            'total_balance'  => $total_balance,
            'final_balance'  => $finalBalance,
        ])->render();

        // =========================
        // Generate PDF
        // =========================
        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'default_font' => 'Arial',
        ]);

        $mpdf->WriteHTML($html);

        // =========================
        // Return Response
        // =========================
        return response($mpdf->Output('', 'S'), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="account.pdf"',
        ]);
    }

    public function delete(Request $request){
        $supplier = Supplier::findOrFail($request->supplier_id);
        if($supplier->invoices()->count() > 0 || $supplier->balance > 0 || $supplier->balance < 0){
            return back()->with('error', 'فشل الحذف لوجود رصيد لهذا العميل برجاء حذف الفواتير والدفعات الخاصة به وإعادة المحاولة مرة أخرى');
        }
        $supplier->delete();
        return back()->with('success', 'تم حذف المورد بنجاح');
    }

}
