@extends('layouts.admin')

@section('content')
<h1 class="mb-4 fw-bold">Inteligência Artificial (OpenAI)</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="#" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">API KEY</label>
                <input type="text" name="openai_key" class="form-control" placeholder="sk-...">
            </div>

            <div class="mb-3">
                <label class="form-label">Modelo Padrão</label>
                <select class="form-select" name="openai_model">
                    <option value="gpt-4o">GPT-4o</option>
                    <option value="gpt-4">GPT-4</option>
                    <option value="gpt-3.5-turbo">GPT-3.5 Turbo</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Salvar IA</button>
        </form>
    </div>
</div>
@endsection
