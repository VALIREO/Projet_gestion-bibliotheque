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
       Schema::create('livres', function (Blueprint $table) {
    $table->id();
    $table->string("image")->nullable();
    $table->string("titre");
    $table->string("auteur");
    $table->string("annee_publication")->nullable();
    $table->integer("quantite")->default(1);

    // Déclaration correcte de la clé étrangère
    $table->foreignId("categorie_id")
          ->nullable()
          ->constrained("categories")
          ->onDelete("set null");

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('livres');
    }
};
