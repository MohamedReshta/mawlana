<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shifts', function (Blueprint $table) {
            $table->decimal('opening_balance', 15, 2)->default(0)->after('closed_at');
            $table->decimal('total_returns', 15, 2)->default(0)->after('total_sales');
            $table->decimal('net_total', 15, 2)->default(0)->after('total_returns');
            $table->decimal('expected_cash', 15, 2)->nullable()->after('net_total');
            $table->decimal('actual_cash', 15, 2)->nullable()->after('expected_cash');
            $table->decimal('difference', 15, 2)->nullable()->after('actual_cash');
        });
    }

    public function down(): void
    {
        Schema::table('shifts', function (Blueprint $table) {
            $table->dropColumn([
                'opening_balance',
                'total_returns',
                'net_total',
                'expected_cash',
                'actual_cash',
                'difference'
            ]);
        });
    }
};
