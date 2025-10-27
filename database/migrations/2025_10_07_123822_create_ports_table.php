<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('ports', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('country');
            $table->string('port_type')->nullable();
            $table->string('coordinates', 50)->nullable();
            $table->float('depth')->nullable();
            $table->integer('docking_capacity')->nullable();
            $table->float('max_vessel_size')->nullable();
            $table->string('security_level', 50)->nullable();
            $table->boolean('customs_authorized')->nullable();
            $table->string('operational_hours', 50)->nullable();
            $table->string('port_manager')->nullable();
            $table->string('port_contact_info')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('ports');
    }
};


