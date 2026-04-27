<?php

// Importation des classes nécessaires à la migration et à la création de table.
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Définition de la classe anonyme qui étend la classe Migration de Laravel.
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // Méthode appelée lors de l'exécution de la migration (création de la table).
    public function up(): void
    {
        Schema::create('infirmieres', function (Blueprint $table) {
            $table->id(); // Colonne auto-incrémentée "id" (clé primaire).
            $table->string('nom'); // Colonne de type chaîne pour le nom de l'infirmière
            $table->string('prenom');
            $table->string('telephone')->nullable();
            $table->string('adresse')->nullable();
            $table->string('email')->unique();
            $table->string('specialite')->nullable();
            $table->timestamps();    // Colonnes automatiques 'created_at' et 'updated_at' pour la gestion des dates.
        });
    }

    /**
     * Reverse the migrations.
     */
    // Méthode appelée lors de l'annulation de la migration (suppression de la table).
    public function down(): void
    {
        Schema::dropIfExists('infirmieres'); // Suppression de la table "infirmieres" si elle existe.
    }
};
