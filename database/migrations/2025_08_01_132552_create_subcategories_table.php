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
        Schema::create('subcategories', function (Blueprint $table) {
            $table->id(); // Subcategory ID
            $table->unsignedBigInteger('c_id'); // Foreign key to categories
            $table->string('name'); // Subcategory type
            $table->string('image')->nullable();


            // Foreign key constraint
            $table->foreign('c_id')->references('id')->on('categories')->onDelete('cascade');
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subcategories');
    }
};
