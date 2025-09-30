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
        Schema::create('candidatures', function (Blueprint $table) {
            $table->id('id');
            $table->enum('etat',['accepté','rejeté','en attente'])->default("en attente");
            $table->foreignId('visiteur_id')->references('id')->on('visiteurs');
            // $table->foreignId('offre_emploi_id')->references('id')->on('offre_emplois');
            $table->text('lettreMotivation');
            $table->foreign('id')->references('id')->on('visiteurs');
            // $table->foreign('id')->references('id')->on('offre_emplois');
            $table->string('posteVise');
            $table->text('cvDoc');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidatures');
    }
};
