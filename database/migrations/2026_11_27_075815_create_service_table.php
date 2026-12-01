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
        Schema::create('service', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table->unsignedBigInteger('sfId');
            $table->foreign('sfId')
                  ->references('id')
                  ->on('normal_user');


            $table->string('sId');
            $table->string('name');
            $table->string('detail');
            $table->string('category');
            $table->string('subcategory');
            $table->string('country');
            $table->string('state');
            $table->string('city');
            $table->string('area');
            $table->decimal('price', 10, 2);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service', function (Blueprint $table) {
            //
        });
    }
};
