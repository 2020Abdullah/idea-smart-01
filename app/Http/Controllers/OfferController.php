<?php

namespace App\Http\Controllers;

use App\Http\Middleware\RedirectActive;
use App\Models\App;
use App\Models\Customer;
use App\Models\Offer;
use Illuminate\Http\Request;

class OfferController extends Controller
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

    private function generateOfferNumber()
    {
        $last = Offer::max('code'); // آخر رقم مستخدم
        return $last ? $last + 1 : 1001; // يبدأ من 1001
    }

    public function add()
    {
        $customer_id = request('customer_id');
        if(isset($customer_id)){
            $customer = Customer::findOrFail($customer_id);
        }
        return view('offer.add', compact('customer'));
    }

    public function edit()
    {
        $customer_id = request('customer_id');
        $offer_id = request('offer_id');
        if(isset($customer_id)){
            $customer = Customer::findOrFail($customer_id);
        }
        $offer = Offer::with('items.product.category')->find($offer_id);

        $items = $offer->items->map(function($item){
            return [
                'product_id' => $item->product_id,
                'product_name' => $item->product->name,
                'category_id' => $item->product ? $item->product->category->id : null,
                'category_name' => $item->product->category->full_path,
                'item_length' => $item->item_length,
                'item_width' => $item->item_width,
                'item_num' => $item->item_num,
                'item_price_unit' => $item->item_price_unit,
                'total_item_price' => $item->total_item_price,
            ];
        });
        return view('offer.edit', compact('customer', 'offer', 'items'));
    }

    public function store(Request $request)
    {
        $final_total = $this->normalizeNumber($request->final_total);
        // add offer
        $offer = new Offer();
        $offer->code = $this->generateOfferNumber();
        $offer->customer_id = $request->customer_id;
        $offer->date = $request->date;
        $offer->com_name = $request->com_name;
        $offer->payment_method = $request->payment_method;
        $offer->work_type = $request->work_type;
        $offer->tex_rate = $request->tex_rate;
        $offer->final_total = $final_total;
        $offer->user_id = auth()->user()->id;
        $offer->save();

        // add items offer
        foreach($request->items as $index => $item){
            $item_price_unit  = $this->normalizeNumber($item['item_price_unit']);
            $total_item_price = $this->normalizeNumber($item['total_item_price']);

            $offer->items()->create([
                'product_id'       => $item['product_id'],
                'item_width'       => $item['item_width'],
                'item_length'      => $item['item_length'],
                'item_num'         => $item['item_num'],
                'item_price_unit'  => $item_price_unit,
                'total_item_price' => $total_item_price,
            ]);
        }
        return redirect()->route('customer.account.show', ['tab' => 'offers' , 'id' => $offer->customer_id])->with('success', 'تم إضافة عرض السعر بنجاح'); 
    }

    public function update(Request $request)
    {
        $final_total = $this->normalizeNumber($request->final_total);
        // update offer
        $offer = Offer::findOrFail($request->offer_id);
        $offer->customer_id = $request->customer_id;
        $offer->date = $request->date;
        $offer->com_name = $request->com_name;
        $offer->payment_method = $request->payment_method;
        $offer->work_type = $request->work_type;
        $offer->tex_rate = $request->tex_rate;
        $offer->final_total = $final_total;
        $offer->update_by = auth()->user()->id;
        $offer->save();

        // delete items old 
        $offer->items()->delete();

        // add new items offer
        foreach($request->items as $index => $item){
            $item_price_unit  = $this->normalizeNumber($item['item_price_unit']);
            $total_item_price = $this->normalizeNumber($item['total_item_price']);

            $offer->items()->create([
                'product_id'       => $item['product_id'],
                'item_width'       => $item['item_width'],
                'item_length'      => $item['item_length'],
                'item_num'         => $item['item_num'],
                'item_price_unit'  => $item_price_unit,
                'total_item_price' => $total_item_price,
            ]);
        }
        return redirect()->route('customer.account.show', ['tab' => 'offers' , 'id' => $offer->customer_id])->with('success', 'تم تعديل عرض السعر بنجاح'); 
    }

    public function show(){
        $app = App::latest()->first();
        $offer = Offer::with('items.product.category')
                    ->where('code', request('code'))
                    ->firstOrFail(); // يحمي من الخطأ

        $html = view('offer.report_pdf', compact('offer', 'app'))->render();

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'default_font' => 'Arial'
        ]);

        $mpdf->WriteHTML($html);

        return $mpdf->Output('offer-'.$offer->code.'.pdf', 'I');
    }

    public function updatestatue(Request $request){
        $offer = Offer::findOrFail($request->offer_id);
        $offer->statue = $request->statue;
        $offer->update_by = auth()->user()->id;
        $offer->save();
        return back()->with('success', 'تم تحديث حالة عرض السعر بنجاح');
    }
    public function delete(Request $request){
        $offer = Offer::findOrFail($request->offer_id);
        $offer->delete();
        return back()->with('success', 'تم حذف عرض السعر بنجاح'); 
    }
}
