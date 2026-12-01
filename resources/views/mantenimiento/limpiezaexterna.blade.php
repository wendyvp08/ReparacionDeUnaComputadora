
@extends('layouts.app')

@section('titulo','Limpieza externa')

@section('contenido')

<h1>Limpieza externa de una computadora</h1>

<img class="imagen lado" src="{{ asset('imagenes/mantenimiento.svg') }}" alt="Limpieza externa de una computadora">

<p>
    La limpieza externa consiste en retirar el polvo, las manchas y
    la suciedad acumulada en las superficies de una computadora.
    Este mantenimiento ayuda a conservar el equipo en buenas
    condiciones, mantener limpios sus accesorios y evitar que
    la suciedad se acumule en las zonas de ventilación.
</p>

<p>
    Algunas de las partes que necesitan limpieza frecuente son
    la pantalla, el teclado, el mouse, el gabinete y los puertos
    de conexión. Cada componente requiere cuidados diferentes
    para evitar rayones, humedad o daños.
</p>

<div class="limpiar"></div>

@include('partials.ficha',[
    'tiempo'=>'15 a 30 minutos',
    'nivel'=>'Básico',
    'costo'=>'Bajo',
    'herramientas'=>'Paño de microfibra, aire comprimido y cotonetes'
])

<h2>1. ¿Por qué es importante la limpieza externa?</h2>

<p>
    La computadora está expuesta constantemente al polvo, las
    huellas de los dedos y otras partículas del ambiente. Con
    el tiempo, estos residuos pueden acumularse en el teclado,
    la pantalla y las entradas de conexión.
</p>

<p>La limpieza externa permite:</p>

<ul>
    <li>Conservar una buena presentación del equipo.</li>
    <li>Retirar polvo y suciedad de las superficies.</li>
    <li>Evitar la acumulación de residuos entre las teclas.</li>
    <li>Mantener limpios los puertos y las rejillas externas.</li>
    <li>Facilitar el uso diario de la computadora.</li>
    <li>Conservar en mejores condiciones los accesorios.</li>
</ul>

<h2>2. Herramientas y materiales necesarios</h2>

<table>
    <thead>
        <tr>
            <th>Material</th>
            <th>Función</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Paño de microfibra</td>
            <td>Retirar polvo y huellas sin rayar las superficies.</td>
        </tr>
        <tr>
            <td>Aire comprimido para electrónica</td>
            <td>Ayudar a retirar polvo de zonas difíciles de alcanzar.</td>
        </tr>
        <tr>
            <td>Cotonetes</td>
            <td>Limpiar cuidadosamente algunas zonas externas.</td>
        </tr>
        <tr>
            <td>Brocha suave</td>
            <td>Retirar polvo de superficies y espacios pequeños.</td>
        </tr>
        <tr>
            <td>Limpiador para pantallas</td>
            <td>Limpiar pantallas cuando el fabricante lo permita.</td>
        </tr>
    </tbody>
</table>

<h2>3. Medidas de seguridad</h2>

<p>
    Antes de comenzar, es importante preparar correctamente
    el equipo y el área de trabajo.
</p>

<ul>
    <li>Apaga completamente la computadora.</li>
    <li>Desconecta el cable de alimentación y los accesorios.</li>
    <li>Retira memorias USB y otros dispositivos conectados.</li>
    <li>Trabaja sobre una superficie limpia y seca.</li>
    <li>Utiliza paños suaves que no desprendan pelusa.</li>
    <li>No permitas que entre humedad en los puertos.</li>
    <li>Evita utilizar productos químicos no recomendados por el fabricante.</li>
</ul>

<div class="consejo">
    <strong>Importante:</strong> Nunca rocíes líquidos directamente
    sobre la computadora. Aplica el producto adecuado sobre el
    paño, cuando el fabricante lo permita, y evita que entre
    humedad en las aberturas.
</div>

<h2>4. Limpieza de la pantalla</h2>

<p>
    La pantalla es una de las partes más delicadas de la computadora.
    Puede acumular polvo, huellas y manchas que dificultan la
    visualización.
</p>

