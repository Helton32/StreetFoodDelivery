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
        Schema::table('dishes', function (Blueprint $table) {
            $table->integer('duration')->nullable()->comment('Durée en minutes');
            $table->boolean('is_formation')->default(false)->comment('Indique si c\'est une formation');
            $table->text('benefits')->nullable()->comment('Avantages ou caractéristiques');
            $table->string('level')->nullable()->comment('Niveau (débutant, intermédiaire, avancé)');
            $table->text('prerequisites')->nullable()->comment('Prérequis pour la formation');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dishes', function (Blueprint $table) {
            $table->dropColumn([
                'duration',
                'is_formation',
                'benefits',
                'level',
                'prerequisites'
            ]);
        });
    }
};
