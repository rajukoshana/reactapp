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
        Schema::create('categories_filters', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('category_id')->default(0)->index('category_id');
            $table->unsignedInteger('attribute_group_id')->default(0);
            $table->boolean('select_multiple')->unsigned()->default(false);
            $table->integer('priority')->default(0);

            $table->unique(['category_id', 'attribute_group_id'], 'attribute_filter');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('categories_filters');
    }
};