<ol>
    <li>Apaga la pantalla y desconecta el equipo.</li>
    <li>Deja que se enfríe si estuvo funcionando durante mucho tiempo.</li>
    <li>Retira el polvo superficial con un paño de microfibra seco.</li>
    <li>Si quedan manchas, utiliza un producto específico para pantallas, siguiendo las indicaciones del fabricante.</li>
    <li>Limpia suavemente sin ejercer demasiada presión.</li>
    <li>Espera a que la superficie esté completamente seca antes de encenderla.</li>
</ol>

<div class="consejo">
    No utilices limpiadores para ventanas, papel de cocina ni
    materiales ásperos. Pueden dañar el recubrimiento de la pantalla.
</div>

<h2>5. Limpieza del teclado</h2>

<p>
    El teclado puede acumular polvo, migas y suciedad entre sus
    teclas debido al uso diario.
</p>

<ol>
    <li>Apaga la computadora y desconecta el teclado si es externo.</li>
    <li>Colócalo en una posición estable.</li>
    <li>Retira el polvo superficial con una brocha suave.</li>
    <li>Si utilizas aire comprimido, sigue las instrucciones del fabricante y aplica ráfagas cortas.</li>
    <li>Limpia las superficies de las teclas con un paño de microfibra apenas humedecido con un producto compatible.</li>
    <li>Espera a que esté completamente seco antes de volver a utilizarlo.</li>
</ol>

<p>
    No viertas alcohol ni ningún otro líquido entre las teclas.
    Tampoco retires las teclas si no conoces el mecanismo del teclado.
</p>

<h2>6. Limpieza del mouse</h2>

<p>
    El mouse también acumula polvo y grasa de las manos.
    Una limpieza adecuada ayuda a conservarlo en buenas condiciones.
</p>

<ol>
    <li>Desconecta el mouse o apágalo si es inalámbrico.</li>
    <li>Limpia la superficie con un paño de microfibra.</li>
    <li>Retira cuidadosamente la suciedad de la rueda y los bordes.</li>
    <li>Limpia la parte inferior sin introducir objetos en el sensor.</li>
    <li>Comprueba que esté seco antes de volver a conectarlo.</li>
</ol>

<h2>7. Limpieza del gabinete</h2>

<p>
    El gabinete protege los componentes internos y tiene diferentes
    superficies donde puede acumularse polvo.
</p>

<ol>
    <li>Apaga y desconecta el equipo.</li>
    <li>Retira el polvo exterior con un paño de microfibra.</li>
    <li>Limpia cuidadosamente las superficies y esquinas.</li>
    <li>Revisa las rejillas de ventilación.</li>
    <li>Utiliza una brocha suave para retirar polvo superficial de las zonas accesibles.</li>
    <li>Comprueba que no quede humedad antes de conectar el equipo.</li>
</ol>

<h2>8. Limpieza de los puertos y conexiones</h2>

<p>
    Los puertos USB, HDMI, de audio y otras conexiones pueden
    acumular polvo que dificulta el contacto con los dispositivos.
</p>

<ul>
    <li>Aplica aire comprimido adecuado en ráfagas cortas, siguiendo las instrucciones del fabricante.</li>
    <li>No introduzcas objetos metálicos o puntiagudos.</li>
    <li>No utilices líquidos dentro de los conectores.</li>
    <li>No fuerces los cables al conectarlos.</li>
    <li>Comprueba que los puertos estén secos y sin residuos sueltos.</li>
</ul>

<h2>9. Limpieza de los accesorios</h2>

<table>
    <thead>
        <tr>
            <th>Accesorio</th>
            <th>Recomendación</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Bocinas</td>
            <td>Limpiar la superficie con un paño seco y suave.</td>
        </tr>
        <tr>
            <td>Audífonos</td>
            <td>Limpiar las superficies siguiendo las instrucciones del fabricante.</td>
        </tr>
        <tr>
            <td>Mouse pad</td>
            <td>Limpiar según el material y dejar secar completamente.</td>
        </tr>
        <tr>
            <td>Cables</td>
            <td>Retirar el polvo con un paño seco y revisar su estado.</td>
        </tr>
        <tr>
            <td>Webcam</td>
            <td>Limpiar suavemente el lente con un paño adecuado.</td>
        </tr>
    </tbody>
</table>

<h2>10. Materiales que debes evitar</h2>

