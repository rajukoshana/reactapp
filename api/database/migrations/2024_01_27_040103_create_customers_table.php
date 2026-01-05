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
        Schema::create('customers', function (Blueprint $table) {
            $table->increments('id');
            $table->string('code', 32)->default('');
            $table->boolean('status')->default(true);
            $table->string('email', 128)->default('')->unique('email');
            $table->string('password_hash', 256)->default('');
            $table->string('tax_id', 32)->default('');
            $table->string('company', 64)->default('');
            $table->string('firstname', 64)->default('');
            $table->string('lastname', 64)->default('');
            $table->string('address1', 64)->default('');
            $table->string('address2', 64)->default('');
            $table->string('postcode', 16)->default('');
            $table->string('city', 32)->default('');
            $table->string('country_code', 4)->default('');
            $table->string('zone_code', 8)->default('');
            $table->string('phone', 24)->default('');
            $table->boolean('different_shipping_address')->unsigned()->default(false);
            $table->string('shipping_company', 64)->default('');
            $table->string('shipping_firstname', 64)->default('');
            $table->string('shipping_lastname', 64)->default('');
            $table->string('shipping_address1', 64)->default('');
            $table->string('shipping_address2', 64)->default('');
            $table->string('shipping_city', 32)->default('');
            $table->string('shipping_postcode', 16)->default('');
            $table->string('shipping_country_code', 4)->default('');
            $table->string('shipping_zone_code', 8)->default('');
            $table->string('shipping_phone', 24)->default('');
            $table->text('notes');
            $table->string('password_reset_token', 128)->default('');
            $table->integer('login_attempts')->default(0);
            $table->unsignedInteger('total_logins')->default(0);
            $table->string('last_ip', 39)->default('');
            $table->string('last_host', 128)->default('');
            $table->string('last_agent', 256)->default('');
            $table->timestamp('date_login')->nullable();
            $table->timestamp('date_blocked_until')->nullable();
            $table->timestamp('date_expire_sessions')->nullable();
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
        Schema::dropIfExists('customers');
    }
};
