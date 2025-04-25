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
        Schema::table('rendez_vous_services', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id');
            $table->foreignId('service_id')->after('user_id');
            $table->date('date')->after('service_id');
            $table->time('start_time')->after('date');
            $table->time('end_time')->after('start_time');
            $table->string('client_name')->after('end_time');
            $table->string('client_email')->after('client_name');
            $table->string('client_phone')->nullable()->after('client_email');
            $table->text('notes')->nullable()->after('client_phone');
            $table->enum('status', ['pending', 'confirmed', 'canceled'])->default('pending')->after('notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rendez_vous_services', function (Blueprint $table) {
            $table->dropColumn([
                'user_id',
                'service_id',
                'date',
                'start_time',
                'end_time',
                'client_name',
                'client_email',
                'client_phone',
                'notes',
                'status'
            ]);
        });
    }
};
