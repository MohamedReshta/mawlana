<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('capital_evaluations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->decimal('initial_capital', 15, 2)->default(0);
            $table->decimal('inventory_value', 15, 2)->default(0);
            $table->decimal('cash', 15, 2)->default(0);
            $table->decimal('customer_credits', 15, 2)->default(0);
            $table->decimal('supplier_debts', 15, 2)->default(0);
            $table->decimal('expenses', 15, 2)->default(0);
            $table->decimal('net_capital', 15, 2)->default(0);
            $table->decimal('difference', 15, 2)->default(0);
            $table->timestamps();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('capital_evaluations');
    }
};
