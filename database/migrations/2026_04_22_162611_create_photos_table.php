<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photos', function (Blueprint $table) {
            $table->id();

            // 👤 utilisateur propriétaire
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            // 🖼 image
            $table->string('image');

            // 🏆 ELO SYSTEM (ranking intelligent)
            $table->integer('score')->default(1000);

            // 📊 statistiques
            $table->integer('votes_won')->default(0);
            $table->integer('votes_lost')->default(0);

            // 👁 vues
            $table->integer('views')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photos');
    }
};