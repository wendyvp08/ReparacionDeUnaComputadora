
@extends('layouts.app')

@section('titulo','Limpieza interna')

@section('contenido')

<h1>Limpieza interna de una computadora</h1>

<img class="imagen lado" src="{{ asset('imagenes/mantenimiento.svg') }}" alt="Limpieza interna de una computadora">

<p>
    La limpieza interna es una actividad de mantenimiento preventivo
    que consiste en retirar el polvo acumulado dentro del gabinete
    de una computadora. Con el paso del tiempo, el polvo puede
    obstruir las rejillas de ventilación y dificultar la circulación
    del aire.
</p>

<p>
    Cuando la computadora no puede expulsar correctamente el calor,
    sus componentes pueden alcanzar temperaturas elevadas y presentar
    problemas de rendimiento. Por eso es importante mantener limpias
    las áreas de ventilación y revisar periódicamente el estado del equipo.
</p>

<p>
    Antes de comenzar, lee la guía de
    <a href="{{ route('seguridad') }}">seguridad</a>.
    Si eres principiante, realiza esta actividad con la supervisión
    de una persona adulta o de un técnico.
</p>

<div class="limpiar"></div>

@include('partials.ficha',[
    'tiempo'=>'20 a 40 minutos',
    'nivel'=>'Intermedio',
    'costo'=>'Bajo',
    'herramientas'=>'Aire comprimido, paño de microfibra y brocha antiestática'
])

<h2>1. ¿Por qué es importante la limpieza interna?</h2>

<p>
    El polvo puede acumularse en los ventiladores, disipadores,
    rejillas y otras superficies del gabinete. Esto puede dificultar
    la refrigeración y provocar que el equipo trabaje a temperaturas
    más altas de lo normal.
</p>

<p>Una limpieza periódica ayuda a:</p>

<ul>
    <li>Mejorar la circulación del aire dentro del gabinete.</li>
    <li>Evitar acumulaciones excesivas de polvo.</li>
    <li>Conservar limpios los ventiladores y las rejillas.</li>
    <li>Reducir problemas relacionados con la ventilación.</li>
    <li>Prolongar la vida útil del equipo mediante un mantenimiento adecuado.</li>
</ul>

<h2>2. Señales de que la computadora necesita limpieza</h2>

<ul>
    <li>Los ventiladores hacen más ruido de lo habitual.</li>
    <li>Se observa polvo acumulado en las rejillas.</li>
    <li>El equipo se calienta más de lo normal.</li>
    <li>Los ventiladores trabajan constantemente a mayor velocidad.</li>
    <li>La computadora presenta apagados inesperados relacionados con el sobrecalentamiento.</li>
</ul>

<h2>3. Herramientas y materiales</h2>

<p>
    Para realizar una limpieza básica se necesitan materiales
    adecuados que permitan retirar el polvo sin dañar los componentes.
</p>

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
            <td>Ayuda a retirar el polvo de las rejillas y superficies.</td>
        </tr>
        <tr>
            <td>Paño de microfibra</td>
            <td>Permite limpiar superficies externas y partes no delicadas.</td>
        </tr>
        <tr>
            <td>Brocha antiestática</td>
            <td>Ayuda a retirar suavemente el polvo de algunas superficies.</td>
        </tr>
        <tr>
            <td>Pulsera antiestática</td>
            <td>Ayuda a reducir el riesgo de descargas electrostáticas.</td>
        </tr>
        <tr>
            <td>Iluminación adecuada</td>
            <td>Facilita observar las zonas con acumulación de polvo.</td>
        </tr>
    </tbody>
</table>

<h2>4. Medidas de seguridad antes de comenzar</h2>

<p>
    Antes de limpiar el interior de una computadora es necesario
    tomar precauciones para proteger tanto al usuario como al equipo.
</p>

<ul>
    <li>Apaga completamente la computadora.</li>
    <li>Desconecta el cable de alimentación y los periféricos.</li>
    <li>Coloca el equipo en una superficie limpia, seca y estable.</li>
    <li>Evita trabajar sobre alfombras o superficies que acumulen electricidad estática.</li>
    <li>No utilices líquidos directamente sobre los componentes.</li>
    <li>No abras la fuente de alimentación eléctrica.</li>
    <li>No manipules baterías hinchadas o dañadas.</li>
    <li>Si no tienes experiencia, solicita ayuda a un técnico.</li>
</ul>

