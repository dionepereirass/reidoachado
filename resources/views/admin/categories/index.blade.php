@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold m-0">Categorias</h1>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">Nova Categoria</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Slug</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <!-- Loop Categorias Aqui -->
                <tr>
                    <td colspan="4" class="text-center text-muted">Nenhuma categoria cadastrada</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
