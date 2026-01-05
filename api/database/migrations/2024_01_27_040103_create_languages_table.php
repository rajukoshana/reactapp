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
        Schema::create('languages', function (Blueprint $table) {
            $table->increments('id');
            $table->boolean('status')->default(false)->index('status');
            $table->string('code', 2)->default('');
            $table->string('code2', 3)->default('');
            $table->string('name', 32)->default('');
            $table->enum('direction', ['ltr', 'rtl'])->default('ltr');
            $table->string('locale', 64)->default('');
            $table->string('charset', 16)->default('');
            $table->string('url_type', 16)->default('');
            $table->string('domain_name', 64)->default('');
            $table->string('raw_date', 32)->default('');
            $table->string('raw_time', 32)->default('');
            $table->string('raw_datetime', 32)->default('');
            $table->string('format_date', 32)->default('');
            $table->string('format_time', 32)->default('');
            $table->string('format_datetime', 32)->default('');
            $table->string('decimal_point', 1)->default('');
            $table->string('thousands_sep', 1)->default('');
            $table->string('currency_code', 3)->default('');
            $table->integer('priority')->default(0);
            $table->timestamp('date_updated')->useCurrent();
            $table->timestamp('date_created')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('languages');
    }
};
