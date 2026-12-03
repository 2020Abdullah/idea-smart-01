<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Page;

class PagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pages')->insert([
            ['name' => 'المستخدمين', 'route_name' => 'users.index'],
            ['name' => 'الموردين', 'route_name' => 'supplier.index'],
            ['name' => 'فواتير الموردين',   'route_name' => 'supplier.invoices.index'],
            ['name' => 'العملاء', 'route_name' => 'customer.index'],
            ['name' => 'فواتير العملاء', 'route_name' => 'customer.invoices.index'],
            ['name' => 'قائمة الموردين', 'route_name' => 'supplier.price.map'],
            ['name' => 'قائمة العملاء', 'route_name' => 'customer.price.map'],
            ['name' => 'الديون الخارجية', 'route_name' => 'debts.index'],
            ['name' => 'المستحقات', 'route_name' => 'dues.index'],
            ['name' => 'الخزن', 'route_name' => 'warehouse.index'],
            ['name' => 'الحسابات البنكية', 'route_name' => 'wallets.index'],
            ['name' => 'ربط الخزن بالحسابات', 'route_name' => 'wallets.sync'],
            ['name' => 'التصنيفات', 'route_name' => 'category.index'],
            ['name' => 'المنتجات', 'route_name' => 'products.index'],
            ['name' => 'المخزون', 'route_name' => 'stocks.index'],
            ['name' => 'إضافة مخزن', 'route_name' => 'storeHouse.add'],
            ['name' => 'مرتجعات الموردين', 'route_name' => 'supplier.return.index'],
            ['name' => 'مرتجعات العملاء', 'route_name' => 'customer.return.index'],
            ['name' => 'المصروفات', 'route_name' => 'Expenses.items'],
            ['name' => 'إعدادات الشركة', 'route_name' => 'setting.index'],
            ['name' => 'إدراة المستخدمين', 'route_name' => 'users.roles'],
            ['name' => 'الرسم البياني', 'route_name' => 'charts.view'],
            ['name' => 'أصول الربحية', 'route_name' => 'profit.item.view'],
            ['name' => 'التقارير', 'route_name' => 'reports.index']
        ]);
    }
}