<ul>
    <li>Agua directamente sobre el equipo.</li>
    <li>Limpiadores domésticos no compatibles con dispositivos electrónicos.</li>
    <li>Papel áspero o servilletas que puedan rayar la pantalla.</li>
    <li>Esponjas abrasivas.</li>
    <li>Objetos metálicos para retirar suciedad de los puertos.</li>
    <li>Exceso de alcohol u otros productos líquidos.</li>
</ul>

<h2>11. Errores frecuentes</h2>

<ul>
    <li>Limpiar el equipo mientras está encendido.</li>
    <li>Rociar limpiador directamente sobre la pantalla.</li>
    <li>Utilizar demasiada humedad en el teclado.</li>
    <li>Presionar demasiado fuerte la pantalla.</li>
    <li>Introducir objetos en los puertos.</li>
    <li>Conectar el equipo antes de que esté completamente seco.</li>
</ul>

<h2>12. ¿Cada cuánto tiempo se debe realizar?</h2>

<p>
    La frecuencia depende del uso de la computadora y del ambiente
    donde se encuentre.
</p>

<table>
    <thead>
        <tr>
            <th>Componente</th>
            <th>Frecuencia orientativa</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Pantalla</td>
            <td>Cuando presente polvo o manchas.</td>
        </tr>
        <tr>
            <td>Teclado</td>
            <td>Una vez por semana o según el uso.</td>
        </tr>
        <tr>
            <td>Mouse</td>
            <td>Una vez por semana o cuando esté sucio.</td>
        </tr>
        <tr>
            <td>Gabinete</td>
            <td>Cuando se observe acumulación de polvo.</td>
        </tr>
        <tr>
            <td>Puertos</td>
            <td>Revisarlos periódicamente y limpiarlos cuando sea necesario.</td>
        </tr>
    </tbody>
</table>

<h2>13. Preguntas frecuentes</h2>

<details>
    <summary>¿Puedo limpiar la pantalla con alcohol?</summary>
    <p>
        Depende del tipo de pantalla y de las indicaciones del fabricante.
        Algunos recubrimientos pueden dañarse con determinados productos.
        Lo más recomendable es utilizar un limpiador compatible.
    </p>
</details>

<details>
    <summary>¿Puedo utilizar un trapo mojado?</summary>
    <p>
        No. Utiliza un paño apenas humedecido cuando el procedimiento
        lo permita. Nunca debe gotear ni dejar humedad en el equipo.
    </p>
</details>

<details>
    <summary>¿Es necesario desconectar la computadora?</summary>
    <p>
        Sí. Antes de limpiar las superficies y accesorios, apaga
        y desconecta el equipo para reducir riesgos.
    </p>
</details>

<details>
    <summary>¿Puedo limpiar el teclado con aire comprimido?</summary>
    <p>
        Sí, si el fabricante lo permite. Utiliza ráfagas cortas
        y evita aplicar demasiada presión.
    </p>
</details>

<details>
    <summary>¿La limpieza externa mejora el funcionamiento?</summary>
    <p>
        Ayuda a conservar limpios los accesorios y las superficies,
        pero no soluciona por sí sola problemas de rendimiento
        o fallas internas.
    </p>
</details>

<h2>14. Conclusión</h2>

<p>
    La limpieza externa es una actividad sencilla que ayuda a
    conservar la computadora y sus accesorios en buenas condiciones.
    Limpiar correctamente la pantalla, el teclado, el mouse,
    el gabinete y los puertos permite reducir la acumulación
    de suciedad y mantener un espacio de trabajo más ordenado.
</p>

<p>
    Es importante utilizar materiales adecuados, evitar el exceso
    de humedad y seguir las recomendaciones del fabricante para
    prevenir daños durante el mantenimiento.
</p>

<h2>Temas relacionados</h2>

<ul>
    <li><a href="{{ route('seguridad') }}">Medidas de seguridad</a></li>
    <li><a href="{{ route('limpiezainterna') }}">Limpieza interna</a></li>
    <li><a href="{{ route('mantenimientosoftware') }}">Mantenimiento de software</a></li>
    <li><a href="{{ route('calendario') }}">Calendario de mantenimiento</a></li>
</ul>

@endsection
