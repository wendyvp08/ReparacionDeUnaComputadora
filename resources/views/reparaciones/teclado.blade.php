
@extends('layouts.app')

@section('titulo','Teclado')

@section('contenido')

<h1>Cambio de teclado de laptop</h1>

<img class="imagen lado" src="{{ asset('imagenes/laptop.svg') }}" alt="Teclado de una computadora portátil">

<p>
    El teclado es un dispositivo de entrada que permite introducir
    letras, números, símbolos y comandos en una computadora.
    Está conectado a la tarjeta madre mediante un cable flexible
    que transmite las señales de las teclas al sistema.
</p>

<p>
    Cuando presenta teclas que no funcionan, daños físicos o problemas
    de conexión, puede ser necesario realizar una revisión y,
    dependiendo del diagnóstico, reemplazarlo.
</p>

<div class="limpiar"></div>

@include('partials.ficha',[
    'tiempo'=>'Depende del modelo',
    'nivel'=>'Intermedio',
    'costo'=>'Depende del teclado',
    'herramientas'=>'Manual del fabricante y teclado compatible'
])

<h2>1. Funciones del teclado</h2>

<ul>
    <li>Introducir letras, números y símbolos.</li>
    <li>Escribir documentos y mensajes.</li>
    <li>Ejecutar comandos mediante combinaciones de teclas.</li>
    <li>Controlar algunas funciones del sistema operativo.</li>
    <li>Facilitar la navegación entre programas y ventanas.</li>
</ul>

<h2>2. Tipos de teclados para laptop</h2>

<h3>Teclado de membrana</h3>
<p>
    Utiliza capas flexibles y contactos eléctricos para registrar
    las pulsaciones. Es común en computadoras portátiles.
</p>

<h3>Teclado tipo tijera</h3>
<p>
    Utiliza un mecanismo de soporte debajo de las teclas que
    proporciona estabilidad y una pulsación más uniforme.
</p>

<h3>Teclado retroiluminado</h3>
<p>
    Incorpora iluminación debajo de las teclas para facilitar
    su identificación en ambientes con poca luz.
</p>

<h3>Teclado integrado</h3>
<p>
    Forma parte de la estructura de la laptop y puede requerir
    un desmontaje especializado para sustituirlo.
</p>

<h2>3. Señales de un teclado dañado</h2>

<ul>
    <li>Algunas teclas no responden.</li>
    <li>Se escriben caracteres diferentes a los seleccionados.</li>
    <li>Varias teclas funcionan de manera intermitente.</li>
    <li>Existen teclas rotas o desprendidas.</li>
    <li>El teclado presenta daños por derrames de líquidos.</li>
    <li>El equipo no reconoce el teclado correctamente.</li>
</ul>

<h2>4. Diagnóstico antes del reemplazo</h2>

<p>
    Antes de comprar otro teclado, es importante identificar
    si el problema se encuentra en el dispositivo, su conexión
    o la configuración del sistema.
</p>

<ol>
    <li>Revisa si las teclas presentan daños físicos.</li>
    <li>Comprueba si el problema ocurre con varias teclas o solamente una.</li>
    <li>Verifica la distribución del idioma del teclado en el sistema.</li>
    <li>Comprueba la configuración de accesibilidad, como las teclas especiales.</li>
    <li>Realiza una prueba con un teclado externo compatible.</li>
</ol>

<div class="consejo">
    <strong>Importante:</strong> Si un teclado externo funciona
    correctamente, puede existir un problema en el teclado integrado
    o su conexión. Sin embargo, es necesario realizar más pruebas
    para confirmar la causa.
</div>

<h2>5. Compatibilidad del teclado</h2>

<p>
    No todos los teclados de laptop son iguales. Antes de comprar
    un reemplazo, revisa las siguientes características:
</p>

<table>
    <thead>
        <tr>
            <th>Característica</th>
            <th>Qué comprobar</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Modelo</td>
            <td>Marca y modelo exacto de la laptop.</td>
        </tr>
        <tr>
            <td>Distribución</td>
            <td>Español, latinoamericano, español de España u otra.</td>
        </tr>
        <tr>
            <td>Conector</td>
            <td>Tipo y características del cable flexible.</td>
        </tr>
        <tr>
            <td>Diseño</td>
            <td>Forma, dimensiones y distribución de teclas.</td>
        </tr>
        <tr>
            <td>Retroiluminación</td>
            <td>Compatibilidad con la iluminación del equipo.</td>
        </tr>
        <tr>
            <td>Número de parte</td>
            <td>Referencia del teclado original o indicada por el fabricante.</td>
        </tr>
    </tbody>
