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
        Schema::create('products_options_values', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('product_id')->default(0)->index('product_id');
            $table->unsignedInteger('group_id')->default(0);
            $table->unsignedInteger('value_id')->default(0);
            $table->string('custom_value', 64)->default('');
            $table->string('price_operator', 1)->default('');
            $table->float('USD', 11, 4)->default(0);
            $table->float('EUR', 11, 4)->default(0);
            $table->integer('priority')->default(0)->index('priority');

            $table->unique(['product_id', 'group_id', 'value_id', 'custom_value'], 'product_option_value');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products_options_values');
    }
};
