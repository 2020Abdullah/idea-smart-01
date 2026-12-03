<?php

namespace Database\Seeders;

use App\Models\paymentTransaction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PaymentCodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $payments = paymentTransaction::whereNull('code')->orWhere('code', '')->get();
        $count = 0;

        foreach ($payments as $pay) {
            do {
                // توليد كود فريد مثل PAY-20251015-X8HF2
                $code = 'PAY-' . date('Ymd') . '-' . strtoupper(Str::random(5));
            } while (paymentTransaction::where('code', $code)->exists());

            $pay->update(['code' => $code]);
            $count++;
        }

        $this->command->info("✅ تم تحديث {$count} دفعة بنجاح بإضافة أكواد فريدة.");
    }
}
