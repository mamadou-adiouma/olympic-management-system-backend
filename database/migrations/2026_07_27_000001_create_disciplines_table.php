<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('disciplines', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // ex: DIS-001
            $table->string('nom');
            $table->text('description')->nullable();
            $table->string('categorie');
            $table->string('lieu');
            $table->enum('statut', ['Actif', 'Terminé', 'Inactif'])->default('Actif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disciplines');
    }
};
