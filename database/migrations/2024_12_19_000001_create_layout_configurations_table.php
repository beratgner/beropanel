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
        Schema::create('layout_configurations', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('Default Layout');
            $table->json('layout_data'); // Stores the complete layout configuration
            $table->json('navbar_config')->nullable(); // Stores navbar settings
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('layout_configurations');
    }
};