<div class="consejo">
    <strong>Precaución:</strong> La fuente de alimentación puede conservar
    energía incluso después de desconectar la computadora. Nunca debes
    abrirla ni intentar limpiarla por dentro.
</div>

<h2>5. Procedimiento de limpieza interna</h2>

<p>
    La limpieza debe realizarse con cuidado y sin aplicar fuerza
    sobre las piezas. Para trabajos que requieran desmontar componentes,
    es recomendable contar con supervisión técnica.
</p>

<ol>
    <li>
        <strong>Apagar y desconectar:</strong>
        apaga la computadora y desconecta el cable de alimentación
        y todos los dispositivos externos.
    </li>
    <li>
        <strong>Preparar el área:</strong>
        coloca el gabinete sobre una superficie limpia, seca y estable.
    </li>
    <li>
        <strong>Revisar el exterior:</strong>
        observa las rejillas, entradas de aire y zonas donde se
        acumula el polvo.
    </li>
    <li>
        <strong>Retirar el polvo:</strong>
        con aire comprimido adecuado, realiza ráfagas cortas
        siguiendo las instrucciones del fabricante. Mantén el
        envase en la posición indicada.
    </li>
    <li>
        <strong>Limpiar los ventiladores:</strong>
        evita que las aspas giren libremente mientras utilizas
        aire comprimido. No ejerzas presión sobre ellas.
    </li>
    <li>
        <strong>Revisar el disipador:</strong>
        comprueba que las rejillas no tengan acumulaciones
        importantes de polvo. No desmontes el disipador si
        no cuentas con experiencia.
    </li>
    <li>
        <strong>Revisar los cables:</strong>
        observa que no existan cables sueltos, dañados o en
        contacto con los ventiladores.
    </li>
    <li>
        <strong>Cerrar el gabinete:</strong>
        cuando la limpieza haya terminado, coloca correctamente
        las cubiertas y verifica que no queden herramientas dentro.
    </li>
</ol>

<h2>6. Limpieza de los componentes principales</h2>

<h3>Ventiladores</h3>
<p>
    Los ventiladores ayudan a mantener el flujo de aire dentro
    del gabinete. Es importante retirar el polvo de sus superficies
    sin doblar las aspas ni forzar su mecanismo.
</p>

<h3>Disipador de calor</h3>
<p>
    El disipador ayuda a transferir el calor del procesador hacia
    el aire. Sus aletas pueden acumular polvo, por lo que es
    importante mantener despejadas sus zonas de ventilación.
</p>

<h3>Memoria RAM</h3>
<p>
    La memoria RAM es uno de los componentes que permiten almacenar
    temporalmente los datos utilizados por los programas. Para una
    limpieza básica no es necesario retirarla. Si necesita desmontarse
    o revisarse, debe hacerlo una persona capacitada utilizando las
    medidas adecuadas contra descargas electrostáticas.
</p>

<h3>Tarjeta madre</h3>
<p>
    Es la placa principal donde se conectan los componentes de la
    computadora. Debe tratarse con especial cuidado y evitar tocar
    directamente sus circuitos.
</p>

<h3>Fuente de alimentación</h3>
<p>
    Es el componente encargado de suministrar energía eléctrica
    a la computadora. Solo se deben limpiar sus superficies y
    rejillas externas. Nunca debe abrirse.
</p>

<h2>7. Materiales que debes evitar</h2>

<table>
    <thead>
        <tr>
            <th>Material</th>
            <th>Por qué evitarlo</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Aspiradora doméstica</td>
            <td>Puede generar electricidad estática y provocar daños.</td>
        </tr>
        <tr>
            <td>Agua</td>
            <td>Puede ocasionar daños eléctricos y corrosión.</td>
        </tr>
        <tr>
            <td>Trapos húmedos</td>
            <td>Pueden dejar humedad sobre los componentes.</td>
        </tr>
        <tr>
            <td>Brochas comunes</td>
            <td>Pueden acumular electricidad estática o desprender cerdas.</td>
        </tr>
        <tr>
            <td>Objetos metálicos</td>
            <td>Pueden rayar o provocar cortocircuitos si se utilizan incorrectamente.</td>
        </tr>
    </tbody>
</table>

<div class="consejo">
    <strong>Recuerda:</strong> No utilices líquidos directamente sobre
    la tarjeta madre, memoria RAM o cualquier otro componente electrónico.
</div>

<h2>8. Comprobación después de la limpieza</h2>

