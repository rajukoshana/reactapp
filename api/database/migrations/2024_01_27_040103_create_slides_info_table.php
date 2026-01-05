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
        Schema::create('slides_info', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('slide_id')->default(0)->index('slide_id');
            $table->string('language_code', 2)->default('')->index('language_code');
            $table->text('caption');
            $table->string('link', 256)->default('');

            $table->unique(['slide_id', 'language_code'], 'slide_info');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('slides_info');
    }
};
