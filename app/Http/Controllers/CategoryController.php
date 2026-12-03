<?php

namespace App\Http\Controllers;

use App\Http\Requests\Category\CategoryRequest;
use App\Models\Category;
use App\Models\CustomerInvoices;
use App\Models\CustomerInvoicesItem;
use App\Models\Stock;
use App\Models\Supplier_invoice;
use App\Models\Supplier_invoice_item;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(){
        $category_list = Category::withCount('children')->get();
        return view('category.index', compact('category_list'));
    }

    public function store(CategoryRequest $request){
        $category = new Category();
        $category->name = $request->name;
        $category->parent_id = $request->parent_id;
        $category->save();
        return back()->with('success', 'تم إضافة البيانات بنجاح');
    }

    public function update(CategoryRequest $request){
        $category = Category::findOrFail($request->id);
        $category->name = $request->name;
        $category->parent_id = $request->parent_id;
        $category->save();
        return back()->with('success', 'تم تحديث البيانات بنجاح');
    }

    public function delete(Request $request)
    {
        $category = Category::findOrFail($request->id);

        // هات كل IDs الخاصة بالتصنيف + التفرعات
        $categoryIds = array_merge([$category->id], $category->allChildrenIds());

        // تحقق من الفواتير المرتبطة
        $hasTransactions = Stock::whereIn('category_id', $categoryIds)->exists();
        $hasPurchases = Supplier_invoice_item::whereIn('category_id', $categoryIds)->exists();

        if ($hasTransactions || $hasPurchases) {
            return back()->with('error', 'غير مسموح بحذف هذا التصنيف أو أحد تصنيفاته الفرعية لأنه مرتبط بحركات بيع/توريد.');
        }

        // // تحقق من وجود أبناء بدون معاملات (منع الحذف لو لسه عنده أبناء حتى لو مش مستخدمين)
        // if ($category->children()->exists()) {
        //     return back()->with('error', 'غير مسموح بحذف هذا التصنيف لأنه يحتوي على تصنيفات فرعية.');
        // }

        // لو عدى كل الشروط → احذف
        $category->delete();

        return back()->with('success', 'تم حذف التصنيف بنجاح');
    }


    public function getSubcategories(Request $request)
    {
        $category_id = $request->category_id;
    
        $subcategories = Category::where('parent_id', $category_id)->get();
    
        return response()->json([
            'status' => true,
            'data' => $subcategories
        ]);
    }    

    public function getAllHierarchicalCategories()
    {
        $allCategories = Category::all();
        $final = [];
    
        // احصل على كل الـ parent_ids الموجودة (أي أن لديهم أبناء)
        $parentIds = $allCategories->pluck('parent_id')->filter()->unique();
    
        foreach ($allCategories as $cat) {
            // تجاهل أي تصنيف هو أب (له أبناء)
            if ($parentIds->contains($cat->id)) {
                continue;
            }
    
            // بناء المسار الهرمي للتصنيف النهائي
            $names = [];
            $current = $cat;
            while ($current) {
                $names[] = $current->name;
                $current = $allCategories->firstWhere('id', $current->parent_id);
            }
            $names = array_reverse($names);
    
            $final[] = [
                'id' => $cat->id,
                'full_path' => implode(' / ', $names),
            ];
        }
    
        return response()->json([
            'status' => true,
            'data' => $final
        ]);
    }

}
