<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('stripe_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->unique();
            $table->decimal('amount_total', 8, 2);
            $table->json('cart_details')->nullable();
            $table->json('client_details')->nullable();
            $table->enum('payment_status', ['pending', 'completed'])->default('pending'); // Utilisation de enum
            $table->timestamps();
        });
    }


    public function down()
    {
        Schema::dropIfExists('stripe_sessions');
    }
};