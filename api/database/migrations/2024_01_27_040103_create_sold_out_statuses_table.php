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
        Schema::create('sold_out_statuses', function (Blueprint $table) {
            $table->increments('id');
            $table->boolean('hidden')->unsigned()->default(false)->index('hidden');
            $table->boolean('orderable')->unsigned()->default(false)->index('orderable');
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
        Schema::dropIfExists('sold_out_statuses');
    }
};
