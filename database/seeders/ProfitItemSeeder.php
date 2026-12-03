<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProfitItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('profit_items')->insert([
            ['name' => 'المكان'],
            ['name' => 'صاحب المكان'],
            ['name' => 'المكن'],
            ['name' => 'الشركاء'],
            ['name' => 'رأس المال'],
        ]);
    }
}
