<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id('id_user');
            $table->integer('role')->default(0);
            $table->string('name', 64);
            $table->string('email', 64)->unique();
            $table->string('password', 64);
            $table->timestamp('created_at')->nullable()->useCurrent();
        });

        DB::table('users')->insert([
            'role'       => 1,
            'name'       => 'Admin Moderator',
            'email'      => 'admin@wkwkdb.local',
            'password'   => Hash::make('12345678'),
            'created_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};