</table>

<h2>6. Herramientas y materiales</h2>

<ul>
    <li>Destornilladores de precisión adecuados.</li>
    <li>Herramientas plásticas de apertura.</li>
    <li>Paño limpio y seco.</li>
    <li>Manual de servicio del fabricante.</li>
    <li>Teclado de reemplazo compatible.</li>
</ul>

<h2>7. Procedimiento general de reemplazo</h2>

<p>
    El diseño de cada laptop es diferente. Algunos modelos permiten
    reemplazar el teclado desde la parte superior, mientras que
    otros requieren desmontar componentes internos.
</p>

<ol>
    <li>Identifica el modelo exacto de la computadora.</li>
    <li>Consulta el manual de servicio del fabricante.</li>
    <li>Apaga el equipo y desconecta el cargador.</li>
    <li>Comprueba el procedimiento indicado para desconectar la batería.</li>
    <li>Verifica que el teclado nuevo sea compatible.</li>
    <li>Solicita a una persona capacitada realizar el desmontaje y la desconexión del cable flexible.</li>
    <li>Comprueba que todas las teclas funcionen correctamente después de la instalación.</li>
</ol>

<div class="consejo">
    <strong>Precaución:</strong> El cable flexible y su seguro de conexión
    son delicados. No tires del cable ni fuerces los mecanismos.
    Si el teclado está integrado en la carcasa, es recomendable
    que el reemplazo lo realice un técnico especializado.
</div>

<h2>8. Prueba de funcionamiento</h2>

<p>
    Después de instalar un teclado compatible, comprueba:
</p>

<ul>
    <li>Que todas las letras y números respondan.</li>
    <li>Que las teclas de función trabajen correctamente.</li>
    <li>Que las flechas y teclas de navegación funcionen.</li>
    <li>Que el teclado numérico responda cuando esté disponible.</li>
    <li>Que la distribución del idioma sea correcta.</li>
    <li>Que la retroiluminación funcione si el modelo la incluye.</li>
</ul>

<p>
    Puedes utilizar el Bloc de notas de Windows para comprobar
    la escritura de letras, números y símbolos.
</p>

<h2>9. Problemas después del cambio</h2>

<table>
    <thead>
        <tr>
            <th>Problema</th>
            <th>Posible causa</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>No responde ninguna tecla</td>
            <td>Problema de conexión o incompatibilidad.</td>
        </tr>
        <tr>
            <td>Algunas teclas no funcionan</td>
            <td>Defecto del teclado o problema de conexión.</td>
        </tr>
        <tr>
            <td>Escribe símbolos diferentes</td>
            <td>Distribución de idioma incorrecta.</td>
        </tr>
        <tr>
            <td>No funciona la iluminación</td>
            <td>Modelo sin retroiluminación o incompatibilidad.</td>
        </tr>
        <tr>
            <td>Teclas demasiado duras</td>
            <td>Problema mecánico o instalación incorrecta.</td>
        </tr>
    </tbody>
</table>

<h2>10. Mantenimiento preventivo</h2>

<ul>
    <li>Limpia el teclado periódicamente.</li>
    <li>Evita comer o beber cerca de la laptop.</li>
    <li>No presiones las teclas con demasiada fuerza.</li>
    <li>Utiliza un paño adecuado para retirar la suciedad.</li>
    <li>No apliques líquidos directamente sobre las teclas.</li>
    <li>Evita retirar teclas sin conocer su mecanismo de sujeción.</li>
</ul>

<h2>Conclusión</h2>

<p>
    El teclado es un componente esencial para introducir información
    y controlar una computadora portátil. Antes de reemplazarlo,
    es importante realizar un diagnóstico y comprobar la compatibilidad
    del repuesto. Una instalación adecuada y un mantenimiento
    periódico ayudan a prolongar su vida útil.
</p>

<h2>Temas relacionados</h2>

<ul>
    <li><a href="{{ route('seguridad') }}">Medidas de seguridad</a></li>
    <li><a href="{{ route('repuestos') }}">Repuestos de computadora</a></li>
    <li><a href="{{ route('mantenimiento') }}">Mantenimiento preventivo</a></li>
    <li><a href="{{ route('limpiezaexterna') }}">Limpieza externa</a></li>
</ul>

@endsection
