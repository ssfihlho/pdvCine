php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\FilmeController; // Não esqueça de importar o Controller de Filmes
use App\Http\Controllers\SessaoController;

// Página inicial (pode ser a tela principal do sistema ou a index de clientes)
Route::get('/', [ClienteController::class, 'index'])->name('home');

// ==========================================
// Gestão de Clientes (URLs começam com /clientes)
// ==========================================
Route::prefix('clientes')->name('clientes.')->controller(ClienteController::class)->group(function () {
    Route::get('/', 'index')->name('index');                         // URL: /clientes
    Route::get('/cadastrar', 'telaCadastroCliente')->name('cadastrar'); // URL: /clientes/cadastrar
    Route::post('/cadastrar/salvar', 'cadastrar')->name('salvar');   // URL: /clientes/cadastrar/salvar
    Route::get('/consultar', 'consultar')->name('consultar');        // URL: /clientes/consultar
    Route::get('/editar/{id}', 'editar')->name('editar');            // URL: /clientes/editar/1
    Route::get('/atualizar/{id}', 'atualizar')->name('atualizar');   // URL: /clientes/atualizar/1
    Route::get('/excluir/{id}', 'excluir')->name('excluir');         // URL: /clientes/excluir/1
});

// ==========================================
// Gestão de Filmes (URLs começam com /filmes)
// ==========================================
Route::prefix('filmes')->name('filmes.')->controller(FilmeController::class)->group(function () {
    Route::get('/', 'index')->name('index');                         // URL: /filmes
    Route::get('/cadastrar', 'telaCadastroFilme')->name('cadastrar');   // URL: /filmes/cadastrar
    Route::post('/cadastrar/salvar', 'cadastrar')->name('salvar');   // URL: /filmes/cadastrar/salvar
    Route::get('/consultar', 'consultar')->name('consultar');        // URL: /filmes/consultar
    Route::get('/editar/{id}', 'editar')->name('editar');            // URL: /filmes/editar/1
    Route::get('/atualizar/{id}', 'atualizar')->name('atualizar');   // URL: /filmes/atualizar/1
    Route::get('/excluir/{id}', 'excluir')->name('excluir');         // URL: /filmes/excluir/1
});


Route::prefix('sessoes')->name('sessoes.')->controller(SessaoController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/cadastrar', 'telaCadastroSessao')->name('cadastrar');
    Route::post('/cadastrar/salvar', 'cadastrar')->name('salvar');
    Route::get('/consultar', 'consultar')->name('consultar');        
    Route::get('/editar/{id}', 'editar')->name('editar');            
    Route::get('/atualizar/{id}', 'atualizar')->name('atualizar');   
    Route::get('/excluir/{id}', 'excluir')->name('excluir');

});
