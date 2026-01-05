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
        Schema::create('emails', function (Blueprint $table) {
            $table->increments('id');
            $table->enum('status', ['draft', 'scheduled', 'sent', 'error'])->default('draft');
            $table->string('code', 256)->default('')->index('code');
            $table->string('charset', 16)->default('');
            $table->string('sender', 256)->default('')->index('sender_email');
            $table->text('recipients');
            $table->text('ccs');
            $table->text('bccs');
            $table->string('subject', 256)->default('');
            $table->mediumText('multiparts');
            $table->timestamp('date_scheduled')->nullable()->index('date_scheduled');
            $table->timestamp('date_sent')->nullable();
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
        Schema::dropIfExists('emails');
    }
};
