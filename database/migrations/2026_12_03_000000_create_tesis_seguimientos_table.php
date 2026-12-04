<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tesis_seguimientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tesis_id')->constrained('tesis')->cascadeOnDelete();
            $table->string('etapa', 50);
            $table->string('estado', 20)->default('pendiente');
            $table->date('fecha');
            $table->text('observaciones')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['fecha', 'estado']);
            $table->index(['tesis_id', 'etapa']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tesis_seguimientos');
    }
};
