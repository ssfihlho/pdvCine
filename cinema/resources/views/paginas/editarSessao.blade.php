<x-layout titulo="Editar">
    <form action="/sessoes/atualizar/{{$dado->id}}" method="GET">
        <br><br>
        <label>Código </label>
        <input type="number" name="id" 
        value="{{$dado->id}}" disabled required/>

        <div class="mb-3">
        <label for="filmeId" class="form-label">Selecione o Filme</label>
            <select name="filmeId" id="filmeId" class="form-select"  required>
                <option value="" selected disabled>Escolha um filme...</option>        
                    @foreach($filmes as $filme)
                        <option value="{{ $filme->id }}">
                            {{ $filme->titulo }}
                        </option>
                    @endforeach
            </select>
        </div>
        <label for="">Sala: </label>
        <input type="text" name="salaTexto" value="{{$dado->sala}}" required/><br><br>
        <label for="">Data: </label>
        <input type="date" name="dataSessao" value="{{$dado->data}}" required/><br><br>
        <label for="">Horario: </label>
        <input type="time" name="horarioSessao" value="{{$dado->horario}}" required/><br><br>
        <label for="">Valor do Ingresso: </label>
        <input type="number" name="valorIngressoNum" value="{{$dado->valor_ingresso}}" required/><br><br>
        <label for="">Tipo de Exibição: </label>
        <input type="text" name="tipoExibicaoTexto" value="{{$dado->tipo_exibicao}}" required/><br><br>
        <label for="">Idioma: </label>
        <input type="text" name="idiomaTexto" value="{{$dado->idioma}}" required/><br><br>
        <label for="">Status da Sessão: </label>
        <input type="text" name="statusTexto" value="{{$dado->status}}" required/><br><br>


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
        <p>Tem certeza que deseja excluir esta sessão: {{$dado->id}}?</p>
    </div>
    <div class="dialog-footer">
        <button type="button" class="btn-solid theme-secondary" data-bs-dismiss="dialog">Não</button>
        <a type="button" class="btn-solid theme-primary" href="/sessoes/excluir/{{$dado->id}}">Sim</a>
    </div>
    </dialog>

    <a href="/sessoes/consultar">
        <button>Voltar</button>
    </a>
</x-layout>