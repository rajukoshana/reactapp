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
        Schema::create('products_attributes', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('product_id')->default(0)->index('product_id');
            $table->unsignedInteger('group_id')->default(0)->index('group_id');
            $table->unsignedInteger('value_id')->default(0)->index('value_id');
            $table->string('custom_value', 256)->default('');

            $table->unique(['id', 'product_id', 'group_id', 'value_id'], 'id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products_attributes');
    }
};
