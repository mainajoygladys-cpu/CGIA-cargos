<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('crew', function (Blueprint $table) {
            // Change ENUM to string without dropping the table
            $table->string('role', 100)->nullable()->change();
        });
    }

    public function down(): void {
        Schema::table('crew', function (Blueprint $table) {
            // Revert back to ENUM if ever needed
            $table->enum('role', [
                'Captain', 'Chief Officer', 'Able Seaman', 'Ordinary Seaman',
                'Engine Cadet', 'Radio Officer', 'Chief Cook', 'Steward', 'Deckhand'
            ])->default('Ordinary Seaman')->change();
        });
    }
};

