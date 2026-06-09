@extends('layouts.admin')

@section('content')
<h1 class="mb-4 fw-bold">Integração Telegram</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="#" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Token do Bot</label>
                <input type="text" name="telegram_token" class="form-control" placeholder="123456789:ABCdefGHIjklMNO...">
            </div>

            <div class="mb-3">
                <label class="form-label">ID do Canal</label>
                <input type="text" name="telegram_channel_id" class="form-control" placeholder="@meucanal ou -100...">
            </div>

            <button type="submit" class="btn btn-primary">Salvar Telegram</button>
        </form>
    </div>
</div>
@endsection
