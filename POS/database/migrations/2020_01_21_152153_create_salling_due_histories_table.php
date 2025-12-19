<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSallingDueHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('salling_due_histories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('user_id');
            $table->string('total')->nullable();
            $table->string('payment_type')->nullable();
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
        Schema::dropIfExists('salling_due_histories');
    }
}
