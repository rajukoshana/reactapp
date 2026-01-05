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
        Schema::create('products_options_stock', function (Blueprint $table) {
            $table->integer('id', true);
            $table->unsignedInteger('product_id')->default(0)->index('product_id');
            $table->string('combination', 64)->default('');
            $table->string('sku', 64)->default('');
            $table->float('weight', 11, 4)->unsigned()->default(0);
            $table->string('weight_class', 2)->default('');
            $table->float('dim_x', 11, 4)->unsigned()->default(0);
            $table->float('dim_y', 11, 4)->unsigned()->default(0);
            $table->float('dim_z', 11, 4)->unsigned()->default(0);
            $table->string('dim_class', 2)->default('');
            $table->float('quantity', 11, 4)->default(0);
            $table->integer('priority')->default(0);
            $table->timestamp('date_updated')->useCurrent();
            $table->timestamp('date_created')->useCurrent();

            $table->unique(['product_id', 'combination'], 'product_option_stock');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products_options_stock');
    }
};
