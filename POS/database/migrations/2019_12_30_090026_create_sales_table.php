<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('supplier_id')->nullable();
            $table->string('user_id')->nullable();
            $table->string('payment_type')->nullable();
            $table->string('delivery_type')->nullable();
            $table->string('subtotal')->nullable();
            $table->string('vat')->nullable();
            $table->string('grand_total')->nullable();
            $table->string('discount')->nullable();
            $table->string('net_payable')->nullable();
            $table->string('previous_due')->nullable();
            $table->string('total')->nullable();
            $table->string('paid')->nullable();
            $table->string('due')->nullable();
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
        Schema::dropIfExists('sales');
    }
}
