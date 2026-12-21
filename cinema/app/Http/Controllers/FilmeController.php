<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FilmeModel;

class FilmeController extends Controller
{
    public function index(){
        return view('paginas.index');
    }

    public function telaCadastroFilme(){
        return view('paginas.cadastroFilme');
    }

    //Cadastrar filmes
    public function cadastrar(Request $request){
        $titulo = $request->input('tituloTexto');
        $sinopse = $request->input('sinopseTexto');
        $anoLancamento = $request->input('anoLancamentoNum');
        $duracao = $request->input('duracaoNum');
        $classificacao = $request->input('classificacaoTexto');
        
        //Inserir no banco
        $filmes = new FilmeModel();
        $filmes->titulo = $request->tituloTexto;
        $filmes->sinopse = $request->sinopseTexto;
        $filmes->anoLancamento = $request->anoLancamentoNum;
        $filmes->duracao = $request->duracaoNum;
        $filmes->classificacao = $request->classificacaoTexto;


        //Executar
        $filmes->save();
        return redirect()->route('filmes.cadastrar');
    }//Fim do cadastrar

    public function consultar(){
        $ids = FilmeModel::all();
        return view('paginas.consultarFilme', compact('ids'));

    }//Fim do consultar

    public function editar($id){
        $dado = FilmeModel::findOrFail($id);
        return view('paginas.editarFilme', compact('dado'));
    }//fim do editar

    public function atualizar(Request $request, $id){
        $filmes = FilmeModel::findOrFail($id);
        
        $filmes->titulo = $request->tituloTexto;
        $filmes->sinopse = $request->sinopseTexto;
        $filmes->anoLancamento = $request->anoLancamentoNum;
        $filmes->duracao = $request->duracaoNum;
        $filmes->classificacao = $request->classificacaoTexto;

    }//fim do atualizar

    public function excluir(Request $request, $id){
        FilmeModel::where('id', $id)->delete($request->all());
        return redirect('/filmes/consultar');
    }//fim do método excluir
}
