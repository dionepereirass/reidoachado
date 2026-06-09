@extends('layouts.admin')

@section('content')
<h1 class="mb-4 fw-bold">Novo Produto</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Título</label>
                <input type="text" name="titulo" class="form-control" required>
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

            <div class="mb-3">
                <label class="form-label">Link Original</label>
                <input type="url" name="link_original" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Link Afiliado</label>
                <input type="url" name="link_afiliado" class="form-control">
            </div>

            <button type="submit" class="btn btn-success">Salvar Produto</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection
