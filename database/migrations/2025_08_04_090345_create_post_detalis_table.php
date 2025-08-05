<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePostDetalisTable extends Migration
{
    public function up()
    {
        Schema::create('post_detalis', function (Blueprint $table) {
            $table->id();
            $table->string('category_name', 255);
            $table->integer('category_id');
            $table->string('subcategory_name', 255);
            $table->integer('subcategory_id');
            $table->string('dist', 255);
            $table->integer('dist_id');
            $table->string('taluko', 255);
            $table->integer('taluka_id');
            $table->string('village', 255);
            $table->string('post_title', 255);
            $table->text('post_description');
            $table->decimal('amount', 10, 2);
            $table->integer('app_users_id');
            $table->string('user_image')->nullable();
            $table->boolean('is_favorite');
            $table->json('image')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('post_detalis');
    }
}
