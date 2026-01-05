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
        Schema::create('orders_items', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('order_id')->default(0)->index('order_id');
            $table->unsignedInteger('product_id')->default(0);
            $table->string('option_stock_combination', 32)->default('');
            $table->string('options', 4096)->default('');
            $table->string('name', 128)->default('');
            $table->string('sku', 32)->default('');
            $table->string('gtin', 32)->default('');
            $table->string('taric', 32)->default('');
            $table->float('quantity', 11, 4)->default(0);
            $table->float('price', 11, 4)->default(0);
            $table->float('tax', 11, 4)->default(0);
            $table->float('weight', 11, 4)->unsigned()->default(0);
            $table->string('weight_class', 2)->default('');
            $table->float('dim_x', 11, 4)->unsigned()->default(0);
            $table->float('dim_y', 11, 4)->unsigned()->default(0);
            $table->float('dim_z', 11, 4)->unsigned()->default(0);
            $table->string('dim_class', 2)->default('');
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
        Schema::dropIfExists('orders_items');
    }
};