<p>
    Una vez terminado el mantenimiento, es importante comprobar
    que el equipo se encuentre en condiciones adecuadas.
</p>

<ul>
    <li>Verifica que el gabinete esté cerrado correctamente.</li>
    <li>Comprueba que no queden herramientas u objetos en su interior.</li>
    <li>Revisa que los cables externos estén conectados correctamente.</li>
    <li>Enciende el equipo y observa si inicia con normalidad.</li>
    <li>Comprueba que los ventiladores funcionen correctamente.</li>
    <li>Observa si existen ruidos extraños o señales de sobrecalentamiento.</li>
</ul>

<h2>9. Errores frecuentes durante la limpieza</h2>

<ul>
    <li>Limpiar la computadora sin desconectarla de la corriente.</li>
    <li>Utilizar demasiada presión de aire sobre los componentes.</li>
    <li>Permitir que los ventiladores giren libremente con el aire comprimido.</li>
    <li>Tocar los circuitos sin tomar precauciones contra la electricidad estática.</li>
    <li>Utilizar líquidos directamente sobre las piezas.</li>
    <li>Desmontar componentes sin conocer el procedimiento correcto.</li>
    <li>Abrir la fuente de alimentación.</li>
</ul>

<h2>10. ¿Cada cuánto tiempo se debe realizar?</h2>

<p>
    La frecuencia depende del lugar donde se encuentre la computadora,
    la cantidad de polvo y el uso que reciba.
</p>

<table>
    <thead>
        <tr>
            <th>Situación</th>
            <th>Recomendación</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Ambiente limpio</td>
            <td>Revisión periódica cada 6 a 12 meses.</td>
        </tr>
        <tr>
            <td>Ambiente con polvo</td>
            <td>Revisiones más frecuentes.</td>
        </tr>
        <tr>
            <td>Uso intensivo</td>
            <td>Vigilar periódicamente la temperatura y ventilación.</td>
        </tr>
        <tr>
            <td>Acumulación visible de polvo</td>
            <td>Programar una limpieza adecuada.</td>
        </tr>
    </tbody>
</table>

<h2>11. Preguntas frecuentes</h2>

<details>
    <summary>¿Puedo limpiar la computadora con una aspiradora?</summary>
    <p>
        No es recomendable utilizar una aspiradora doméstica en el
        interior del gabinete, debido al riesgo de electricidad estática
        y contacto accidental con los componentes.
    </p>
</details>

<details>
    <summary>¿Debo retirar la memoria RAM para limpiarla?</summary>
    <p>
        No. Para una limpieza básica no es necesario retirarla.
        Si requiere mantenimiento adicional, debe revisarla una
        persona capacitada.
    </p>
</details>

<details>
    <summary>¿Puedo utilizar agua para limpiar la tarjeta madre?</summary>
    <p>
        No debes aplicar agua directamente sobre los componentes
        electrónicos. Utiliza únicamente materiales apropiados
        y procedimientos especializados.
    </p>
</details>

<details>
    <summary>¿La limpieza interna mejora el rendimiento?</summary>
    <p>
        Puede ayudar a mejorar la refrigeración cuando existe
        acumulación de polvo que dificulta la ventilación. Sin embargo,
        no soluciona todos los problemas de lentitud.
    </p>
</details>

<details>
    <summary>¿Es necesario cambiar la pasta térmica?</summary>
    <p>
        No en todas las limpiezas. Su reemplazo depende del estado
        del sistema de refrigeración y debe realizarse siguiendo
        el procedimiento adecuado.
    </p>
</details>

<h2>12. Conclusión</h2>

<p>
    La limpieza interna es una parte importante del mantenimiento
    preventivo de una computadora. Retirar el polvo de las zonas
    de ventilación ayuda a conservar una buena circulación del aire
    y permite detectar posibles problemas en los componentes.
</p>

<p>
    Realizar esta actividad con las herramientas correctas y respetando
    las medidas de seguridad contribuye a mantener el equipo en buenas
    condiciones y reducir problemas relacionados con la acumulación
    de suciedad.
</p>

<h2>Temas relacionados</h2>

<ul>
    <li><a href="{{ route('seguridad') }}">Medidas de seguridad</a></li>
    <li><a href="{{ route('limpiezaexterna') }}">Limpieza externa</a></li>
    <li><a href="{{ route('mantenimientosoftware') }}">Mantenimiento de software</a></li>
    <li><a href="{{ route('calendario') }}">Calendario de mantenimiento</a></li>
</ul>

@endsection
