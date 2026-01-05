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
        Schema::create('quantity_units_info', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('quantity_unit_id')->default(0)->index('quantity_unit_id');
            $table->string('language_code', 2)->default('')->index('language_code');
            $table->string('name', 32)->default('');
            $table->string('description', 512)->nullable();

            $table->unique(['quantity_unit_id', 'language_code'], 'quantity_unit_info');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('quantity_units_info');
    }
};
