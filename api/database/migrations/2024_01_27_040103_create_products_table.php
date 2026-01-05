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
        Schema::create('products', function (Blueprint $table) {
            $table->increments('id');
            $table->boolean('status')->default(false)->index('status');
            $table->unsignedInteger('manufacturer_id')->default(0)->index('manufacturer_id');
            $table->unsignedInteger('supplier_id')->default(0);
            $table->unsignedInteger('delivery_status_id')->default(0);
            $table->unsignedInteger('sold_out_status_id')->default(0);
            $table->unsignedInteger('default_category_id')->default(0)->index('default_category_id');
            $table->string('keywords', 256)->default('')->index('keywords');
            $table->string('code', 32)->default('')->index('code');
            $table->string('sku', 32)->default('')->index('sku');
            $table->string('mpn', 32)->default('')->index('mpn');
            $table->string('upc', 24)->default('')->comment('Deprecated, use GTIN');
            $table->string('gtin', 32)->default('')->index('gtin');
            $table->string('taric', 16)->default('')->index('taric');
            $table->float('quantity', 11, 4)->default(0);
            $table->float('quantity_min', 11, 4)->unsigned()->default(0);
            $table->float('quantity_max', 11, 4)->unsigned()->default(0);
            $table->float('quantity_step', 11, 4)->unsigned()->default(0);
            $table->unsignedInteger('quantity_unit_id')->default(0);
            $table->float('weight', 10, 4)->unsigned()->default(0);
            $table->string('weight_class', 2)->default('');
            $table->float('dim_x', 11, 4)->unsigned()->default(0);
            $table->float('dim_y', 11, 4)->unsigned()->default(0);
            $table->float('dim_z', 11, 4)->unsigned()->default(0);
            $table->string('dim_class', 2)->default('');
            $table->float('purchase_price', 11, 4)->unsigned()->default(0);
            $table->string('purchase_price_currency_code', 3)->default('');
            $table->float('recommended_price', 11, 4)->unsigned()->default(0);
            $table->unsignedInteger('tax_class_id')->default(0);
            $table->string('image', 256)->default('');
            $table->unsignedInteger('views')->default(0)->index('views');
            $table->unsignedInteger('purchases')->default(0)->index('purchases');
            $table->timestamp('date_valid_from')->nullable()->index('date_valid_from');
            $table->timestamp('date_valid_to')->nullable()->index('date_valid_to');
            $table->timestamp('date_updated')->useCurrent();
            $table->timestamp('date_created')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->timestamp('created_at')->useCurrent();
            $table->unsignedInteger('isuser')->default(0);
            

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
};
