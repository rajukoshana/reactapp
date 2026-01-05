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
        Schema::create('products_info', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('product_id')->default(0)->index('product_id');
            $table->string('language_code', 2)->default('')->index('language_code');
            $table->string('name', 128)->default('')->fulltext('name');
            $table->string('short_description', 256)->default('')->fulltext('short_description');
            $table->text('description')->fulltext('description');
            $table->text('technical_data');
            $table->string('head_title', 128)->default('');
            $table->string('meta_description', 512)->default('');

            $table->unique(['product_id', 'language_code'], 'product_info');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products_info');
    }
};
