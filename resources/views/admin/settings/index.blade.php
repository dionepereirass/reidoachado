@extends('layouts.admin')

@section('content')
<h1 class="mb-4 fw-bold">Configurações Gerais</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="#" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nome do Sistema</label>
                <input type="text" name="app_name" class="form-control" value="Rei do Achado">
            </div>

            <button type="submit" class="btn btn-primary">Salvar Configurações</button>
        </form>
    </div>
</div>
@endsection
