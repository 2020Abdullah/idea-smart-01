<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('type', 1)->first();

        // تأكد إن فيه Role اسمه admin
        $role = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);

        // أربط الأدمن بدور admin
        $admin->assignRole($role);

        // امنحه كل الصلاحيات
        $role->syncPermissions(Permission::all());
    }
}
