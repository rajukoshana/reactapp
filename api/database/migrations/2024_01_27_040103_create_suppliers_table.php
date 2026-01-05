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
        Schema::create('suppliers', function (Blueprint $table) {
            $table->increments('id');
            $table->string('code', 64)->default('')->index('code');
            $table->string('name', 64)->default('');
            $table->text('description');
            $table->string('email', 128)->default('');
            $table->string('phone', 24)->default('');
            $table->string('link', 256)->default('');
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
        Schema::dropIfExists('suppliers');
    }
};
