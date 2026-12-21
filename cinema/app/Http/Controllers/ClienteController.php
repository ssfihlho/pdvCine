<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\ClienteModel;

class ClienteController extends Controller
{
    public function index(){
        return view('paginas.index');
    }

    public function telaCadastroCliente(){
        return view('paginas.cadastroCliente');
    }

    //Cadastrar clientes
    public function cadastrar(Request $request){
        $nomeCompleto = $request->input('nomeCompletoTexto');
        $nomeSocial = $request->input('nomeSocialTexto');
        $cpf = $request->input('cpfNum');
        $dataNascimento = $request->input('dataNascimentoTexto');
        $cidade = $request->input('cidadeTexto');
        $estado = $request->input('estadoTexto');
        $telefone = $request->input('telefoneNum');
        $email = $request->input('emailTexto');
        $senha = $request->input('senhaTexto');
        
        //Inserir no banco
        $clientes = new ClienteModel();
        $clientes->nomeCompleto = $request->nomeCompletoTexto;
        $clientes->nomeSocial = $request->nomeSocialTexto;
        $clientes->cpf = $request->cpfNum;
        $clientes->dataNascimento = $request->dataNascimentoTexto;
        $clientes->cidade = $request->cidadeTexto;
        $clientes->estado = $request->estadoTexto;
        $clientes->telefone = $request->telefoneNum;
        $clientes->email = $request->emailTexto;
        $clientes->senha = Hash::make($request->senhaTexto);

        //Executar
        $clientes->save();
        return redirect('/cadastrar');
    }//Fim do cadastrar

    public function consultar(){
        $ids = ClienteModel::all();
        return view('paginas.consultarCliente', compact('ids'));

    }//Fim do consultar

    public function editar($id){
        $dado = ClienteModel::findOrFail($id);
        return view('paginas.editarCliente', compact('dado'));
    }//fim do editar

    public function atualizar(Request $request, $id){
        $cliente = ClienteModel::findOrFail($id);

            $cliente->nomeCompleto = $request->nomeCompletoTexto;
            $cliente->nomeSocial = $request->nomeSocialTexto;
            $cliente->cpf = $request->cpfNum;
            $cliente->dataNascimento = $request->dataNascimentoTexto;
            $cliente->cidade = $request->cidadeTexto;
            $cliente->estado = $request->estadoTexto;
            $cliente->telefone = $request->telefoneNum;
            $cliente->email = $request->emailTexto;

            // Só atualiza e criptografa a senha se o usuário digitar uma nova
            if ($request->filled('senhaTexto')) {
                $cliente->senha = Hash::make($request->senhaTexto);
            }

            $cliente->save();

            return redirect('/consultar');
    }//fim do atualizar

    public function excluir(Request $request, $id){
        ClienteModel::where('id', $id)->delete($request->all());
        return redirect('/consultar');
    }//fim do método excluir


}//Fim da classe 
