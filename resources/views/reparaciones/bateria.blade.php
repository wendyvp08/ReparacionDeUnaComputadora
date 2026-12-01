
@extends('layouts.app')

@section('titulo','Batería')

@section('contenido')

<h1>Cambio de batería de laptop</h1>

<img class="imagen lado" src="{{ asset('imagenes/laptop.svg') }}" alt="Batería de una computadora portátil">

<p>
    La batería es el componente encargado de almacenar energía
    eléctrica para permitir que una laptop funcione sin estar
    conectada directamente al cargador. Con el paso del tiempo,
    su capacidad disminuye debido a los ciclos de carga y descarga,
    la temperatura y el uso diario.
</p>

<div class="limpiar"></div>

@include('partials.ficha',[
    'tiempo'=>'Depende del modelo',
    'nivel'=>'Intermedio',
    'costo'=>'Depende de la batería',
    'herramientas'=>'Manual del fabricante y batería compatible'
])

<h2>1. ¿Cuál es la función de la batería?</h2>

<ul>
    <li>Almacenar energía eléctrica.</li>
    <li>Permitir el uso de la laptop sin conexión al cargador.</li>
    <li>Proporcionar energía durante los desplazamientos.</li>
    <li>Evitar que el equipo se apague inmediatamente al desconectar el cargador.</li>
</ul>

<h2>2. Tipos de baterías</h2>

<h3>Ion de litio (Li-ion)</h3>
<p>
    Es una tecnología utilizada en numerosas laptops.
    Ofrece buena capacidad de almacenamiento y puede recargarse
    varias veces.
</p>

<h3>Polímero de litio (Li-Po)</h3>
<p>
    Utiliza una estructura diferente que permite fabricar baterías
    delgadas y adaptables a distintos diseños de computadoras portátiles.
</p>

<h2>3. Señales de que necesita reemplazo</h2>

<ul>
    <li>La batería dura mucho menos que antes.</li>
    <li>La laptop se apaga aunque indique que todavía tiene carga.</li>
    <li>El sistema muestra un aviso de batería deteriorada.</li>
    <li>La batería no carga correctamente.</li>
    <li>El equipo solamente funciona conectado al cargador.</li>
</ul>

<h2>4. ¿Cómo comprobar su estado?</h2>

<p>
    En Windows se puede generar un informe de batería para consultar
    información sobre su capacidad y desgaste.
</p>

<ol>
    <li>Abre el símbolo del sistema.</li>
    <li>Escribe el siguiente comando:</li>
</ol>

<pre><code>powercfg /batteryreport</code></pre>

<p>
    Windows generará un informe que permite comparar la capacidad
    de diseño con la capacidad de carga completa actual.
</p>

<h2>5. Compatibilidad de la batería</h2>

<p>
    Antes de comprar una batería de reemplazo, es necesario comprobar
    que sea compatible con el modelo exacto de la laptop.
</p>

<ul>
    <li>Marca y modelo de la computadora.</li>
    <li>Número de parte de la batería original.</li>
    <li>Voltaje especificado por el fabricante.</li>
    <li>Capacidad y características eléctricas.</li>
    <li>Forma, dimensiones y tipo de conexión.</li>
</ul>

<div class="consejo">
    <strong>Importante:</strong> No todas las baterías de una misma
    marca son compatibles entre sí. No elijas una solamente porque
    tiene una apariencia similar.
</div>

<h2>6. Procedimiento de reemplazo</h2>

<p>
    El procedimiento depende del diseño de cada laptop. Algunos
    modelos tienen batería extraíble y otros requieren desmontaje
    técnico.
</p>

<ol>
    <li>Consulta el manual de mantenimiento del fabricante.</li>
    <li>Apaga completamente la laptop y desconecta el cargador.</li>
    <li>Comprueba si el modelo cuenta con batería externa extraíble.</li>
    <li>Si es extraíble, sigue las instrucciones específicas del fabricante.</li>
    <li>Comprueba que la batería nueva corresponda al modelo exacto.</li>
    <li>Solicita ayuda técnica si es necesario abrir el equipo o desconectar componentes internos.</li>
    <li>Comprueba el reconocimiento y funcionamiento de la batería instalada.</li>
</ol>

<div class="consejo">
    <strong>Precaución:</strong> Las baterías internas pueden requerir
    desmontaje especializado. No fuerces tapas, conectores ni piezas
    para intentar retirarlas.
</div>

<h2>7. Cuidados de seguridad</h2>

<ul>
    <li>No golpees, perfores ni dobles la batería.</li>
    <li>No utilices baterías con daños visibles.</li>
    <li>No expongas la batería a temperaturas elevadas.</li>
    <li>Utiliza un cargador compatible con el equipo.</li>
    <li>No intentes reparar las celdas internas.</li>
    <li>Desecha las baterías usadas en centros de recolección adecuados.</li>
</ul>

<div class="consejo">
    <strong>Advertencia importante:</strong> Si la batería está hinchada,
    deja de utilizar la laptop y desconecta el cargador si puedes hacerlo
    sin tocar ni presionar la batería. No intentes retirarla, perforarla
    o comprimirla. Solicita ayuda de un servicio técnico especializado.
</div>

<h2>8. Recomendaciones para prolongar su vida útil</h2>

<ul>
    <li>Evita que la laptop permanezca expuesta al calor excesivo.</li>
    <li>Utiliza el cargador recomendado por el fabricante.</li>
    <li>Mantén las entradas de ventilación despejadas.</li>
    <li>Activa las funciones de cuidado de batería si el fabricante las ofrece.</li>
    <li>Evita almacenar la laptop durante mucho tiempo completamente descargada.</li>
    <li>Revisa periódicamente el estado de la batería.</li>
</ul>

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
            <td>No reconoce la batería</td>
            <td>Incompatibilidad o problema de conexión.</td>
        </tr>
        <tr>
            <td>No carga</td>
            <td>Problema con el cargador, batería o circuito de carga.</td>
        </tr>
        <tr>
            <td>Dura poco tiempo</td>
            <td>Capacidad reducida o batería defectuosa.</td>
        </tr>
        <tr>
            <td>Se apaga inesperadamente</td>
            <td>Problema de batería o alimentación.</td>
        </tr>
    </tbody>
</table>

<h2>Conclusión</h2>

<p>
    La batería es fundamental para la movilidad y el funcionamiento
    de una laptop. Revisar su estado y reemplazarla cuando sea necesario
    ayuda a mantener el equipo en buenas condiciones. Es importante
    utilizar una batería compatible y seguir las recomendaciones
    de seguridad del fabricante.
</p>

<h2>Temas relacionados</h2>

<ul>
    <li><a href="{{ route('seguridad') }}">Medidas de seguridad</a></li>
    <li><a href="{{ route('mantenimiento') }}">Mantenimiento preventivo</a></li>
    <li><a href="{{ route('temperaturas') }}">Temperaturas de la computadora</a></li>
    <li><a href="{{ route('repuestos') }}">Repuestos de computadora</a></li>
</ul>

@endsection
