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
        Schema::create('offre_emplois', function (Blueprint $table) {
            $table->id('id');
            $table->string('titre');
            $table->text('description');
            $table->date('date_expiration');
            $table->string('categorie');
            $table->integer('nbreCandidat');
            $table->date('dateDebut');
            $table->bigInteger('salaire');
            $table->string('competenceRequis');
            $table->integer('nbrePlace');
            $table->string('statut');
            $table->date('dateLimite');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offre_emplois');
    }
};
