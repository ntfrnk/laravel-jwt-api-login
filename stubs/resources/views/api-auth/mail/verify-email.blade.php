@extends('api-auth.mail.layout')


@section('content')

    <h1>Verificá tu correo</h1>

    <p>
        Hola <strong>{{ $name ?? '' }}</strong>,
    </p>

    <p>
        Para confirmar tu dirección de correo electrónico,
        ingresá el siguiente código:
    </p>

    <div class="highlight">
        <div class="highlight-code">
            {{ $code ?? '658213' }}
        </div>
    </div>

    <p>
        Ingresá este código en la aplicación para completar
        la verificación.
    </p>

    <p class="text-muted">
        Si no solicitaste este código, podés ignorar este mensaje.
    </p>

@endsection
