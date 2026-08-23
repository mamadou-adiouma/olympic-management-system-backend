<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE epreuves MODIFY statut ENUM('Programmé', 'Programmée', 'En cours', 'Terminé', 'Terminée', 'Annulé', 'Annulée') NOT NULL DEFAULT 'Programmé'");
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE epreuves MODIFY statut ENUM('Programmé', 'Programmée', 'En cours', 'Terminé', 'Terminée', 'Annulé') NOT NULL DEFAULT 'Programmé'");
    }
};
