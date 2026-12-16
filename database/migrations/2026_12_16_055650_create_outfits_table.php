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
        Schema::create('outfits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ai_recommendation_id')->constrained('ai_recommendations')->onDelete('cascade');
            $table->string('title', 150);
            $table->text('styling_reason');
            $table->text('color_harmony_notes');
            $table->text('proportion_notes')->nullable();
            $table->boolean('is_favorite')->default(false);
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('outfits');
    }
};
