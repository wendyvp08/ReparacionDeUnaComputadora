
@extends('layouts.app')
@section('titulo','Mantenimiento')
@section('contenido')

<h1>Mantenimiento preventivo de una computadora</h1>

<img class="imagen lado" src="{{ asset('imagenes/mantenimiento.svg') }}" alt="Limpieza con aire comprimido">

<p>El mantenimiento preventivo es el conjunto de cuidados que se realizan a una computadora para evitar fallas y conservar su buen funcionamiento. Consiste en revisar, limpiar y actualizar los componentes físicos y los programas antes de que presenten problemas.</p>

<p>El polvo y el calor son dos factores que pueden afectar el rendimiento del equipo. Cuando se acumula suciedad en los ventiladores y las rejillas de ventilación, se dificulta la circulación del aire y aumenta la temperatura. Por esta razón, es importante realizar revisiones periódicas y mantener la computadora en buenas condiciones.</p>

<div class="limpiar"></div>

@include('partials.ficha',[
    'tiempo'=>'40 a 60 minutos',
    'nivel'=>'Fácil',
    'costo'=>'De 100 a 300 pesos en materiales',
    'herramientas'=>'Aire comprimido, alcohol isopropílico, paño de microfibra, desarmador y brocha antiestática'
])

<h2>¿Por qué es importante el mantenimiento preventivo?</h2>

<p>Una computadora necesita cuidados para funcionar correctamente. Con el paso del tiempo, sus componentes pueden acumular polvo, los programas pueden quedar desactualizados y el almacenamiento puede llenarse de archivos innecesarios.</p>

<p>Realizar mantenimiento preventivo ayuda a:</p>

<ul>
    <li>Reducir la acumulación de polvo en el equipo.</li>
    <li>Evitar temperaturas elevadas por falta de ventilación.</li>
    <li>Conservar en buen estado los componentes.</li>
    <li>Detectar problemas antes de que se conviertan en fallas mayores.</li>
    <li>Mantener actualizado el sistema operativo.</li>
    <li>Organizar y proteger los archivos importantes.</li>
    <li>Prolongar la vida útil de la computadora.</li>
</ul>

<h2>Señales de que necesita mantenimiento</h2>

<p>Existen diferentes señales que indican que una computadora necesita una revisión. Es importante prestar atención a los cambios en su funcionamiento.</p>

<ul>
    <li>El ventilador produce ruidos fuertes o trabaja constantemente.</li>
    <li>El equipo se calienta más de lo habitual.</li>
    <li>La computadora se vuelve lenta sin una razón aparente.</li>
    <li>Se apaga o se reinicia inesperadamente.</li>
    <li>Hay polvo visible en las rejillas de ventilación.</li>
    <li>Los programas tardan demasiado en abrirse.</li>
    <li>El almacenamiento tiene poco espacio disponible.</li>
</ul>

<h2>Tipos de mantenimiento</h2>

<p>El mantenimiento de una computadora se puede dividir en diferentes tipos, dependiendo de las tareas que se necesitan realizar.</p>

<table>
    <thead>
        <tr>
            <th>Tipo</th>
            <th>Qué incluye</th>
            <th>Guía</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Interno</td>
            <td>Revisión del polvo, ventiladores, rejillas y componentes internos.</td>
            <td><a href="{{ route('limpiezainterna') }}">Limpieza interna</a></td>
        </tr>
        <tr>
            <td>Externo</td>
            <td>Limpieza de pantalla, teclado, gabinete, mouse y puertos.</td>
            <td><a href="{{ route('limpiezaexterna') }}">Limpieza externa</a></td>
        </tr>
        <tr>
            <td>Software</td>
            <td>Actualizaciones, antivirus, espacio de almacenamiento y respaldos.</td>
            <td><a href="{{ route('mantenimientosoftware') }}">Mantenimiento de software</a></td>
        </tr>
    </tbody>
</table>

<h2>Herramientas y materiales necesarios</h2>

<p>Para realizar un mantenimiento preventivo básico se necesitan herramientas adecuadas que permitan limpiar el equipo sin dañar sus componentes.</p>

<table>
    <thead>
        <tr>
            <th>Herramienta</th>
            <th>Uso</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Aire comprimido</td>
            <td>Ayuda a retirar el polvo de zonas difíciles de alcanzar.</td>
        </tr>
        <tr>
            <td>Paño de microfibra</td>
            <td>Permite limpiar superficies externas sin rayarlas.</td>
        </tr>
        <tr>
            <td>Alcohol isopropílico</td>
            <td>Se utiliza en limpiezas electrónicas apropiadas, siguiendo las indicaciones del fabricante.</td>
        </tr>
        <tr>
            <td>Brocha antiestática</td>
            <td>Ayuda a retirar polvo de determinadas superficies internas.</td>
        </tr>
        <tr>
            <td>Desarmador</td>
            <td>Permite retirar tornillos de las cubiertas cuando sea necesario.</td>
        </tr>
    </tbody>
