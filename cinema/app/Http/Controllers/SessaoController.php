<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SessaoModel;
use App\Models\FilmeModel;


class SessaoController extends Controller
{
    public function index(){
        return view('paginas.index');
    }

    public function telaCadastroSessao(){
        $filmes = FilmeModel::all();
        return view('paginas.cadastroSessao', compact('filmes'));
    }

    //Cadastrar filmes
    public function cadastrar(Request $request){
        $sessoes = new SessaoModel();
        $sessoes->filme_id       = $request->filmeId;
        $sessoes->sala           = $request->salaTexto;
        $sessoes->data           = $request->dataSessao;
        $sessoes->horario        = $request->horarioSessao;
        $sessoes->valor_ingresso = $request->valorIngressoNum;
        $sessoes->tipo_exibicao  = $request->tipoExibicaoTexto;
        $sessoes->idioma         = $request->idiomaTexto;
        $sessoes->status         = $request->statusTexto ?? 'ativa';
        
        //Executar
        $sessoes->save();
        return redirect()->route('sessoes.cadastrar');
    }//Fim do cadastrar

    public function consultar(){
        $ids = SessaoModel::all();
        return view('paginas.consultarSessao', compact('ids'));

    }//Fim do consultar

    public function editar($id){
        $dado   = SessaoModel::findOrFail($id);
        $filmes = FilmeModel::all();
        return view('paginas.editarSessao', compact('dado', 'filmes'));
    }//fim do editar

    public function atualizar(Request $request, $id){
        $sessoes = SessaoModel::findOrFail($id);
        
        $sessoes->filme_id       = $request->filmeId;
        $sessoes->sala           = $request->salaTexto;
        $sessoes->data           = $request->dataSessao;
        $sessoes->horario        = $request->horarioSessao;
        $sessoes->valor_ingresso = $request->valorIngressoNum;
        $sessoes->tipo_exibicao  = $request->tipoExibicaoTexto;
        $sessoes->idioma         = $request->idiomaTexto;
        $sessoes->status         = $request->statusTexto ?? 'ativa';
        
        $sessao->save(); // Não esqueça do save() aqui para salvar a alteração!
        return redirect()->route('sessoes.consultar');

    }//fim do atualizar

    public function excluir(Request $request, $id){
        SessaoModel::where('id', $id)->delete($request->all());
        return redirect('/sessoes/consultar');
    }//fim do método excluir
}
