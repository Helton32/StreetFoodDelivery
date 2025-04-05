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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->unique(); // ID de session Stripe
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('customer_email')->nullable(); // Email client
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->text('address')->nullable();
            $table->string('phone_number')->nullable();
            $table->decimal('amount_total', 10, 2); // Montant payé
            $table->string('payment_status'); // Statut du paiement
            $table->json('cart_details')->nullable(); // Panier en JSON
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
