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
        Schema::create('translations', function (Blueprint $table) {
            $table->increments('id');
            $table->string('code', 250)->default('')->unique('code');
            $table->text('text_en');
            $table->boolean('html')->unsigned()->default(false);
            $table->boolean('frontend')->unsigned()->default(false)->index('frontend');
            $table->boolean('backend')->unsigned()->default(false)->index('backend');
            $table->timestamp('date_accessed')->nullable();
            $table->timestamp('date_updated')->useCurrent();
            $table->timestamp('date_created')->useCurrent()->index('date_created');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('translations');
    }
};
