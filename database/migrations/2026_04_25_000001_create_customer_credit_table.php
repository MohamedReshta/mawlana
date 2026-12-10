<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomerCreditTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
       Schema::create('customer_credits', function (Blueprint $table) {
    $table->id();
    $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
    $table->decimal('total_amount', 10, 2);
    $table->decimal('paid_amount', 10, 2)->default(0);
    $table->decimal('remaining_amount', 10, 2);
    $table->enum('status', ['unpaid', 'paid'])->default('unpaid');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     *
     * @return void 
     */
   public function down()
{
    Schema::dropIfExists('customer_credits');
}   
}