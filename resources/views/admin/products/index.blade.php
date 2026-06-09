@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold m-0">Produtos</h1>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Novo Produto</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Preço Original</th>
                    <th>Preço Promo</th>
                    <th>Desconto</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <!-- Loop Produtos Aqui -->
                <tr>
                    <td colspan="7" class="text-center text-muted">Nenhum produto cadastrado</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
