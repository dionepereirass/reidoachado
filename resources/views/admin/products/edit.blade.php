@extends('layouts.admin')

@section('content')
<h1 class="mb-4 fw-bold">Editar Produto</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('admin.products.update', 1) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Título</label>
                <input type="text" name="titulo" class="form-control" value="Exemplo de Produto" required>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Preço Original</label>
                    <input type="number" step="0.01" name="preco_original" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Preço Promocional</label>
                    <input type="number" step="0.01" name="preco_promocional" class="form-control">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Atualizar Produto</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection
