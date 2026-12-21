<x-layout titulo="Editar">
    <form action="../atualizar/{{$dado->id}}" method="GET">
        <br><br>
        <label>Código </label>
        <input type="number" name="id" 
        value="{{$dado->id}}" disabled required/>

        <label for="">Nome Completo: </label>
        <input type="text" name="nomeCompletoTexto"  value="{{$dado->nomeCompleto}}" required/><br><br>
        <label for="">Nome Social: </label>
        <input type="text" name="nomeSocialTexto" value="{{$dado->nomeSocial}}" required/><br><br>
        <label for="">CPF: </label>
        <input type="number" name="cpfNum" value="{{$dado->cpf}}" required/><br><br>
        <label for="">Data de Nascimento: </label>
        <input type="date" name="dataNascimentoTexto" value="{{$dado->dataNascimento}}" required/><br><br>
        <label for="">Cidade: </label>
        <input type="text" name="cidadeTexto" value="{{$dado->cidade}}" required/><br><br>
        <label for="">Estado: </label>
        <input type="text" name="estadoTexto" value="{{$dado->estado}}" required/><br><br>
        <label for="">Telefone: </label>
        <input type="tel" name="telefoneNum" value="{{$dado->telefone}}" required/><br><br>
        <label for="">E-mail: </label>
        <input type="email" name="emailTexto" value="{{$dado->email}}" required/><br><br>
        <label for="">Defina sua senha: </label>
        <input type="password" name="senhaTexto" value="{{$dado->senha}}" required/><br><br>
        <br><br>
        <button type="submit">Atualizar</button>
    </form>
    <br><br>
    <button type="button" class="btn-solid theme-primary" data-bs-toggle="dialog" data-bs-target="#exampleDialog">
        Excluir
    </button>

    <dialog class="dialog" id="exampleDialog" aria-labelledby="exampleDialogLabel">
    <div class="dialog-header">
        <h1 class="dialog-title" id="exampleDialogLabel">Excluir</h1>
        <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Close"></button>
    </div>
    <div class="dialog-body">
        <p>Tem certeza que deseja excluir este usuario: {{$dado->nomeCompleto}}?</p>
    </div>
    <div class="dialog-footer">
        <button type="button" class="btn-solid theme-secondary" data-bs-dismiss="dialog">Não</button>
        <a type="button" class="btn-solid theme-primary" href="/excluir/{{$dado->id}}">Sim</a>
    </div>
    </dialog>

    <a href="/consultar">
        <button>Voltar</button>
    </a>
</x-layout>