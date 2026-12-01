
@extends('layouts.app')

@section('titulo','Mantenimiento de software')

@section('contenido')

<h1>Mantenimiento de software de una computadora</h1>

<img class="imagen lado" src="{{ asset('imagenes/mantenimiento.svg') }}" alt="Mantenimiento de software de una computadora">

<p>
    El mantenimiento de software consiste en realizar diferentes
    actividades para conservar el sistema operativo y los programas
    de una computadora en buenas condiciones. Su objetivo es mejorar
    la estabilidad, seguridad y funcionamiento general del equipo.
</p>

<p>
    Con el uso diario se acumulan archivos temporales, se instalan
    programas y aparecen actualizaciones que pueden ser necesarias.
    Por eso es importante revisar periódicamente el sistema y
    mantener únicamente los programas que realmente se utilizan.
</p>

<div class="limpiar"></div>

@include('partials.ficha',[
    'tiempo'=>'30 a 60 minutos',
    'nivel'=>'Básico',
    'costo'=>'Gratis',
    'herramientas'=>'Sistema operativo, antivirus y conexión a internet'
])

<h2>1. ¿Qué es el mantenimiento de software?</h2>

<p>
    Es el conjunto de acciones que permiten mantener actualizados,
    organizados y protegidos los programas de una computadora.
    A diferencia del mantenimiento de hardware, no se enfoca en
    limpiar o reemplazar componentes físicos, sino en revisar
    el funcionamiento del sistema y sus aplicaciones.
</p>

<p>Sus principales objetivos son:</p>

<ul>
    <li>Mejorar la seguridad del sistema operativo.</li>
    <li>Corregir errores de funcionamiento.</li>
    <li>Eliminar archivos innecesarios.</li>
    <li>Reducir el consumo de recursos por programas que no se utilizan.</li>
    <li>Prevenir la pérdida de información.</li>
    <li>Mantener los programas actualizados.</li>
</ul>

<h2>2. Señales de que una computadora necesita mantenimiento</h2>

<ul>
    <li>El sistema tarda demasiado en iniciar.</li>
    <li>Los programas presentan errores constantemente.</li>
    <li>El disco tiene poco espacio disponible.</li>
    <li>Aparecen mensajes de actualización pendientes.</li>
    <li>Existen programas que se ejecutan sin necesidad al iniciar el equipo.</li>
    <li>Se detectan amenazas mediante el antivirus.</li>
</ul>

<h2>3. Herramientas para el mantenimiento de software</h2>

<table>
    <thead>
        <tr>
            <th>Herramienta</th>
            <th>Función</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Windows Update</td>
            <td>Descarga e instala actualizaciones de Windows.</td>
        </tr>
        <tr>
            <td>Microsoft Defender</td>
            <td>Ayuda a detectar y eliminar software malicioso.</td>
        </tr>
        <tr>
            <td>Administrador de tareas</td>
            <td>Permite revisar procesos y aplicaciones en ejecución.</td>
        </tr>
        <tr>
            <td>Configuración de almacenamiento</td>
            <td>Permite identificar y eliminar archivos innecesarios.</td>
        </tr>
        <tr>
            <td>Copias de seguridad</td>
            <td>Ayudan a conservar documentos y archivos importantes.</td>
        </tr>
    </tbody>
</table>

<h2>4. Actualización del sistema operativo</h2>

<p>
    Las actualizaciones permiten corregir errores, mejorar la
    seguridad y agregar funciones al sistema operativo.
    Es importante instalarlas desde las herramientas oficiales.
</p>

<h3>Pasos para actualizar Windows</h3>

<ol>
    <li>Abre el menú de Inicio.</li>
    <li>Entra en Configuración.</li>
    <li>Selecciona Windows Update.</li>
    <li>Presiona Buscar actualizaciones.</li>
    <li>Espera a que el sistema revise si existen actualizaciones disponibles.</li>
    <li>Instala las actualizaciones necesarias.</li>
    <li>Reinicia el equipo si el sistema lo solicita.</li>
</ol>

<div class="consejo">
    <strong>Consejo:</strong> Realiza las actualizaciones con una conexión
    estable a internet y evita apagar el equipo mientras se están instalando.
</div>

<h2>5. Análisis con antivirus</h2>

<p>
    Un antivirus ayuda a detectar programas maliciosos que pueden
    afectar el funcionamiento de la computadora o poner en riesgo
    la información almacenada.
</p>

<h3>Pasos para realizar un análisis con Microsoft Defender</h3>

