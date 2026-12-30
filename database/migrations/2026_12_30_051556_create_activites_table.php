<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activites', function (Blueprint $table) {
            $table->id();

            $table->foreignId('prospect_id')
                ->nullable()
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('client_id')
                ->nullable()
                ->constrained()
                ->restrictOnDelete();

            $table->string('type', 30);
            $table->string('titre', 255);
            $table->text('description')->nullable();

            $table->dateTime('date_echeance');

            $table->string('priorite', 20)->default('normale');
            $table->string('statut', 20)->default('a_faire');

            $table->timestamp('terminee_at')->nullable();

            $table->timestamps();

            $table->index(['statut', 'date_echeance']);
            $table->index(['priorite', 'date_echeance']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activites');
    }
};
