
@extends('layouts.app')
@section('titulo','Particiones')
@section('contenido')

<h1>Particiones del disco duro</h1>

<img class="imagen lado" src="{{ asset('imagenes/discoduro.svg') }}" alt="Disco duro y almacenamiento de una computadora">

<p>Una partición es una división lógica de una unidad de almacenamiento, como un disco duro o una unidad SSD. Permite organizar el espacio disponible en diferentes secciones para guardar el sistema operativo, los programas y los archivos personales.</p>

<p>Aunque una unidad tenga varias particiones, todas pertenecen al mismo dispositivo físico. Esta organización facilita la administración de los datos y permite utilizar diferentes particiones para distintas funciones.</p>

<div class="limpiar"></div>

<h2>¿Para qué sirven las particiones?</h2>

<p>Las particiones permiten distribuir el espacio de almacenamiento de acuerdo con las necesidades del usuario. Por ejemplo, se puede utilizar una partición para instalar Windows y otra para guardar documentos, fotografías y videos.</p>

<ul>
    <li>Organizar los archivos y documentos.</li>
    <li>Separar el sistema operativo de los datos personales.</li>
    <li>Facilitar la instalación de diferentes sistemas operativos.</li>
    <li>Administrar mejor el espacio disponible.</li>
    <li>Preparar una unidad para instalar un sistema operativo.</li>
    <li>Facilitar ciertos procesos de mantenimiento y recuperación.</li>
</ul>

<h2>Tipos de particiones</h2>

<p>Existen diferentes tipos de particiones, dependiendo del esquema utilizado para organizar el disco.</p>

<table>
    <thead>
        <tr>
            <th>Tipo</th>
            <th>Descripción</th>
            <th>Uso</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Primaria</td>
            <td>Partición que puede contener un sistema operativo o archivos.</td>
            <td>Instalación de Windows y almacenamiento.</td>
        </tr>
        <tr>
            <td>Extendida</td>
            <td>Tipo de partición utilizado en discos MBR para contener unidades lógicas.</td>
            <td>Organización de varias unidades lógicas.</td>
        </tr>
        <tr>
            <td>Lógica</td>
            <td>Unidad creada dentro de una partición extendida MBR.</td>
            <td>Almacenamiento de archivos.</td>
        </tr>
        <tr>
            <td>De recuperación</td>
            <td>Contiene herramientas para recuperar o reparar el sistema.</td>
            <td>Solución de problemas de Windows.</td>
        </tr>
        <tr>
            <td>EFI</td>
            <td>Partición especial que contiene archivos necesarios para iniciar el sistema en equipos UEFI.</td>
            <td>Arranque de Windows y otros sistemas compatibles.</td>
        </tr>
    </tbody>
</table>

<h2>¿Qué son MBR y GPT?</h2>

<p>MBR y GPT son dos estilos de partición que indican cómo se organiza la información de las particiones dentro de una unidad de almacenamiento.</p>

<table>
    <thead>
        <tr>
            <th>Característica</th>
            <th>MBR</th>
            <th>GPT</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Nombre</td>
            <td>Master Boot Record</td>
            <td>GUID Partition Table</td>
        </tr>
        <tr>
            <td>Compatibilidad</td>
            <td>Equipos antiguos con BIOS y algunos sistemas compatibles.</td>
            <td>Equipos modernos con UEFI.</td>
        </tr>
        <tr>
            <td>Capacidad habitual máxima</td>
            <td>Aproximadamente 2 TB con sectores de 512 bytes.</td>
            <td>Admite capacidades mucho mayores.</td>
        </tr>
        <tr>
            <td>Número de particiones</td>
            <td>Hasta 4 particiones primarias, o 3 primarias y 1 extendida.</td>
            <td>Normalmente hasta 128 particiones en Windows.</td>
        </tr>
        <tr>
            <td>Uso recomendado</td>
            <td>Equipos antiguos que necesitan compatibilidad con MBR.</td>
            <td>Computadoras modernas con UEFI.</td>
        </tr>
    </tbody>
</table>

