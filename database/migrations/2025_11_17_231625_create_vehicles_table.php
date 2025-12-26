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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('brand'); // Marque (Peugeot, Renault, etc.)
            $table->string('model'); // Modèle (208, Clio, etc.)
            $table->string('category'); // Catégorie (Citadine, SUV, Utilitaire, etc.)
            $table->string('transmission'); // Boîte (Manuelle, Automatique)
            $table->string('fuel_type')->default('Essence'); // Type de carburant
            $table->integer('seats'); // Nombre de places
            $table->decimal('price_per_day', 8, 2); // Prix par jour
            $table->string('image_url')->nullable(); // URL de l'image
            $table->text('description')->nullable(); // Description détaillée
            $table->boolean('available')->default(true); // Disponibilité
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
