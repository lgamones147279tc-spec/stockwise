<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->string('product_code')->unique();
                $table->string('product_name');
                $table->foreignId('category_id')->constrained('categories');
                $table->foreignId('supplier_id')->constrained('suppliers');
                $table->text('description')->nullable();
                $table->decimal('purchase_price', 10, 2)->default(0);
                $table->decimal('selling_price', 10, 2)->default(0);
                $table->unsignedInteger('stock_quantity')->default(0);
                $table->unsignedInteger('minimum_stock')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};