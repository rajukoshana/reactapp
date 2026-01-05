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
        Schema::create('products_options', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('product_id')->default(0)->index('product_id');
            $table->unsignedInteger('group_id')->default(0);
            $table->string('function', 32)->default('');
            $table->boolean('required')->unsigned()->default(false);
            $table->string('sort', 16)->default('');
            $table->integer('priority')->default(0)->index('priority');

            $table->unique(['product_id', 'group_id'], 'product_option');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products_options');
    }
};