</table>

<h2>Medidas de seguridad antes de comenzar</h2>

<p>Antes de limpiar o revisar una computadora, es necesario tomar precauciones para evitar accidentes y daños en los componentes.</p>

<ul>
    <li>Apagar completamente la computadora.</li>
    <li>Desconectar el cable de alimentación y los periféricos.</li>
    <li>En una computadora portátil, seguir las indicaciones del fabricante para desconectar la batería cuando sea posible.</li>
    <li>Trabajar en una superficie limpia, seca y bien iluminada.</li>
    <li>Evitar tocar directamente los contactos de los componentes electrónicos.</li>
    <li>No aplicar líquidos directamente sobre la computadora.</li>
    <li>No abrir la fuente de alimentación ni manipular componentes eléctricos internos.</li>
</ul>

<div class="consejo">
    <strong>Importante:</strong> si no tienes experiencia desmontando una computadora, realiza únicamente la limpieza externa y solicita ayuda técnica para las tareas internas.
</div>

<h2>Procedimiento general de mantenimiento preventivo</h2>

<p>El mantenimiento debe realizarse de manera ordenada para revisar las condiciones del equipo y evitar daños.</p>

<ol>
    <li><strong>Preparar el área de trabajo:</strong> coloca la computadora sobre una superficie limpia, estable y seca.</li>

    <li><strong>Apagar y desconectar:</strong> apaga el equipo y desconecta todos los cables y dispositivos externos.</li>

    <li><strong>Revisar el exterior:</strong> observa el estado del gabinete, pantalla, teclado, mouse y puertos.</li>

    <li><strong>Limpiar las superficies:</strong> utiliza un paño de microfibra adecuado para retirar polvo y suciedad externa.</li>

    <li><strong>Revisar la ventilación:</strong> comprueba que las rejillas no estén obstruidas y que el equipo tenga espacio para expulsar el aire caliente.</li>

    <li><strong>Revisar el interior:</strong> si se cuenta con experiencia y autorización, realiza una inspección visual de los componentes, sin manipular conexiones innecesariamente.</li>

    <li><strong>Comprobar el almacenamiento:</strong> revisa cuánto espacio libre tiene el disco y elimina únicamente archivos que ya no sean necesarios.</li>

    <li><strong>Actualizar el sistema:</strong> comprueba si existen actualizaciones disponibles para Windows y los programas instalados.</li>

    <li><strong>Revisar la seguridad:</strong> verifica que la protección antivirus esté activa y actualizada.</li>

    <li><strong>Comprobar el funcionamiento:</strong> conecta nuevamente los dispositivos y verifica que la computadora encienda y funcione correctamente.</li>
</ol>

<h2>Mantenimiento preventivo del hardware</h2>

<p>El hardware está formado por las partes físicas de la computadora. Estas piezas necesitan limpieza, ventilación adecuada y revisiones periódicas.</p>

<ul>
    <li><strong>Ventiladores:</strong> deben mantenerse libres de obstrucciones para permitir la circulación del aire.</li>
    <li><strong>Teclado:</strong> se debe retirar el polvo y limpiar las superficies con productos apropiados.</li>
    <li><strong>Pantalla:</strong> se recomienda utilizar un paño de microfibra y productos compatibles con el fabricante.</li>
    <li><strong>Gabinete:</strong> debe mantenerse limpio y colocado en un lugar con buena ventilación.</li>
    <li><strong>Cables:</strong> se deben revisar visualmente para detectar daños o conexiones flojas.</li>
    <li><strong>Almacenamiento:</strong> conviene revisar periódicamente el estado de la unidad mediante herramientas de diagnóstico.</li>
</ul>

<h2>Mantenimiento preventivo del software</h2>

<p>El software también necesita cuidados para que la computadora funcione de manera segura y eficiente.</p>

<ul>
    <li>Mantener actualizado el sistema operativo.</li>
    <li>Actualizar los programas que se utilizan frecuentemente.</li>
    <li>Utilizar protección antivirus confiable.</li>
    <li>Eliminar aplicaciones que ya no se necesitan.</li>
    <li>Revisar los programas que se ejecutan al iniciar Windows.</li>
    <li>Realizar copias de seguridad de los documentos importantes.</li>
    <li>Evitar descargar archivos de sitios desconocidos.</li>
</ul>

<h2>Calendario y lista de revisión</h2>

<p>Una buena manera de mantener la computadora en condiciones adecuadas es organizar las tareas por periodos. No todas las actividades necesitan realizarse con la misma frecuencia.</p>

<ul>
    <li><a href="{{ route('calendario') }}">Calendario de mantenimiento</a>: consulta qué actividades puedes realizar cada semana, mes y año.</li>
    <li><a href="{{ route('checklist') }}">Lista de revisión</a>: utiliza una lista para marcar las tareas que ya terminaste.</li>
