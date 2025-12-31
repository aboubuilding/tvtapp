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
        Schema::create('videos', function (Blueprint $table) {
            $table->id();

             $table->string('titre')->nullable();
            $table->text('desciption')->nullable();
            $table->string('url_video')->nullable();
            $table->string('type_video ')->nullable();
            $table->float('duree ')->nullable();
            $table->date('date_publication ')->nullable();
            

            $table->integer('etat')->default(1);

            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
