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
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->boolean('status')->default(false)->index('status');
            $table->string('username', 32)->default('')->index('username');
            $table->string('email', 128)->default('')->index('email');
            $table->string('password_hash', 256)->default('');
            $table->string('apps', 4096)->default('');
            $table->string('widgets', 512)->default('');
            $table->string('last_ip', 39)->default('');
            $table->string('last_host', 128)->default('');
            $table->unsignedInteger('login_attempts')->default(0);
            $table->unsignedInteger('total_logins')->default(0);
            $table->timestamp('date_valid_from')->nullable();
            $table->timestamp('date_valid_to')->nullable();
            $table->timestamp('date_active')->nullable();
            $table->timestamp('date_login')->nullable();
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
        Schema::dropIfExists('users');
    }
};
