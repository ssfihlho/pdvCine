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
        Schema::create('clientes', function(Blueprint $table){
            $table->increments('id');
            $table->longText('nomeCompleto');
            $table->string('nomeSocial');
            $table->string('cpf');
            $table->date('dataNascimento');
            $table->string('cidade', 100);
            $table->char('estado', 2); 
            $table->string('telefone', 15);
            $table->string('email')->unique();
            $table->string('senha');
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
