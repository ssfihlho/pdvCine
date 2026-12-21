<x-layout titulo="Consultar Clientes">
    @csrf
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th scope="col">Código</th>
                    <th scope="col">Nome Completo</th>
                    <th scope="col">Nome Social</th>
                    <th scope="col">CPF</th>
                    <th scope="col">Data de Nascimento</th>
                    <th scope="col">Cidade</th>
                    <th scope="col">Estado</th>
                    <th scope="col">Telefone</th>
                    <th scope="col">Email</th>
                    <th scope="col">Editar</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ids as $id)
                    <tr>
                        <th scope="row">{{$id->id}}</th>
                        <th scope="row">{{$id->nomeCompleto}}</th>
                        <th scope="row">{{$id->nomeSocial}}</th>
                        <th scope="row">{{$id->cpf}}</th>
                        <th scope="row">{{$id->dataNascimento}}</th>
                        <th scope="row">{{$id->cidade}}</th>
                        <th scope="row">{{$id->estado}}</th>
                        <th scope="row">{{$id->telefone}}</th>
                        <th scope="row">{{$id->email}}</th>
                        <th scope="row">                        
                            <a href="/editar/{{$id->id}}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil" viewBox="0 0 16 16">
                                    <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325"/>
                                </svg>
                        </th>

                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <a href="/"><button>Voltar</button></a>
</x-layout>