<p>En general, GPT es la opción recomendada para computadoras modernas que utilizan UEFI, mientras que MBR se conserva principalmente para equipos o sistemas que necesitan compatibilidad con tecnologías anteriores.</p>

<h2>Diferencias entre una partición y un disco físico</h2>

<p>Es importante no confundir una partición con un disco duro. Un disco físico es el dispositivo donde se almacena la información, mientras que una partición es una división lógica de ese espacio.</p>

<ul>
    <li><strong>Disco físico:</strong> es el dispositivo completo, como un HDD o SSD.</li>
    <li><strong>Partición:</strong> es una sección lógica creada dentro del disco.</li>
    <li><strong>Unidad de almacenamiento:</strong> es la forma en que el sistema operativo presenta un volumen para guardar información, por ejemplo, la unidad C:.</li>
</ul>

<h2>Ejemplo de distribución de particiones</h2>

<p>Una computadora con un disco de 500 GB puede organizar su almacenamiento de diferentes maneras. Una opción es reservar una parte para Windows y otra para los documentos personales.</p>

<table>
    <thead>
        <tr>
            <th>Partición</th>
            <th>Espacio de ejemplo</th>
            <th>Función</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Sistema (C:)</td>
            <td>200 GB</td>
            <td>Windows y programas instalados.</td>
        </tr>
        <tr>
            <td>Datos (D:)</td>
            <td>300 GB</td>
            <td>Documentos, fotografías y archivos personales.</td>
        </tr>
    </tbody>
</table>

<div class="consejo">
    <strong>Consejo:</strong> la distribución depende de la capacidad del disco y de los programas que se utilizarán. No existe una cantidad única de espacio para Windows. También es importante recordar que separar los archivos en particiones del mismo disco no sustituye una copia de seguridad.
</div>

<h2>¿Cómo crear una partición en Windows?</h2>

<p>Windows incluye una herramienta llamada Administración de discos, que permite consultar las unidades y administrar sus particiones. Antes de realizar cambios, es necesario respaldar los archivos importantes.</p>

<ol>
    <li><strong>Abrir la herramienta:</strong> busca Administración de discos desde el menú de inicio de Windows.</li>

    <li><strong>Identificar el disco:</strong> revisa las unidades disponibles y localiza el disco donde deseas realizar cambios.</li>

    <li><strong>Revisar el espacio:</strong> comprueba si existe espacio sin asignar o si es posible reducir un volumen.</li>

    <li><strong>Reducir un volumen:</strong> si necesitas crear espacio, puedes utilizar la opción Reducir volumen, siempre que exista espacio disponible y se hayan respaldado los datos.</li>

    <li><strong>Crear un nuevo volumen:</strong> en el espacio sin asignar, utiliza la opción Nuevo volumen simple y sigue las instrucciones del asistente.</li>

    <li><strong>Asignar una letra:</strong> selecciona una letra disponible para identificar la nueva unidad.</li>

    <li><strong>Elegir el formato:</strong> selecciona un sistema de archivos compatible, como NTFS para una unidad de uso habitual en Windows.</li>

    <li><strong>Finalizar:</strong> revisa las opciones antes de confirmar y comprueba que la nueva unidad aparezca correctamente.</li>
</ol>

<div class="consejo">
    <strong>Importante:</strong> modificar o eliminar particiones incorrectamente puede provocar la pérdida de información o impedir que Windows inicie. No elimines particiones EFI, de recuperación o del sistema si no conoces su función. Si no estás seguro, solicita ayuda técnica.
</div>

<h2>¿Qué es el formato NTFS?</h2>

<p>NTFS es un sistema de archivos utilizado principalmente por Windows. Se encarga de organizar cómo se guardan, identifican y administran los archivos dentro de una partición.</p>

<table>
    <thead>
        <tr>
            <th>Sistema de archivos</th>
            <th>Características</th>
            <th>Uso habitual</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>NTFS</td>
            <td>Permite administrar permisos, archivos grandes y funciones de seguridad.</td>
            <td>Discos internos con Windows.</td>
        </tr>
        <tr>
            <td>FAT32</td>
            <td>Tiene amplia compatibilidad, pero limita el tamaño de cada archivo a 4 GB.</td>
            <td>Dispositivos antiguos y algunas memorias USB.</td>
        </tr>
        <tr>
            <td>exFAT</td>
            <td>Admite archivos grandes y funciona con diferentes sistemas operativos.</td>
            <td>Memorias USB y discos externos.</td>
        </tr>
    </tbody>
