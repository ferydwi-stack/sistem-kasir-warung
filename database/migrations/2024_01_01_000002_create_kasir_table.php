<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('kasir')) {
            Schema::create('kasir', function (Blueprint $table) {
                $table->string('username', 50)->primary();
                $table->string('password', 100)->nullable();
                $table->string('nama', 100)->nullable();
                $table->date('tanggal_masuk')->nullable();
                $table->string('status', 10)->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('kasir');
    }
};

