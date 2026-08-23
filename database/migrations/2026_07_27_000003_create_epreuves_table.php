<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('epreuves', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // ex: EPR-001
            $table->string('nom');
            $table->foreignId('discipline_id')->constrained('disciplines')->onDelete('cascade');
            $table->enum('sexe', ['H', 'F', 'Mixte']);
            $table->date('date_epreuve');
            $table->time('heure_epreuve');
            $table->string('lieu');
            $table->integer('nb_inscrits')->default(0);
            $table->enum('statut', ['Programmé', 'Programmée', 'En cours', 'Terminé', 'Terminée', 'Annulé', 'Annulée'])->default('Programmé');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('epreuves');
    }
};
