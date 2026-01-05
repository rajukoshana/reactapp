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
        Schema::create('countries', function (Blueprint $table) {
            $table->increments('id');
            $table->boolean('status')->default(false)->index('status');
            $table->string('name', 64)->default('');
            $table->string('domestic_name', 64)->default('');
            $table->string('iso_code_1', 3)->default('')->unique('iso_code_1');
            $table->string('iso_code_2', 2)->default('')->unique('iso_code_2');
            $table->string('iso_code_3', 3)->default('')->unique('iso_code_3');
            $table->string('tax_id_format', 64)->default('');
            $table->string('address_format', 128)->default('');
            $table->string('postcode_format', 512)->default('');
            $table->boolean('postcode_required')->unsigned()->default(false);
            $table->string('language_code', 2)->default('');
            $table->string('currency_code', 3)->default('');
            $table->string('phone_code', 3)->default('');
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
        Schema::dropIfExists('countries');
    }
};
