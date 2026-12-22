<x-layout titulo="Cadastrar Sessões">
    <form action="{{ route('sessoes.salvar') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="filmeId" class="form-label">Selecione o Filme</label>
            <select name="filmeId" id="filmeId" class="form-select" required>
                <option value="" selected disabled>Escolha um filme...</option>
                
                    @foreach($filmes as $filme)
                        <option value="{{ $filme->id }}">
                            {{ $filme->titulo }}
                        </option>
                    @endforeach
            </select>
        </div>
        <label for="">Sala: </label>
        <input type="text" name="salaTexto"/><br><br>
        <label for="">Data: </label>
        <input type="date" name="dataSessao"/><br><br>
        <label for="">Horario: </label>
        <input type="time" name="horarioSessao"/><br><br>
        <label for="">Valor do Ingresso: </label>
        <input type="number" name="valorIngressoNum"/><br><br>
        <label for="">Tipo de Exibição: </label>
        <input type="text" name="tipoExibicaoTexto"/><br><br>
        <label for="">Idioma: </label>
        <input type="text" name="idiomaTexto"/><br><br>
        <label for="">Status do Filme: </label>
        <input type="text" name="statusTexto"/><br><br>


        <button type="submit">Salvar</button>

    </form>
    <a href="/"><button>Voltar</button></a>


</x-layout>