<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('athletes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // ex: ATH-001
            $table->string('nom');
            $table->string('prenom');
            $table->enum('sexe', ['H', 'F']);
            $table->date('date_naissance');
            $table->string('iso_pays', 2); // ex: US, CN, FR, KE
            $table->string('nationalite'); // ex: États-Unis
            $table->string('continent'); // ex: Amériques, Europe, Afrique, Asie, Océanie
            $table->foreignId('discipline_id')->constrained('disciplines')->onDelete('cascade');
            $table->integer('taille')->nullable(); // cm  (optionel)
            $table->decimal('poids', 5, 2)->nullable(); // kg (optionel)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('athletes');
    }
};
