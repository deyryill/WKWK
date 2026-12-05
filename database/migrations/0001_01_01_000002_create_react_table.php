<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('react', function (Blueprint $table) {
            $table->id('id_react');
            $table->unsignedBigInteger('confession_id');
            $table->unsignedBigInteger('user_id');
            $table->enum('reaction_type', ['0', '1']);
            $table->timestamp('created_at')->nullable()->useCurrent();

            $table->unique(['confession_id', 'user_id']);
            $table->foreign('confession_id')->references('id_confess')->on('confess')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('user_id')->references('id_user')->on('users')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('react');
    }
};