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
        Schema::create('zones_to_geo_zones', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('geo_zone_id')->default(0)->index('geo_zone_id');
            $table->string('country_code', 2)->default('')->index('country_code');
            $table->string('zone_code', 8)->default('')->index('zone_code');
            $table->string('city', 32)->default('')->index('city');
            $table->timestamp('date_updated')->useCurrent();
            $table->timestamp('date_created')->useCurrent();

            $table->unique(['geo_zone_id', 'country_code', 'zone_code', 'city'], 'region');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('zones_to_geo_zones');
    }
};
