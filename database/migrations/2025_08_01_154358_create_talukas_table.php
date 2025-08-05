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
        Schema::create('talukas', function (Blueprint $table) {
            $table->id(); // primary key
            $table->string('name'); // taluka name
            $table->unsignedBigInteger('d_id'); // foreign key to districts
            $table->timestamps();

            $table->foreign('d_id')->references('id')->on('districts')->onDelete('cascade');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('talukas');
    }
};
