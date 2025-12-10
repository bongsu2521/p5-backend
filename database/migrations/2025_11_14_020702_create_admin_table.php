<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('admin', function (Blueprint $table) {
        $table->id();
        $table->string('email', 255)->unique();
        $table->string('username', 255);
        $table->string('password', 255);
        $table->string('gambar', 255)->nullable();
        $table->enum('level', ['super_admin', 'kasir']);
        $table->enum('status', ['on', 'off', 'blokir'])->default('on');
        $table->integer('login_attempts')->default(0);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin');
    }
};