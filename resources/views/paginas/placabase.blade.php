@extends('layouts.app')
@section('titulo','Mapa de la placa base')
@section('contenido')
<h1>Conoce la placa base</h1>
<img class="imagen" src="{{ asset('imagenes/placabase.svg') }}" alt="Mapa de la placa base">
<p>La placa base (tarjeta madre) conecta todas las piezas. Antes de reparar, aprende dónde está cada una. Es un esquema simplificado: tu modelo puede tener las piezas en otro lugar.</p>
<table>
<thead><tr><th>Pieza</th><th>Cómo reconocerla</th><th>Qué se cambia aquí</th><th>Guía</th></tr></thead>
<tbody>
<tr><td>Socket del procesador</td><td>Cuadro metálico con palanca, bajo el disipador</td><td>El procesador</td><td><a href="{{ route('procesador') }}">Cambio de procesador</a></td></tr>
<tr><td>Ranuras de RAM</td><td>Franjas largas con pestañas en los extremos</td><td>Módulos de memoria</td><td><a href="{{ route('ram') }}">Cambio de RAM</a></td></tr>
<tr><td>Puertos SATA</td><td>Conectores pequeños en forma de L</td><td>Discos HDD y SSD de 2.5 pulgadas</td><td><a href="{{ route('discoduro') }}">Cambio de disco</a></td></tr>
<tr><td>Ranura M.2</td><td>Ranura corta con un tornillo pequeño al final</td><td>SSD M.2</td><td><a href="{{ route('discoduro') }}">Cambio de disco</a></td></tr>
<tr><td>Conector de 24 pines</td><td>El conector más ancho, junto a la RAM</td><td>Cable de la fuente</td><td><a href="{{ route('fuente') }}">Fuente de poder</a></td></tr>
<tr><td>Ranuras PCIe</td><td>Ranuras largas en la parte baja</td><td>Tarjeta de video, red o sonido</td><td><a href="{{ route('repuestos') }}">Repuestos</a></td></tr>
</tbody>
</table>
<div class="consejo"><strong>Truco profesional:</strong> antes de desconectar cualquier cosa, toma una foto con tu celular. Después te sirve de referencia para volver a conectar todo.</div>
@endsection