<ol>
    <li>Abre el menú de Inicio.</li>
    <li>Busca Seguridad de Windows.</li>
    <li>Selecciona Protección contra virus y amenazas.</li>
    <li>Elige Opciones de examen.</li>
    <li>Selecciona un análisis rápido o completo.</li>
    <li>Presiona Examinar ahora.</li>
    <li>Espera a que finalice el análisis y revisa los resultados.</li>
</ol>

<p>
    Si se detecta una amenaza, sigue las recomendaciones de
    Seguridad de Windows. No descargues programas antivirus
    desconocidos ni utilices varios antivirus con protección
    en tiempo real al mismo tiempo.
</p>

<h2>6. Desinstalación de programas innecesarios</h2>

<p>
    Los programas que ya no se utilizan pueden ocupar espacio
    de almacenamiento y algunos pueden ejecutarse al iniciar
    la computadora.
</p>

<h3>Pasos para desinstalar programas en Windows</h3>

<ol>
    <li>Abre Configuración.</li>
    <li>Selecciona Aplicaciones.</li>
    <li>Entra en Aplicaciones instaladas.</li>
    <li>Busca el programa que deseas quitar.</li>
    <li>Selecciona el menú de opciones del programa.</li>
    <li>Presiona Desinstalar y sigue las instrucciones.</li>
</ol>

<div class="consejo">
    Antes de desinstalar un programa, comprueba que no sea necesario
    para Windows, los controladores o el funcionamiento de otro
    programa importante.
</div>

<h2>7. Liberación de espacio en el disco</h2>

<p>
    Los archivos temporales y otros elementos innecesarios pueden
    ocupar espacio en el almacenamiento. Windows cuenta con
    herramientas que permiten revisar y administrar estos archivos.
</p>

<h3>Pasos para liberar espacio</h3>

<ol>
    <li>Abre Configuración.</li>
    <li>Selecciona Sistema.</li>
    <li>Entra en Almacenamiento.</li>
    <li>Revisa las categorías que ocupan más espacio.</li>
    <li>Identifica los archivos que ya no necesitas.</li>
    <li>Elimina únicamente los elementos que reconoces y deseas quitar.</li>
</ol>

<p>
    También puedes utilizar el Liberador de espacio en disco
    para revisar archivos temporales y otros elementos que
    Windows permite eliminar de forma segura.
</p>

<h2>8. Optimización de las unidades de almacenamiento</h2>

<p>
    Windows incluye una herramienta llamada Desfragmentar y
    optimizar unidades. Su funcionamiento depende del tipo
    de almacenamiento instalado en la computadora.
</p>

<table>
    <thead>
        <tr>
            <th>Unidad</th>
            <th>Recomendación</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>HDD</td>
            <td>La desfragmentación puede ayudar a organizar los archivos.</td>
        </tr>
        <tr>
            <td>SSD</td>
            <td>Windows realiza tareas de optimización, como TRIM; no se recomienda desfragmentarlo manualmente.</td>
        </tr>
    </tbody>
</table>

<h3>Cómo abrir la herramienta en Windows</h3>

<ol>
    <li>Abre el menú de Inicio.</li>
    <li>Escribe Desfragmentar y optimizar unidades.</li>
    <li>Abre la herramienta.</li>
    <li>Selecciona la unidad que deseas revisar.</li>
    <li>Comprueba el tipo de unidad y su estado.</li>
    <li>Permite que Windows realice la optimización recomendada.</li>
</ol>

<h2>9. Administración de programas de inicio</h2>

<p>
    Algunos programas se ejecutan automáticamente cuando se
    enciende la computadora. Si existen demasiados, el inicio
    puede tardar más tiempo.
</p>

<ol>
    <li>Presiona las teclas <kbd>Ctrl</kbd> + <kbd>Shift</kbd> + <kbd>Esc</kbd>.</li>
    <li>Abre el Administrador de tareas.</li>
    <li>Busca la sección Aplicaciones de inicio.</li>
    <li>Revisa los programas configurados para iniciar automáticamente.</li>
    <li>Desactiva únicamente los que reconozcas y no necesites al iniciar.</li>
</ol>

<p>
    No desactives herramientas de seguridad, controladores
    o aplicaciones importantes si no conoces su función.
</p>

<h2>10. Copias de seguridad</h2>

<p>
    Una copia de seguridad es una copia de los archivos importantes
    que permite recuperarlos si ocurre un problema con la computadora,
    como una falla del almacenamiento o una eliminación accidental.
