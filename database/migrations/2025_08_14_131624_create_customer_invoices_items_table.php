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
        Schema::create('customer_invoices_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_invoice_id')->constrained('customer_invoices')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete()->cascadeOnUpdate();          
            $table->foreignId('stock_id')->constrained('stocks')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('unit_id')->nullable()->constrained('units')->nullOnDelete();
            $table->string('type')->nullable()->comment('نوع اللحام');
            $table->integer('size')->nullable()->default(0)->comment('مقاس اللحام');
            $table->integer('quantity')->comment('الكمية حسب الوحدة');
            $table->integer('length')->default(0)->comment('الطول / القطر ');
            $table->decimal('cost_stock', 15, 2)->default(0)->comment('سعر التكلفة');
            $table->decimal('sale_price', 15, 2)->default(0)->comment('سعر بيع الوحدة');
            $table->decimal('total_price_before_tax', 15, 2)->default(0)->comment('الإجمالي قبل الضريبة');
            $table->decimal('tax_rate')->nullable()->comment('الضريبة');
            $table->decimal('total_price_after_tax', 15, 2)->default(0)->comment('الإجمالي بعد الضريبة');
            $table->decimal('total_profit', 15, 2)->default(0)->comment('إجمالي هامش الربح');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_invoices_items');
    }
};
