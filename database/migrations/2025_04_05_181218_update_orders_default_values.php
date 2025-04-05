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
        Schema::table('orders', function (Blueprint $table) {
            // Modifier les colonnes avec les valeurs par défaut appropriées
            $table->string('payment_status')->default('pending')->change();
            $table->string('status')->default('pending')->change();
            $table->boolean('notified')->default(false)->change();
            
            // Mettre à jour les commandes existantes
            DB::statement("UPDATE orders SET payment_status = 'paid' WHERE payment_status = 'completed'");
            DB::statement("UPDATE orders SET status = 'processing' WHERE payment_status = 'paid' AND status IS NULL");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Rien à faire ici car nous ne voulons pas inverser ces modifications
    }
};
