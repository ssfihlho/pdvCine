<x-layout titulo="Página Inicial">
    <h3>Bem-Vindo!!!</h3><br><br>

    <h4>Clientes</h4>
    <a href="{{ route('clientes.cadastrar') }}">
        <button type="button">Cadastrar Clientes</button>
    </a><br><br>
    <a href="{{ route('clientes.consultar') }}">
        <button type="button">Consultar Clientes</button>
    </a><br><br>

    <hr><br>

    <h4>Filmes</h4>
    <a href="{{ route('filmes.cadastrar') }}">
        <button type="button">Cadastrar Filmes</button>
    </a><br><br>
    <a href="{{ route('filmes.consultar') }}">
        <button type="button">Consultar Filmes</button>
    </a>

    <h4>Sessões</h4>
    <a href="{{ route('sessoes.cadastrar') }}">
        <button type="button">Cadastrar Sessões</button>
    </a><br><br>
    <a href="{{ route('sessoes.consultar') }}">
        <button type="button">Consultar Sessões</button>
    </a>

    </x-layout>
