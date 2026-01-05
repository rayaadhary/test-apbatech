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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->length(100);
            $table->string('email')->unique()->length(100);
            $table->string('username')->unique()->length(50);
            $table->string('password')->length(80);
            $table->string('hakakses')->length(20);
            $table->string('kdklinik')->length(10);
            $table->string('kdcabang')->length(10);
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
