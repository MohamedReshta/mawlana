<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add packaging fields to products table.
     * These fields are optional for backward compatibility.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('has_package')->default(false)->after('expiry_date');
            $table->string('package_name')->nullable()->after('has_package');
            $table->integer('units_per_package')->nullable()->after('package_name');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['has_package', 'package_name', 'units_per_package']);
        });
    }
};
