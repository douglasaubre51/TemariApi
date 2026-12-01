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
        Schema::create('normal_user', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table->string('username');
            $table->boolean('is_admin');
            $table->string('email');
            $table->string('password');
            $table->string('nId');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('normal_user', function (Blueprint $table) {
            //
        });
    }
};
