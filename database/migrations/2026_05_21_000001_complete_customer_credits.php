<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customer_credits', function (Blueprint $table) {
            if (! Schema::hasColumn('customer_credits', 'sale_id')) {
                $table->foreignId('sale_id')->nullable()->after('customer_id')->constrained()->nullOnDelete();
            }
            if (! Schema::hasColumn('customer_credits', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('sale_id')->constrained()->nullOnDelete();
            }
            if (! Schema::hasColumn('customer_credits', 'notes')) {
                $table->string('notes', 500)->nullable()->after('status');
            }
        });

        $driver = Schema::getConnection()->getDriverName();
        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE sales MODIFY payment_method ENUM('cash', 'card', 'credit') NOT NULL DEFAULT 'cash'");
        }
    }

    public function down(): void
    {
        Schema::table('customer_credits', function (Blueprint $table) {
            if (Schema::hasColumn('customer_credits', 'notes')) {
                $table->dropColumn('notes');
            }
            if (Schema::hasColumn('customer_credits', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
            if (Schema::hasColumn('customer_credits', 'sale_id')) {
                $table->dropConstrainedForeignId('sale_id');
            }
        });

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE sales MODIFY payment_method ENUM('cash', 'card') NOT NULL DEFAULT 'cash'");
        }
    }
};