</p>

<p>Algunos archivos que conviene respaldar son:</p>

<ul>
    <li>Documentos escolares o de trabajo.</li>
    <li>Fotografías y videos.</li>
    <li>Archivos de proyectos.</li>
    <li>Presentaciones y hojas de cálculo.</li>
    <li>Otros documentos personales importantes.</li>
</ul>

<p>
    Puedes utilizar un disco externo o un servicio de almacenamiento
    en la nube. Comprueba periódicamente que los archivos respaldados
    se puedan abrir correctamente.
</p>

<h2>11. Errores frecuentes durante el mantenimiento</h2>

<ul>
    <li>Descargar actualizaciones desde páginas desconocidas.</li>
    <li>Eliminar archivos del sistema sin conocer su función.</li>
    <li>Desinstalar controladores necesarios.</li>
    <li>Ignorar las alertas del antivirus.</li>
    <li>Desfragmentar manualmente una unidad SSD.</li>
    <li>Apagar la computadora durante una actualización.</li>
    <li>No realizar copias de seguridad.</li>
</ul>

<h2>12. ¿Cada cuánto tiempo se debe realizar?</h2>

<table>
    <thead>
        <tr>
            <th>Actividad</th>
            <th>Frecuencia orientativa</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Revisar actualizaciones</td>
            <td>Semanalmente.</td>
        </tr>
        <tr>
            <td>Revisar el antivirus</td>
            <td>Semanalmente.</td>
        </tr>
        <tr>
            <td>Eliminar archivos innecesarios</td>
            <td>Mensualmente o cuando sea necesario.</td>
        </tr>
        <tr>
            <td>Revisar programas instalados</td>
            <td>Cada 2 o 3 meses.</td>
        </tr>
        <tr>
            <td>Realizar copias de seguridad</td>
            <td>Regularmente, según la importancia de los archivos.</td>
        </tr>
        <tr>
            <td>Revisar el almacenamiento</td>
            <td>Mensualmente.</td>
        </tr>
    </tbody>
</table>

<h2>13. Preguntas frecuentes</h2>

<details>
    <summary>¿El mantenimiento de software mejora la velocidad?</summary>
    <p>
        Puede ayudar cuando existen programas innecesarios,
        poco espacio disponible o problemas relacionados con
        el software. Sin embargo, no soluciona todos los problemas
        de rendimiento.
    </p>
</details>

<details>
    <summary>¿Es necesario instalar un antivirus?</summary>
    <p>
        Es importante contar con protección contra amenazas.
        Windows incluye Microsoft Defender, que ofrece protección
        integrada para los equipos compatibles.
    </p>
</details>

<details>
    <summary>¿Debo desfragmentar un SSD?</summary>
    <p>
        No debes realizar una desfragmentación manual como si fuera
        un HDD. Windows administra la optimización de las unidades SSD
        mediante tareas adecuadas, como TRIM.
    </p>
</details>

<details>
    <summary>¿Puedo borrar todos los archivos temporales?</summary>
    <p>
        No es recomendable eliminar archivos sin revisarlos.
        Utiliza las herramientas de Windows y comprueba qué
        elementos se pueden quitar.
    </p>
</details>

<details>
    <summary>¿Por qué son importantes las copias de seguridad?</summary>
    <p>
        Porque permiten recuperar documentos y archivos importantes
        cuando ocurre una falla, pérdida o eliminación accidental.
    </p>
</details>

<h2>14. Conclusión</h2>

<p>
    El mantenimiento de software es fundamental para conservar
    una computadora segura, organizada y actualizada. Realizar
    revisiones periódicas, instalar actualizaciones, analizar
    el equipo con un antivirus y administrar correctamente
    el almacenamiento ayuda a prevenir problemas.
</p>

<p>
    También es importante crear copias de seguridad y evitar
    modificar archivos o configuraciones que no se conocen.
    Con estos cuidados se puede mantener el sistema operativo
    en mejores condiciones y prolongar la utilidad del equipo.
</p>

<h2>Temas relacionados</h2>

<ul>
    <li><a href="{{ route('limpiezainterna') }}">Limpieza interna</a></li>
    <li><a href="{{ route('limpiezaexterna') }}">Limpieza externa</a></li>
    <li><a href="{{ route('calendario') }}">Calendario de mantenimiento</a></li>
    <li><a href="{{ route('checklist') }}">Lista de revisión</a></li>
</ul>

@endsection
