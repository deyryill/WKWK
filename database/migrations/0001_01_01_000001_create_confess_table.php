<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('confess', function (Blueprint $table) {
            $table->id('id_confess');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedTinyInteger('topic')->nullable();
            $table->string('title', 64);
            $table->string('content', 1024);
            $table->unsignedBigInteger('edited')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id_user')->on('users')->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('edited')->references('id_user')->on('users')->nullOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('confess');
    }
};