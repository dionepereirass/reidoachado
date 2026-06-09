@extends('layouts.admin')

@section('content')
<h1 class="mb-4 fw-bold">Gerenciamento de Usuários</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Nível</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="4" class="text-center text-muted">Acesso restrito ou nenhum usuário encontrado.</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
