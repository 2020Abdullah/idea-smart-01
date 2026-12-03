<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pages = Page::all();

        foreach ($pages as $page) {
            Permission::firstOrCreate(
                ['name' => $page->route_name, 'guard_name' => 'web']
            );
        }
    }
}
