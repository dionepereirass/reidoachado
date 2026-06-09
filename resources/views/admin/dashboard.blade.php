@extends('layouts.admin')

@section('content')
<h1 class="mt-4 mb-4 fw-bold">Dashboard</h1>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary shadow-sm h-100">
            <div class="card-body">
                <h5 class="card-title">Total de Produtos</h5>
                <p class="card-text fs-2 fw-bold">120</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success shadow-sm h-100">
            <div class="card-body">
                <h5 class="card-title">Aprovados</h5>
                <p class="card-text fs-2 fw-bold">95</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info shadow-sm h-100">
            <div class="card-body">
                <h5 class="card-title">Publicados</h5>
                <p class="card-text fs-2 fw-bold">80</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-dark bg-warning shadow-sm h-100">
            <div class="card-body">
                <h5 class="card-title">Pendentes</h5>
                <p class="card-text fs-2 fw-bold">25</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">Ofertas do Dia</div>
            <div class="card-body">
                <!-- Espaço para Gráficos / Listas -->
                <p class="text-muted">Nenhuma oferta destacada ainda.</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">Últimas Publicações</div>
            <div class="card-body">
                <p class="text-muted">Nenhuma publicação recente.</p>
            </div>
        </div>
    </div>
</div>
@endsection
