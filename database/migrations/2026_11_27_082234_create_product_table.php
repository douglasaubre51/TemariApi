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
        Schema::create('product', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table->unsignedBigInteger('pfId');
            $table->foreign('pfId')
                  ->references('id')
                  ->on('normal_user');


            $table->string('pId');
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
        Schema::table('product', function (Blueprint $table) {
            //
        });
    }
};
