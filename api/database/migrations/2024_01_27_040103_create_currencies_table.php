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
        Schema::create('currencies', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->boolean('status')->default(false)->index('status');
            $table->string('code', 3)->default('');
            $table->string('number', 3)->default('');
            $table->string('name', 32)->default('');
            $table->float('value', 11, 6)->unsigned()->default(0);
            $table->boolean('decimals')->unsigned()->default(false);
            $table->string('prefix', 8)->default('');
            $table->string('suffix', 8)->default('');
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
        Schema::dropIfExists('currencies');
    }
};
