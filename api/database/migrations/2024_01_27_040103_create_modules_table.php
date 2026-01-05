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
        Schema::create('modules', function (Blueprint $table) {
            $table->increments('id');
            $table->string('module_id', 64)->default('')->unique('module_id');
            $table->string('type', 16)->default('')->index('type');
            $table->boolean('status')->default(false)->index('status');
            $table->integer('priority')->default(0);
            $table->text('settings');
            $table->text('last_log');
            $table->timestamp('date_pushed')->nullable();
            $table->timestamp('date_processed')->nullable();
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
        Schema::dropIfExists('modules');
    }
};
