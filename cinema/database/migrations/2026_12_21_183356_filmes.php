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
        Schema::create('filmes', function(Blueprint $table){
            $table->increments('id');
            $table->string('titulo');
            $table->longtext('sinopse');
            $table->date('anoLancamento');
            $table->integer('duracao');
            $table->string('classificacao', 10);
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
