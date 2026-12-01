@extends('layouts.app')
@section('titulo','USB booteable')
@section('contenido')
<h1>Crear una USB booteable</h1>
<img class="imagen lado" src="{{ asset('imagenes/usb.svg') }}" alt="Memoria USB">
<p>Una USB booteable es una memoria que contiene el instalador del sistema y permite arrancar el equipo desde ella.</p>
<div class="limpiar"></div>
<div class="peligro"><strong>Se borrará todo el contenido de la memoria.</strong> Copia antes lo que necesites guardar.</div>

<h2>Con Rufus (Windows)</h2>
<ol>
<li>Descarga Rufus desde su sitio oficial, rufus.ie.</li>
<li>Conecta una USB de 8 GB o más.</li>
<li>En Rufus, pulsa <em>Seleccionar</em> y elige tu archivo ISO.</li>
<li>Deja el esquema de partición en GPT para equipos modernos, o MBR para equipos antiguos.</li>
<li>Pulsa <em>Empezar</em> y espera a que termine.</li>
</ol>

<h2>Cuál esquema elegir</h2>
<table>
<thead><tr><th>Esquema</th><th>Cuándo usarlo</th></tr></thead>
<tbody>
<tr><td>GPT con UEFI</td><td>Equipos fabricados después de 2012 aproximadamente</td></tr>
<tr><td>MBR con BIOS</td><td>Equipos antiguos</td></tr>
</tbody>
</table>

<div class="consejo"><strong>Otra opción:</strong> Ventoy permite guardar varias ISO en la misma USB y elegir cuál arrancar. Es muy útil si instalas con frecuencia.</div>
<p>Siguiente: <a href="{{ route('bios') }}">entrar a la BIOS</a> y luego <a href="{{ route('instalarwindows') }}">instalar Windows</a> o <a href="{{ route('instalarlinux') }}">instalar Linux</a>.</p>
@endsection