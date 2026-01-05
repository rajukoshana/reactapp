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
        Schema::create('pages_info', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('page_id')->default(0)->index('page_id');
            $table->string('language_code', 2)->default('')->index('language_code');
            $table->string('title', 256)->default('');
            $table->mediumText('content');
            $table->string('head_title', 128)->default('');
            $table->string('meta_description', 512)->default('');

            $table->unique(['page_id', 'language_code'], 'page_info');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pages_info');
    }
};
