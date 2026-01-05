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
        Schema::create('sold_out_statuses_info', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('sold_out_status_id')->default(0)->index('sold_out_status_id');
            $table->string('language_code', 2)->default('')->index('language_code');
            $table->string('name', 64)->default('');
            $table->string('description', 256)->default('');

            $table->unique(['sold_out_status_id', 'language_code'], 'sold_out_status_info');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sold_out_statuses_info');
    }
};