</table>

<h2>Errores comunes al trabajar con particiones</h2>

<table>
    <thead>
        <tr>
            <th>Error</th>
            <th>Consecuencia</th>
            <th>Recomendación</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Eliminar una partición sin revisarla</td>
            <td>Se pueden perder archivos o herramientas de recuperación.</td>
            <td>Identificar su función antes de modificarla.</td>
        </tr>
        <tr>
            <td>Elegir MBR o GPT incorrectamente</td>
            <td>Puede haber incompatibilidad con el modo de arranque.</td>
            <td>Comprobar si el equipo utiliza BIOS o UEFI.</td>
        </tr>
        <tr>
            <td>Asignar poco espacio al sistema</td>
            <td>Windows y los programas pueden quedarse sin espacio.</td>
            <td>Planificar la distribución según las necesidades.</td>
        </tr>
        <tr>
            <td>Formatear la unidad equivocada</td>
            <td>Se puede borrar información importante.</td>
            <td>Verificar cuidadosamente el disco y la partición.</td>
        </tr>
        <tr>
            <td>No realizar respaldos</td>
            <td>Los datos pueden perderse si ocurre un error.</td>
            <td>Guardar una copia de seguridad antes de realizar cambios.</td>
        </tr>
    </tbody>
</table>

<h2>Preguntas frecuentes</h2>

<details>
    <summary>¿Cuántas particiones puede tener un disco?</summary>
    <p>Depende del estilo de partición. MBR permite hasta cuatro particiones primarias o una combinación de particiones primarias y extendidas. GPT admite muchas más; Windows normalmente permite hasta 128.</p>
</details>

<details>
    <summary>¿Es obligatorio dividir un disco en particiones?</summary>
    <p>No. Una computadora puede utilizar una sola partición principal para el sistema y los archivos, además de las particiones especiales que necesite el sistema operativo.</p>
</details>

<details>
    <summary>¿Qué estilo es mejor, MBR o GPT?</summary>
    <p>GPT suele ser la mejor opción para computadoras modernas que utilizan UEFI, ya que admite discos de mayor capacidad y más particiones.</p>
</details>

<details>
    <summary>¿Puedo cambiar MBR a GPT?</summary>
    <p>Sí, existen herramientas que permiten realizar la conversión en determinadas condiciones. Antes de hacerlo se deben comprobar los requisitos, la compatibilidad y realizar un respaldo de los datos.</p>
</details>

<details>
    <summary>¿Crear una partición borra los archivos?</summary>
    <p>Crear una partición en espacio sin asignar normalmente no elimina los archivos de otras particiones. Sin embargo, reducir, formatear o modificar volúmenes puede implicar riesgos, por lo que siempre se recomienda realizar un respaldo.</p>
</details>

<details>
    <summary>¿Una partición protege mis archivos si se daña el disco?</summary>
    <p>No. Si las particiones están en el mismo disco físico y este falla, todas pueden verse afectadas. Para proteger los archivos es necesario guardar copias en otro dispositivo o servicio de almacenamiento.</p>
</details>

<h2>Importancia de organizar las particiones</h2>

<p>Las particiones permiten aprovechar y organizar el espacio de almacenamiento de una computadora. Con una distribución adecuada es posible separar el sistema operativo de los archivos personales y administrar mejor la información.</p>

<p>Antes de crear, eliminar, formatear o modificar una partición, es importante conocer su función, comprobar la compatibilidad del equipo y realizar una copia de seguridad. De esta manera se reducen los riesgos de perder información.</p>

<h2>Temas relacionados</h2>

<ul>
    <li><a href="{{ route('bios') }}">Configuración de la BIOS</a></li>
    <li><a href="{{ route('instalarwindows') }}">Instalación de Windows</a></li>
    <li><a href="{{ route('instalarlinux') }}">Instalación de Linux</a></li>
</ul>

@endsection