</ul>

<h2>Recomendaciones para conservar la computadora</h2>

<ul>
    <li>Coloca el equipo en un lugar limpio y ventilado.</li>
    <li>No bloquees las entradas y salidas de aire.</li>
    <li>Evita consumir alimentos o bebidas cerca del equipo.</li>
    <li>Utiliza una protección eléctrica adecuada.</li>
    <li>No fuerces los conectores ni los puertos.</li>
    <li>Realiza respaldos de información importante.</li>
    <li>Programa revisiones periódicas según el uso y las condiciones del equipo.</li>
</ul>

<div class="consejo">
    <strong>Consejo:</strong> un mantenimiento cada cierto tiempo puede ayudar a detectar problemas antes de que provoquen daños mayores. La frecuencia depende del uso, el ambiente y las recomendaciones del fabricante.
</div>

<h2>Errores comunes durante el mantenimiento</h2>

<table>
    <thead>
        <tr>
            <th>Error</th>
            <th>Consecuencia</th>
            <th>Forma de evitarlo</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Limpiar con el equipo encendido</td>
            <td>Puede provocar daños eléctricos.</td>
            <td>Apagar y desconectar antes de limpiar.</td>
        </tr>
        <tr>
            <td>Aplicar líquidos directamente</td>
            <td>Puede entrar humedad en los componentes.</td>
            <td>Utilizar productos adecuados siguiendo las instrucciones del fabricante.</td>
        </tr>
        <tr>
            <td>Obstruir las rejillas</td>
            <td>Puede aumentar la temperatura del equipo.</td>
            <td>Mantener libres las entradas y salidas de aire.</td>
        </tr>
        <tr>
            <td>Eliminar archivos sin revisarlos</td>
            <td>Se puede perder información importante.</td>
            <td>Revisar y respaldar antes de eliminar.</td>
        </tr>
        <tr>
            <td>Desmontar componentes sin experiencia</td>
            <td>Se pueden dañar piezas o conexiones.</td>
            <td>Solicitar ayuda técnica cuando sea necesario.</td>
        </tr>
    </tbody>
</table>

<h2>Preguntas frecuentes</h2>

<details>
    <summary>¿Cada cuánto tiempo se debe realizar mantenimiento?</summary>
    <p>Depende del uso y del ambiente. Una revisión periódica cada seis meses puede ser adecuada para muchos equipos, aunque los lugares con mucho polvo pueden necesitar revisiones más frecuentes.</p>
</details>

<details>
    <summary>¿El mantenimiento preventivo mejora la velocidad?</summary>
    <p>Puede ayudar cuando la lentitud está relacionada con programas innecesarios, poco espacio de almacenamiento o problemas de temperatura. Sin embargo, no soluciona todas las causas de lentitud.</p>
</details>

<details>
    <summary>¿Es necesario limpiar el interior de la computadora?</summary>
    <p>Es recomendable revisar periódicamente el interior para detectar polvo acumulado. La limpieza debe realizarse con las herramientas apropiadas y tomando precauciones para evitar daños.</p>
</details>

<details>
    <summary>¿Qué pasa si nunca se realiza mantenimiento?</summary>
    <p>Puede acumularse polvo, dificultarse la ventilación, aumentar la temperatura y aparecer problemas de rendimiento o funcionamiento.</p>
</details>

<details>
    <summary>¿El mantenimiento preventivo evita todas las fallas?</summary>
    <p>No. Ayuda a reducir algunos riesgos y detectar problemas a tiempo, pero no puede evitar el desgaste natural ni todas las fallas de los componentes.</p>
</details>

<details>
    <summary>¿También se debe realizar mantenimiento al software?</summary>
    <p>Sí. Mantener actualizados los programas, revisar la seguridad y respaldar los archivos son actividades importantes para conservar el equipo.</p>
</details>

<h2>Importancia del mantenimiento preventivo</h2>

<p>El mantenimiento preventivo permite conservar una computadora en mejores condiciones mediante cuidados periódicos del hardware y del software. También ayuda a detectar problemas, proteger la información y reducir gastos ocasionados por fallas que pudieron identificarse con anticipación.</p>

<p>Realizar estas actividades de manera responsable contribuye a prolongar la vida útil del equipo y mantener un funcionamiento adecuado para las actividades escolares, laborales y personales.</p>

<h2>Temas relacionados</h2>

<ul>
    <li><a href="{{ route('limpiezainterna') }}">Cómo realizar una limpieza interna</a></li>
    <li><a href="{{ route('limpiezaexterna') }}">Cómo realizar una limpieza externa</a></li>
    <li><a href="{{ route('mantenimientosoftware') }}">Mantenimiento del software</a></li>
    <li><a href="{{ route('calendario') }}">Calendario de mantenimiento</a></li>
    <li><a href="{{ route('checklist') }}">Lista de revisión de la computadora</a></li>
</ul>

@endsection
