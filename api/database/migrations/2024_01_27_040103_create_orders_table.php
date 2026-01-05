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
        Schema::create('orders', function (Blueprint $table) {
            $table->increments('id');
            $table->string('uid', 13)->default('');
            $table->boolean('starred')->unsigned()->default(false)->index('starred');
            $table->boolean('unread')->unsigned()->default(false)->index('unread');
            $table->unsignedInteger('order_status_id')->default(0)->index('order_status_id');
            $table->unsignedInteger('customer_id')->default(0);
            $table->string('customer_company', 64)->default('');
            $table->string('customer_firstname', 64)->default('');
            $table->string('customer_lastname', 64)->default('');
            $table->string('customer_email', 128)->default('');
            $table->string('customer_phone', 24)->default('');
            $table->string('customer_tax_id', 32)->default('');
            $table->string('customer_address1', 64)->default('');
            $table->string('customer_address2', 64)->default('');
            $table->string('customer_city', 32)->default('');
            $table->string('customer_postcode', 16)->default('');
            $table->string('customer_country_code', 2)->default('');
            $table->string('customer_zone_code', 8)->default('');
            $table->string('shipping_company', 64)->default('');
            $table->string('shipping_firstname', 64)->default('');
            $table->string('shipping_lastname', 64)->default('');
            $table->string('shipping_address1', 64)->default('');
            $table->string('shipping_address2', 64)->default('');
            $table->string('shipping_city', 32)->default('');
            $table->string('shipping_postcode', 16)->default('');
            $table->string('shipping_country_code', 2)->default('');
            $table->string('shipping_zone_code', 8)->default('');
            $table->string('shipping_phone', 24)->default('');
            $table->string('shipping_option_id', 32)->default('');
            $table->string('shipping_option_name', 64)->default('');
            $table->string('shipping_tracking_id', 128)->default('');
            $table->string('shipping_tracking_url', 256)->default('');
            $table->string('payment_option_id', 32)->default('');
            $table->string('payment_option_name', 64)->default('');
            $table->string('payment_transaction_id', 128)->default('');
            $table->string('payment_receipt_url')->default('');
            $table->string('payment_terms', 8)->default('');
            $table->string('incoterm', 3)->default('');
            $table->string('reference', 128)->default('');
            $table->string('language_code', 2)->default('');
            $table->float('weight_total', 11, 4)->unsigned()->default(0);
            $table->string('weight_class', 2)->default('');
            $table->string('currency_code', 3)->default('');
            $table->float('currency_value', 11, 6)->unsigned()->default(0);
            $table->boolean('display_prices_including_tax')->unsigned()->default(false);
            $table->float('payment_due', 11, 4)->default(0);
            $table->float('tax_total', 11, 4)->default(0);
            $table->string('client_ip', 39)->default('');
            $table->string('user_agent', 256)->default('');
            $table->string('domain', 64)->default('');
            $table->string('public_key', 32)->default('');
            $table->timestamp('date_paid')->nullable();
            $table->timestamp('date_dispatched')->nullable();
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
        Schema::dropIfExists('orders');
    }
};
