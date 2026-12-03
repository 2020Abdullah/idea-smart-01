<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('profits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_invoice_id')->constrained('customer_invoices')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('profit_item_id')->constrained('profit_items')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('account_id')->nullable()->constrained('accounts')->onDelete('SET NULL')->cascadeOnUpdate();
            $table->decimal('amount', 15, 2);
            $table->text('note')->nullable();
            $table->date('date')->nullable()->comment('تاريخ الإضافة');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profits');
    }
};
