<x-layout titulo="Cadastrar Filmes">
    <form action="{{ route('filmes.salvar') }}" method="POST">
        @csrf
        <label for="">Título: </label>
        <input type="text" name="tituloTexto"/><br><br>
        <label for="">Sinopse: </label>
        <input type="text" name="sinopseTexto"/><br><br>
        <label for="">Ano de Lançamento: </label>
        <input type="date" name="anoLancamentoNum"/><br><br>
        <label for="">Duração: </label>
        <input type="number" name="duracaoNum"/><br><br>
        <label for="">Classificação: </label>
        <input type="text" name="classificacaoTexto"/><br><br>


        <button type="submit">Salvar</button>

    </form>
    <a href="/"><button>Voltar</button></a>


</x-layout>