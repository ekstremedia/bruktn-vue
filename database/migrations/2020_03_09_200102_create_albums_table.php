<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAlbumsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('albums', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->enum('status', ['PUBLISHED', 'DRAFT', 'PENDING', 'SOLD'])->default('PENDING');
            $table->string('title')->nullable();
            $table->string('album_title')->nullable();
            $table->string('slug')->nullable();
            $table->string('style')->nullable();
            $table->text('label')->nullable();
            $table->string('genre')->nullable();
            $table->string('year')->nullable();
            $table->string('artists')->nullable();
            $table->string('price')->nullable();
            $table->string('country')->nullable();
            $table->string('uri')->nullable();
            $table->string('series')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('thumb_image')->nullable();
            $table->string('lowest_price')->nullable();
            $table->string('resource_url')->nullable();
            $table->boolean('various_artists')->default(0);
            $table->string('master_id')->nullable();
            $table->string('discogs_id')->nullable();
            $table->string('format')->nullable();
            $table->string('added_by')->nullable();
            $table->text('notes')->nullable();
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
        Schema::dropIfExists('albums');
    }
}
