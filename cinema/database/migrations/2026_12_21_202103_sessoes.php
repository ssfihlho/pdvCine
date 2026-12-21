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
        Schema::create('sessoes', function (Blueprint $table) {
        $table->id();
        $table->foreignId('filme_id')->constrained('filmes')->onDelete('cascade');
        $table->string('sala', 50);
        $table->date('data');
        $table->time('horario');
        $table->decimal('valor_ingresso', 8, 2);
        $table->string('tipo_exibicao', 20); // 2D, 3D
        $table->string('idioma', 20);        // Dublado, Legendado
        $table->string('status', 20)->default('ativa');
        $table->timestamps();
        });
    }

    public function filme()
    {
        return $this->belongsTo(FilmeModel::class, 'filme_id');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
