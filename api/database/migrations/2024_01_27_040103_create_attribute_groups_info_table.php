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
        Schema::create('attribute_groups_info', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('group_id')->default(0)->index('group_id');
            $table->string('language_code', 2)->default('')->index('language_code');
            $table->string('name', 128)->default('');

            $table->unique(['group_id', 'language_code'], 'attribute_group');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('attribute_groups_info');
    }
};
