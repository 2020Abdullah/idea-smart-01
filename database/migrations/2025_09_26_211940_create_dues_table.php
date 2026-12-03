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
        Schema::create('dues', function (Blueprint $table) {
            $table->id();
            $table->morphs('debtable');
            $table->string('description')->nullable(); 
            $table->decimal('amount', 15, 2); // إجمالي الدين
            $table->decimal('paid_amount', 15, 2)->default(0); // ما تم دفعه
            $table->decimal('remaining', 15, 2)->default(0); // ما تم دفعه
            $table->date('due_date')->nullable(); // تاريخ الاستحقاق
            $table->tinyInteger('status')->default(0);
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dues');
    }
};
