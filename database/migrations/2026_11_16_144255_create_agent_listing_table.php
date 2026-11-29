<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('agent_listing', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // Assuming agents are users with an agent role
            $table->boolean('is_primary')->default(false); // Optional: flag the primary agent
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agent_listing');
    }
};