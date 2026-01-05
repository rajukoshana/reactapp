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
        Schema::create('attribute_values_info', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('value_id')->default(0)->index('value_id');
            $table->string('language_code', 2)->default('')->index('language_code');
            $table->string('name', 128)->default('');

            $table->unique(['value_id', 'language_code'], 'attribute_value');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('attribute_values_info');
    }
};
