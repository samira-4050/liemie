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
        Schema::create('infirmiere_specialite', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('infirmiere_id');
            $table->unsignedBigInteger('specialite_id');
            $table->timestamps();
            
            $table->foreign('infirmiere_id')->references('id')->on('infirmieres')->onDelete('cascade');
            $table->foreign('specialite_id')->references('id')->on('specialites')->onDelete('cascade');
            $table->unique(['infirmiere_id', 'specialite_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('infirmiere_specialite');
    }
};
