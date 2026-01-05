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
        Schema::create('order_statuses', function (Blueprint $table) {
            $table->increments('id');
            $table->enum('state', ['', 'created', 'on_hold', 'ready', 'delayed', 'processing', 'completed', 'dispatched', 'in_transit', 'delivered', 'returning', 'returned', 'cancelled', 'fraud', 'other'])->default('');
            $table->string('icon', 24)->default('');
            $table->string('color', 7)->default('');
            $table->boolean('is_sale')->unsigned()->default(false)->index('is_sale');
            $table->boolean('is_archived')->unsigned()->default(false)->index('is_archived');
            $table->boolean('is_trackable')->unsigned()->default(false);
            $table->enum('stock_action', ['none', 'reserve', 'commit'])->default('none');
            $table->boolean('notify')->unsigned()->default(false);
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
        Schema::dropIfExists('order_statuses');
    }
};
