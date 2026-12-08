@extends('api-auth.mail.layout')


@section('content')

    <h1>Recupera tu acceso</h1>

    <p>
        Hola <strong>{{ $name ?? '' }}</strong>,
    </p>

    <p>
        Para recuperar tu acceso a {{ config('app.name') }}, ingresá el siguiente código en la app:
    </p>

    <div class="highlight">
        <div class="highlight-code">
            {{ $code ?? '658213' }}
        </div>
    </div>

    <p class="text-muted">
        Si no solicitaste este código, podés ignorar este mensaje.
    </p>

@endsection
