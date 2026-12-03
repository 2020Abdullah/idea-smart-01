<?php

namespace App\Http\Controllers;

use App\Models\App;
use App\Models\Customer;
use App\Models\CustomerInvoices;
use App\Models\Goods_receipts;
use App\Models\Goods_receipts_items;
use App\Models\Supplier;
use App\Models\Supplier_invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GoodsReceiptsController extends Controller
{
    public function index(){
        $goods = Goods_receipts::all();
        return view('goods.index', compact('goods'));
    }

    public function add(){
        $invoice_list = Supplier_invoice::where('invoice_type', '!=', 'opening_balance')->whereNull('deleted_at')->get();
        return view('goods.add', compact('invoice_list'));
    }

    public function store(Request $request)
    {
        if($request->related_type === 'customer'){
            $invoice = CustomerInvoices::where('code', $request->invoice_code)->firstOrFail();
            $data = [
                'code' => 'GR-' . time(),
                'related_type' => Customer::class,
                'related_id' => $request->related_id,
                'invoiceable_id' => $invoice->id,
                'invoiceable_type' => CustomerInvoices::class,
                'date' => $request->date,
                'status' => 'draft'
            ];
        }
        else {
            $invoice = Supplier_invoice::where('invoice_code', $request->invoice_code)->firstOrFail();
            $data = [
                'code' => 'GR-' . time(),
                'related_type' => Supplier::class,
                'related_id' => $request->related_id,
                'invoiceable_id' => $invoice->id,
                'invoiceable_type' => Supplier_invoice::class,
                'date' => $request->date,
                'status' => 'draft'
            ];
        }

        DB::beginTransaction();

        try {

            $good = Goods_receipts::create($data);

            $hasDifference = false;

            foreach ($request->items as $item) {

                // تسجيل أصناف إذن الاستلام
                Goods_receipts_items::create([
                    'goods_receipt_id' => $good->id,
                    'product_id' => $item['product_id'],
                    'size' => $item['size'] ?? 0,
                    'invoice_qty' => $item['invoice_qty'],
                    'received_qty' => $item['received_qty'],
                    'notes' => $item['notes'],
                ]);

                // فحص الفرق
                if ((float)$item['received_qty'] < (float)$item['invoice_qty']) {
                    $hasDifference = true;
                }
            }

            // تحديد الحالة
            if ($hasDifference) {
                $good->status = 'received_partial';
            } else {
                $good->status = 'received_full';
            }

            $good->save();

            DB::commit();

            return redirect()->route('goods.view')->with('success', 'تم تسجيل إذن الاستلام بنجاح');

        } catch (\Exception $e) {
            DB::rollBack();
            return $e->getMessage();
        }
    }

    // public function edit(){
    //     $good_id = request('id');
    //     $supplier_list = Supplier::all();
    //     $good = Goods_receipts::findOrFail($good_id);
    //     if()
    //     $invoice_list = Supplier_invoice::where('invoice_type', '!=', 'opening_balance')->whereNull('deleted_at')->get();
    //     return view('goods.edit', compact('supplier_list', 'invoice_list', 'good'));
    // }

    public function update(Request $request)
    {
        $invoice = Supplier_invoice::where('invoice_code', $request->invoice_code)->first();

        DB::beginTransaction();

        try {
            $good = Goods_receipts::findOrFail($request->id);
            $good->invoice_id = $invoice->id;
            $good->date = $request->date;
            $good->supplier_id = $request->supplier_id;
            $good->status = 'draft';
            $good->save();

            $hasDifference = false;

            $good->items()->delete();

            foreach ($request->items as $item) {

                // تسجيل أصناف إذن الاستلام
                Goods_receipts_items::create([
                    'goods_receipt_id' => $good->id,
                    'product_id' => $item['product_id'],
                    'size' => $item['size'],
                    'invoice_qty' => $item['invoice_qty'],
                    'received_qty' => $item['received_qty'],
                    'notes' => $item['notes'],
                ]);

                // فحص الفرق
                if ((float)$item['received_qty'] < (float)$item['invoice_qty']) {
                    $hasDifference = true;
                }
            }

            // تحديد الحالة
            if ($hasDifference) {
                $good->status = 'received_partial';
            } else {
                $good->status = 'received_full';
            }

            $good->save();

            DB::commit();

            return redirect()->route('goods.view')->with('success', 'تم تعديل إذن الاستلام بنجاح');

        } catch (\Exception $e) {
            DB::rollBack();
            return $e->getMessage();
        }
    }

    public function delete(Request $request)
    {
        DB::beginTransaction();

        try {
            $good = Goods_receipts::findOrFail($request->id);

            $good->delete();

            DB::commit();

            return back()->with('success', 'تم حذف إذن الاستلام بنجاح');

        } catch (\Exception $e) {
            DB::rollBack();
            return $e->getMessage();
        }
    }

    public function getRelatedList(Request $request)
    {
        if($request->type == 'supplier'){
            $data = Supplier::select('id','name')->get();
        }else{
            $data = Customer::select('id','name')->get();
        }

        return response()->json([
            'data' => $data
        ]);
    }

    public function getInvList(Request $request)
    {
        if($request->related_type == 'supplier'){
            $data = Supplier::where('id', $request->related_id)
                ->with(['invoices' => function ($q) {
                    $q->where('invoice_type', '!=', 'opening_balance');
                }])
                ->select('id','name')
                ->get();
        }else{
            $data = Customer::where('id', $request->related_id)->with(['invoices' => function ($q) {
                    $q->where('type', '!=', 'opening_balance');
                }])->select('id','name')->get();
        }

        return response()->json([
            'data' => $data
        ]);
    }


    public function getItemByInvCode(Request $request)
    {
        $request->validate([
            'code' => 'required',
            'type' => 'required',
        ]);

        if($request->type == 'supplier'){    
            $invoice = Supplier_invoice::with([
                'supplier',
                'items.product.category',
                'items'
            ])
            ->where('invoice_code', $request->code)
            ->first();
        }else{            
            $invoice = CustomerInvoices::with([
                'customer',
                'items.product.category',
                'items'
            ])
            ->where('code', $request->code)
            ->first();
        }

        if (!$invoice) {
            return response()->json([
                'status' => false,
                'message' => 'لا توجد فاتورة بهذا الكود'
            ]);
        }

        return response()->json([
            'status' => true,
            'data' => [
                'items' => $invoice->items->map(function ($item) {
                        $categoryName = $item->product->category->full_path ?? '';
                        // تحديد الكمية حسب نوع التصنيف
                        if (str_contains($categoryName, 'سيور')) {
                            $qty = $item->length ?? 0;
                        } else {
                            $qty = $item->quantity ?? 0;
                        }

                        return [
                            'product_id'   => $item->product_id,
                            'product_name' => $item->product->name ?? '',
                            'category_id'  => $item->product->category->id ?? '',
                            'category'     => $categoryName,
                            'size'         => $item->size ?? '',
                            'quantity'     => $qty,
                        ];
                })
            ]
        ]);
    }

    public function exportPDF(){
        $good_id = request('id');
        $app = App::latest()->first();
        $good_target = Goods_receipts::with('items.product.category')
                    ->where('id', $good_id)
                    ->firstOrFail(); 

        $html = view('goods.report_pdf', compact('good_target', 'app'))->render();

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'default_font' => 'Arial'
        ]);

        $mpdf->WriteHTML($html);

        return $mpdf->Output($good_target->code.'.pdf', 'I');
    }

}
