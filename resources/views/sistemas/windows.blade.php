@extends('layouts.app')
@section('titulo','Descargar Windows')
@section('contenido')
<h1>Cómo descargar Windows</h1>
<img class="imagen lado" src="{{ asset('imagenes/windows.svg') }}" alt="Windows">
<p>Microsoft ofrece gratis la imagen de instalación (archivo ISO) de Windows. Descárgala siempre del sitio oficial para evitar versiones modificadas con virus.</p>
<div class="limpiar"></div>
@include('partials.ficha',['tiempo'=>'30 a 60 minutos de descarga','nivel'=>'Fácil','costo'=>'La descarga es gratuita','herramientas'=>'USB de 8 GB y conexión estable'])

<h2>Paso a paso</h2>
<ol>
<li>Entra a <strong>microsoft.com</strong> y busca la sección de descarga de Windows 11.</li>
<li>Baja hasta <em>Descargar imagen de disco ISO</em>.</li>
<li>Elige Windows 11 y pulsa Descargar.</li>
<li>Selecciona el idioma Español y confirma.</li>
<li>Descarga el archivo de unos 6 GB y guárdalo en una carpeta fácil de encontrar.</li>
</ol>

<h2>Requisitos de Windows 11</h2>
<table>
<thead><tr><th>Componente</th><th>Mínimo</th></tr></thead>
<tbody>
<tr><td>Procesador</td><td>64 bits, 2 núcleos, 1 GHz</td></tr>
<tr><td>RAM</td><td>4 GB</td></tr>
<tr><td>Almacenamiento</td><td>64 GB</td></tr>
<tr><td>Seguridad</td><td>TPM 2.0 y arranque seguro</td></tr>
</tbody>
</table>

<div class="alerta"><strong>Sobre Windows 10:</strong> Microsoft terminó su soporte con actualizaciones gratuitas de seguridad el 14 de octubre de 2025. Si tu equipo cumple los requisitos, instala Windows 11.</div>

<h2>Dudas frecuentes</h2>
<details><summary>¿Necesito una licencia?</summary><p>Puedes instalar Windows sin clave, pero sin activar tiene limitaciones, como la personalización. Para activarlo necesitas una licencia legal.</p></details>
<details><summary>¿Cómo sé que el archivo es original?</summary><p>Descárgalo del sitio oficial. Microsoft publica el código SHA256 para que lo compares con el de tu archivo.</p></details>
<details><summary>Mi equipo no cumple los requisitos. ¿Qué hago?</summary><p>Prueba una distribución ligera de <a href="{{ route('linux') }}">Linux</a>.</p></details>
<p>Siguiente: <a href="{{ route('usbbooteable') }}">crear la USB booteable</a>.</p>
@endsection