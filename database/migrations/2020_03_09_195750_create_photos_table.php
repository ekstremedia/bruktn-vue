<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhotosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('photos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('uri', 1000)->nullable();
            $table->string('title', 1000)->nullable();
            $table->string('thumb', 1000)->nullable();
            $table->string('resource_url')->nullable();
            $table->boolean('localfile')->default(0);            
            $table->string('filename', 1000)->nullable();
            $table->string('author', 1000)->nullable();
            $table->string('size')->nullable();
            $table->string('width')->nullable();
            $table->string('type')->nullable();
            $table->string('height')->nullable();
            $table->string('mime')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('photos');
    }
}
