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
        Schema::create('tax_rates', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('tax_class_id')->default(0)->index('tax_class_id');
            $table->unsignedInteger('geo_zone_id')->default(0)->index('geo_zone_id');
            $table->string('code', 32)->default('');
            $table->string('name', 64)->default('');
            $table->string('description', 128)->default('');
            $table->float('rate', 10, 4)->default(0);
            $table->enum('type', ['fixed', 'percent'])->default('percent');
            $table->enum('address_type', ['shipping', 'payment'])->default('shipping');
            $table->boolean('rule_companies_with_tax_id')->unsigned()->default(false);
            $table->boolean('rule_companies_without_tax_id')->unsigned()->default(false);
            $table->boolean('rule_individuals_with_tax_id')->unsigned()->default(false);
            $table->boolean('rule_individuals_without_tax_id')->unsigned()->default(false);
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
        Schema::dropIfExists('tax_rates');
    }
};
