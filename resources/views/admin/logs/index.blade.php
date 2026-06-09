@extends('layouts.admin')

@section('content')
<h1 class="mb-4 fw-bold">Logs do Sistema</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-sm">
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Ação</th>
                    <th>Descrição</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="4" class="text-center text-muted">Nenhum log registrado.</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
