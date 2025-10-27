<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
    Schema::create('cargo', function (Blueprint $table) {
    $table->id();  // creates BIGINT UNSIGNED
    $table->text('description')->nullable();
    $table->decimal('weight', 10, 2)->nullable();
    $table->decimal('volume', 10, 2)->nullable();
    $table->foreignId('client_id')->nullable()->constrained('clients')->nullOnDelete();
    $table->enum('cargo_type', ['perishable', 'dangerous', 'general', 'other'])->default('general');
    $table->boolean('is_active')->default(true);
    $table->timestamps();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('cargo');
    }
};

