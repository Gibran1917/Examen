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
        Schema::create('canciones', function (Blueprint $table) {
            $table->id();
            $table->String('nombre') -> unique();
            $table-> unsignedBigInteger('cantante_id');
            $table-> unsignedInteger('duracion_segundos'); ;
            $table->boolean('activo')->default(true);
            $table->timestamps();
            $table->foreign('cantante_id')->references('id')->on('cantantes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('canciones');
    }
};
