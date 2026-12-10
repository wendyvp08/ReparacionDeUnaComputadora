@extends('layouts.app')

@section('titulo', 'Gracias por tu consulta')

@section('contenido')
    <div class="hero">
        <h1>¡Gracias por tu consulta!</h1>

        <p>Recibimos tu mensaje y te responderemos pronto.</p>

        <a class="boton" href="{{ route('inicio') }}">Ir al inicio</a>
    </div>
@endsection
