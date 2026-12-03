<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Support\Facades\DB;
use App\Models\Page;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // مسح الكاش الخاص بالصلاحيات
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        /*
        |--------------------------------------------------------------------------
        | 1) إنشاء الصفحات
        |--------------------------------------------------------------------------
        */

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

        /*
        |--------------------------------------------------------------------------
        | 2) إنشاء الصلاحيات
        |--------------------------------------------------------------------------
        */

        $pages = Page::all();

        foreach ($pages as $page) {
            Permission::firstOrCreate(
                ['name' => $page->route_name, 'guard_name' => 'web']
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 3) إنشاء دور الأدمن
        |--------------------------------------------------------------------------
        */

        $user = User::where('type', 1)->first();

        Role::firstOrCreate(['name' => 'normal']);

        $adminRole = Role::firstOrCreate(['name' => 'admin']);

        $user->assignRole($adminRole);

        /*
        |--------------------------------------------------------------------------
        | 4) إعطاء الأدمن كل الصلاحيات
        |--------------------------------------------------------------------------
        */

        $adminRole->syncPermissions(Permission::all());
    }
}
