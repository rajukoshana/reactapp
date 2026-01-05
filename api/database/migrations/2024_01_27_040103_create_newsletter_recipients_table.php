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
        Schema::create('newsletter_recipients', function (Blueprint $table) {
            $table->increments('id');
            $table->string('lastname', 64)->default('');
            $table->string('firstname', 64)->default('');
            $table->string('email', 128)->default('')->unique('email');
            $table->string('client_ip', 64)->default('');
            $table->string('hostname', 128)->default('');
            $table->string('user_agent', 256)->default('');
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
        Schema::dropIfExists('newsletter_recipients');
    }
};
