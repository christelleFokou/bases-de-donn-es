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
            Schema::create('formation_visiteur', function (Blueprint $table) {
                $table->id();
                $table->foreignId('formation_id')->constrained()->onDelete('cascade');
                $table->foreignId('visiteur_id')->constrained()->onDelete('cascade');

                // -------A AJOUTER-----
                // $table->date('date_enrg');
                // $table->string('statut');
                
                $table->timestamps();
                $table->unique(['visiteur_id', 'formation_id']);
            });
        }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formation_visiteur');
    }
};
