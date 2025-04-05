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
            // Ajout des nouveaux champs
            $table->boolean('notified')->default(false)->after('payment_status');
            $table->string('status')->default('pending')->after('notified');
            
            // Modification du champ payment_status pour qu'il ait une valeur par défaut
            $table->string('payment_status')->default('pending')->change();
            
            // Ajout des champs nullable pour les infos client s'ils n'existent pas
            if (!Schema::hasColumn('orders', 'first_name')) {
                $table->string('first_name')->nullable()->after('customer_email');
            }
            
            if (!Schema::hasColumn('orders', 'last_name')) {
                $table->string('last_name')->nullable()->after('first_name');
            }
            
            if (!Schema::hasColumn('orders', 'address')) {
                $table->string('address')->nullable()->after('last_name');
            }
            
            if (!Schema::hasColumn('orders', 'phone_number')) {
                $table->string('phone_number')->nullable()->after('address');
            }
            
            // Assurons-nous que les champs JSON existent
            if (!Schema::hasColumn('orders', 'cart_details')) {
                $table->json('cart_details')->nullable();
            }
            
            if (!Schema::hasColumn('orders', 'client_details')) {
                $table->json('client_details')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('notified');
            $table->dropColumn('status');
            
            // Les autres colonnes sont laissées intactes par prudence
        });
    }
};
