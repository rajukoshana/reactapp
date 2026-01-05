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
        Schema::create('manufacturers_info', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('manufacturer_id')->default(0)->index('manufacturer_id');
            $table->string('language_code', 2)->default('')->index('language_code');
            $table->string('short_description', 256)->default('');
            $table->text('description');
            $table->string('h1_title', 128)->default('');
            $table->string('head_title', 128)->default('');
            $table->string('meta_description', 512)->default('');
            $table->string('link', 256)->default('');

            $table->unique(['manufacturer_id', 'language_code'], 'brand_info');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('manufacturers_info');
    }
};
