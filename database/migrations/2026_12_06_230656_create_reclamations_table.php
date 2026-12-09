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
        Schema::create('reclamations', function (Blueprint $table) {
         $table->id();
         $table->string('titre', 200);
         $table->text('description');
         $table->enum('statut', ['nouvelle', 'en_cours', 'resolue', 'terminee'])->default('nouvelle');
         $table->foreignId('client_id')->constrained('clients', 'user_id');
         $table->foreignId('categorie_id')->constrained('categories');
         $table->foreignId('agent_id')->nullable()->constrained('agents', 'user_id');
         $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reclamations');
    }
};
