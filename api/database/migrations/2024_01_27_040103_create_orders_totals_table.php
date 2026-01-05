<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders_totals', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('order_id')->default(0)->index('order_id');
            $table->string('module_id', 32)->default('');
            $table->string('title', 128)->default('');
            $table->float('value', 11, 4)->default(0);
            $table->float('tax', 11, 4)->default(0);
            $table->boolean('calculate')->unsigned()->default(false);
            $table->integer('priority')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders_totals');
    }
};
