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
        Schema::create('categories_info', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('category_id')->default(0)->index('category_id');
            $table->string('language_code', 2)->default('')->index('language_code');
            $table->string('name', 128)->default('');
            $table->string('short_description', 256)->default('');
            $table->text('description');
            $table->string('head_title', 128)->default('');
            $table->string('h1_title', 128)->default('');
            $table->string('meta_description', 512)->default('');

            $table->unique(['category_id', 'language_code'], 'category');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('categories_info');
    }
};
