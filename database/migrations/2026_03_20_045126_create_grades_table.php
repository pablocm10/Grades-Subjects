<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void {
    Schema::create('grades', function (Blueprint $table) {
        $table->id();
        // Relación con la materia
        $table->foreignId('subject_id')->constrained()->onDelete('cascade');
        $table->string('type'); // Tarea, Examen, etc.
        $table->decimal('score', 5, 2); // Calificación (ej. 95.50)
        $table->date('date');
        $table->text('comment')->nullable(); // Espacio opcional
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
