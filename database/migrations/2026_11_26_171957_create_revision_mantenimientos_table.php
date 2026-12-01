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
    Schema::create('revisiones_mantenimiento', function (Blueprint $table) {
        $table->id();
        $table->string('equipo');
        $table->date('fecha');
        $table->string('responsable');
        $table->json('tareas')->nullable();
        $table->text('observaciones')->nullable();
        $table->json('resultado')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('revisiones_mantenimiento');
}
};
