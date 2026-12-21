<x-layout titulo="Cadastrar Cliente">
    <form action="/cadastrar/salvar" method="POST">
        @csrf
        <label for="">Nome Completo: </label>
        <input type="text" name="nomeCompletoTexto"/><br><br>
        <label for="">Nome Social: </label>
        <input type="text" name="nomeSocialTexto"/><br><br>
        <label for="">CPF: </label>
        <input type="number" name="cpfNum"/><br><br>
        <label for="">Data de Nascimento: </label>
        <input type="date" name="dataNascimentoTexto"/><br><br>
        <label for="">Cidade: </label>
        <input type="text" name="cidadeTexto"/><br><br>
        <label for="">Estado: </label>
        <input type="text" name="estadoTexto"/><br><br>
        <label for="">Telefone: </label>
        <input type="tel" name="telefoneNum"/><br><br>
        <label for="">E-mail: </label>
        <input type="email" name="emailTexto"/><br><br>
        <label for="">Defina sua senha: </label>
        <input type="password" name="senhaTexto"/><br><br>

        <button type="submit">Salvar</button>

    </form>
    <a href="/"><button>Voltar</button></a>


</x-layout>