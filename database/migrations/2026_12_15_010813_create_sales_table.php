<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('sales')) {
            Schema::create('sales', function (Blueprint $table) {
                $table->id();
                $table->string('invoice_number', 50)->unique();

                $table->foreignId('user_id')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();

                $table->string('customer_name')->nullable();
                $table->decimal('total_amount', 10, 2)->default(0);
                $table->string('payment_method', 50)->nullable();
                $table->decimal('amount_received', 10, 2)->default(0);
                $table->decimal('change_amount', 10, 2)->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Preserve existing data.
    }
};