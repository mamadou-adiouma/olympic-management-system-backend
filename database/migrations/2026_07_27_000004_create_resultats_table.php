<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('resultats', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable(); // ex: RES-001
            $table->foreignId('epreuve_id')->constrained('epreuves')->onDelete('cascade');
            $table->foreignId('athlete_id')->constrained('athletes')->onDelete('cascade');
            $table->integer('rang');
            $table->string('performance'); // ex: "9.72s"
            $table->enum('medaille', ['OR', 'ARGENT', 'BRONZE', 'AUCUNE'])->default('AUCUNE');
            $table->boolean('est_record_mondial')->default(false);
            $table->boolean('est_record_olympique')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resultats');
    }
};
