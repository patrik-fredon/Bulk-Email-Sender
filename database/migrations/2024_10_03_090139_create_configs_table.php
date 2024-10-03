<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('configs', function (Blueprint $table) {
            $table->id();
            $table->string('mailer')->default('smtp');
            $table->string('mail_host')->default('smtp.mailtrap.io');
            $table->string('mail_port')->default('2525');
            $table->string('mail_username')->default('a0b5b7b8b9');
            $table->string('mail_password')->default('a0b5b7b8b9');
            $table->string('mail_encryption')->default('tls');
            $table->string('mail_from_address')->default('a0b5b7b8b9');
            $table->string('status')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('configs');
    }
};
