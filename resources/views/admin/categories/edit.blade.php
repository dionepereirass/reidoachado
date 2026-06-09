@extends('layouts.admin')

@section('content')
<h1 class="mb-4 fw-bold">Editar Categoria</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('admin.categories.update', 1) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nome da Categoria</label>
                <input type="text" name="name" class="form-control" value="Exemplo de Categoria" required>
            </div>

            <button type="submit" class="btn btn-primary">Atualizar Categoria</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection
