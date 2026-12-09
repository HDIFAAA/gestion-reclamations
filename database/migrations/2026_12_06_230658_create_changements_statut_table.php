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
        Schema::create('changements_statut', function (Blueprint $table) {
            $table->id();
            $table->string('ancien_statut', 20);
            $table->string('nouveau_statut', 20);
            $table->foreignId('reclamation_id')->constrained('reclamations')->cascadeOnDelete();
            $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('changements_statut');
    }
};
