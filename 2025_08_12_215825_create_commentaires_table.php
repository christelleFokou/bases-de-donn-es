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

        Schema::create('commentaires', function (Blueprint $table) {
            $table->id('id');
            $table->text('contenu');
            $table->enum('visibilité',['privée','publique']);
            $table->foreignID('idAuteur')->references('id')->on('visiteurs')->nullable();
            // $table->foreign('id')->references('id')->on('publications');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commentaires');
    }
};
