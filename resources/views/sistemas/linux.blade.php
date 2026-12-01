@extends('layouts.app')
@section('titulo','Descargar Linux')
@section('contenido')
<h1>Cómo descargar Linux</h1>
<img class="imagen lado" src="{{ asset('imagenes/linux.png') }}" alt="Linux">
<p>Linux es gratuito, seguro y muy ligero. Es ideal para darle una segunda vida a una computadora vieja. Existen muchas versiones llamadas <strong>distribuciones</strong>.</p>
<div class="limpiar"></div>

<h2>Qué distribución elegir</h2>
<table>
<thead><tr><th>Distribución</th><th>Ideal para</th><th>RAM recomendada</th><th>Sitio</th></tr></thead>
<tbody>
<tr><td>Linux Mint</td><td>Principiantes, parecida a Windows</td><td>4 GB</td><td>linuxmint.com</td></tr>
<tr><td>Ubuntu</td><td>Uso general, mucha ayuda en internet</td><td>4 GB</td><td>ubuntu.com</td></tr>
<tr><td>Debian</td><td>Estabilidad, servidores</td><td>2 GB</td><td>debian.org</td></tr>
<tr><td>Fedora</td><td>Programas y tecnologías nuevas</td><td>4 GB</td><td>fedoraproject.org</td></tr>
</tbody>
</table>

<h2>Paso a paso</h2>
<ol>
<li>Entra al sitio oficial de la distribución que elegiste.</li>
<li>Abre la sección <em>Download</em> o <em>Descargas</em>.</li>
<li>Elige la versión LTS o estable.</li>
<li>Descarga el archivo ISO.</li>
<li>Compara el código SHA256 publicado con el de tu archivo para confirmar que no está dañado.</li>
</ol>
<div class="consejo">Antes de instalarlo, puedes <strong>probarlo sin borrar nada</strong>: arranca desde la USB y elige la opción de probar.</div>

<h2>Dudas frecuentes</h2>
<details><summary>¿Puedo usar mis programas de Windows?</summary><p>Muchos tienen versión para Linux. Otros tienen alternativas gratuitas como LibreOffice y GIMP.</p></details>
<details><summary>¿Puedo tener Windows y Linux juntos?</summary><p>Sí, con doble arranque. Primero respalda tus datos.</p></details>
<p>Siguiente: <a href="{{ route('usbbooteable') }}">crear la USB booteable</a>.</p>
@endsection