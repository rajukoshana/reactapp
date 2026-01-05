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
        Schema::create('settings', function (Blueprint $table) {
            $table->increments('id');
            $table->string('setting_group_key', 64)->default('')->index('setting_group_key');
            $table->enum('type', ['global', 'local'])->default('local');
            $table->string('key', 64)->default('')->unique('key');
            $table->string('value', 8192)->default('');
            $table->string('title', 128)->default('');
            $table->string('description', 512)->default('');
            $table->string('function', 128)->default('');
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
        Schema::dropIfExists('settings');
    }
};
