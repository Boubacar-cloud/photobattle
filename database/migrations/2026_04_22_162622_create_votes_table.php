<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('votes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('photo1_id')->constrained('photos')->onDelete('cascade');
            $table->foreignId('photo2_id')->constrained('photos')->onDelete('cascade');
            $table->foreignId('winner_id')->constrained('photos')->onDelete('cascade');

            $table->timestamps();

            // 🔥 Empêche double vote sur la même paire
            $table->unique(['user_id', 'photo1_id', 'photo2_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('votes');
    }
};