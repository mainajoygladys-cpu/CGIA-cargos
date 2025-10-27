<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
    Schema::create('shipments', function (Blueprint $table) {
    $table->id();

    $table->foreignId('cargo_id')->nullable();
    $table->foreign('cargo_id')
          ->references('id')
          ->on('cargo')
          ->nullOnDelete();

    $table->foreignId('ship_id')->nullable()->constrained('ships')->nullOnDelete();
    $table->foreignId('origin_port_id')->nullable()->constrained('ports')->nullOnDelete();
    $table->foreignId('destination_port_id')->nullable()->constrained('ports')->nullOnDelete();

    $table->date('departure_date')->nullable();
    $table->date('arrival_estimate')->nullable();
    $table->date('actual_arrival_date')->nullable();
    $table->enum('status', ['pending', 'in_transit', 'delivered', 'delayed'])->default('pending');
    $table->boolean('is_active')->default(true);
    $table->timestamps();
});
;
    }

    public function down(): void {
        Schema::dropIfExists('shipments');
    }
};


