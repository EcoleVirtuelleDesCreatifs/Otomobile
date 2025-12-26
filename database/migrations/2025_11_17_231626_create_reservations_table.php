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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nom du client
            $table->string('email'); // Email
            $table->string('phone'); // Téléphone/WhatsApp
            $table->foreignId('vehicle_id')->nullable()->constrained()->onDelete('set null'); // Véhicule choisi
            $table->date('start_date'); // Date de début
            $table->date('end_date'); // Date de fin
            $table->text('message')->nullable(); // Message/besoins spécifiques
            $table->string('status')->default('pending'); // Statut (pending, confirmed, cancelled)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
