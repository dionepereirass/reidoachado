@extends('layouts.admin')

@section('content')
<h1 class="mb-4 fw-bold">Publicações Agendadas</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Hora</th>
                    <th>Produto</th>
                    <th>Canal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="5" class="text-center text-muted">Nenhuma publicação agendada.</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
