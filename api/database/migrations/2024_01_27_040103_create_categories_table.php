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
        Schema::create('categories', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('parent_id')->default(0)->index('parent_id');
            $table->unsignedInteger('google_taxonomy_id')->default(0);
            $table->boolean('status')->default(false)->index('status');
            $table->string('code', 64)->default('')->index('code');
            $table->string('list_style', 32)->default('');
            $table->string('keywords', 256)->default('');
            $table->string('image', 256)->default('');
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
        Schema::dropIfExists('categories');
    }
};
