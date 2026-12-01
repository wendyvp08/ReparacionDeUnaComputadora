
@extends('layouts.app')
@section('titulo','Instalar Windows')
@section('contenido')

<h1>Cómo instalar Windows paso a paso</h1>

<img class="imagen lado" src="{{ asset('imagenes/windows.svg') }}" alt="Instalación del sistema operativo Windows">

<p>Windows es uno de los sistemas operativos más utilizados en las computadoras. Se encarga de administrar los recursos del equipo y permite ejecutar programas, utilizar dispositivos y organizar archivos.</p>

<p>Instalar Windows es necesario cuando se arma una computadora nueva, se reemplaza el disco de almacenamiento o se necesita realizar una instalación limpia para solucionar problemas del sistema. Antes de comenzar, es importante preparar una memoria USB y respaldar los archivos personales.</p>

<div class="limpiar"></div>

@include('partials.ficha',[
    'tiempo'=>'De 30 a 90 minutos',
    'nivel'=>'Intermedio',
    'costo'=>'Generalmente gratuito si se cuenta con una licencia válida',
    'herramientas'=>'Computadora, memoria USB de 8 GB o más, conexión a internet y respaldo de archivos'
])

<h2>¿Qué se necesita antes de instalar Windows?</h2>

<p>Antes de comenzar la instalación, es necesario comprobar que la computadora cumpla con los requisitos de la versión de Windows que se desea instalar. También se debe preparar el medio de instalación.</p>

<ul>
    <li>Una memoria USB de al menos 8 GB. Su contenido se eliminará durante la preparación.</li>
    <li>Una computadora compatible con la versión de Windows.</li>
    <li>Una conexión a internet para descargar los archivos necesarios y las actualizaciones.</li>
    <li>Una licencia válida de Windows, si es necesaria para activar el sistema.</li>
    <li>Una copia de seguridad de documentos, fotografías y demás archivos importantes.</li>
    <li>El cargador conectado si se utiliza una computadora portátil.</li>
</ul>

<h2>¿Qué es una instalación limpia?</h2>

<p>Una instalación limpia consiste en instalar Windows desde cero en una unidad de almacenamiento. Este procedimiento puede eliminar los programas, configuraciones y archivos que se encuentren en la partición seleccionada.</p>

<p>Por eso, antes de continuar, se recomienda guardar los archivos importantes en otro dispositivo o servicio de almacenamiento.</p>

<h2>Preparar la memoria USB de instalación</h2>

<p>Para instalar Windows se necesita una memoria USB que contenga los archivos de instalación. Microsoft proporciona una herramienta oficial para crear este medio.</p>

<ol>
    <li>Entra al sitio oficial de descarga de Windows de Microsoft.</li>
    <li>Selecciona la versión de Windows compatible con tu computadora.</li>
    <li>Descarga la herramienta de creación de medios cuando esté disponible.</li>
    <li>Conecta una memoria USB de al menos 8 GB.</li>
    <li>Ejecuta la herramienta y sigue las instrucciones que aparecen en pantalla.</li>
    <li>Selecciona la memoria USB como medio de instalación.</li>
    <li>Espera a que termine la descarga y preparación de los archivos.</li>
</ol>

<p><strong>Importante:</strong> la preparación de la memoria USB elimina los datos que contiene. Comprueba que no tenga archivos que necesites conservar.</p>

<h2>Pasos para instalar Windows</h2>

<p>Una vez preparada la memoria USB, se puede comenzar con la instalación del sistema operativo.</p>

<ol>
    <li><strong>Respalda tus archivos:</strong> guarda documentos, fotografías y otros datos importantes en un lugar seguro.</li>

    <li><strong>Conecta la memoria USB:</strong> inserta la memoria de instalación en un puerto USB de la computadora.</li>

    <li><strong>Accede al menú de arranque:</strong> reinicia el equipo y utiliza la tecla correspondiente al menú de arranque. Puedes consultar la guía de <a href="{{ route('bios') }}">configuración de BIOS</a> para conocer más sobre esta función.</li>

    <li><strong>Selecciona la memoria USB:</strong> elige el dispositivo que contiene los archivos de instalación de Windows.</li>

    <li><strong>Configura el idioma:</strong> cuando aparezca el instalador, selecciona el idioma, el formato de hora y el tipo de teclado.</li>

    <li><strong>Inicia la instalación:</strong> pulsa el botón <em>Instalar ahora</em> para continuar.</li>

    <li><strong>Introduce la licencia:</strong> si el instalador la solicita, escribe tu clave de producto válida. Si corresponde, puedes seleccionar la opción para hacerlo más tarde.</li>

    <li><strong>Selecciona la edición:</strong> elige la edición de Windows que corresponda a tu licencia.</li>

    <li><strong>Elige el tipo de instalación:</strong> selecciona <em>Personalizada</em> cuando necesites realizar una instalación limpia.</li>

    <li><strong>Revisa las unidades:</strong> identifica cuidadosamente el disco y la partición donde se instalará Windows. No elimines ni formatees particiones si no estás seguro de su contenido.</li>

    <li><strong>Comienza la instalación:</strong> selecciona la unidad correspondiente y continúa con las instrucciones del instalador.</li>

    <li><strong>Espera los reinicios:</strong> Windows copiará los archivos y realizará varios reinicios. No apagues la computadora durante este proceso.</li>

    <li><strong>Configura el sistema:</strong> sigue las instrucciones para elegir región, teclado, conexión a internet y cuenta de usuario.</li>
</ol>

<div class="consejo">
    <strong>Consejo:</strong> si tienes dudas sobre qué partición seleccionar o existe información importante en el disco, detén el proceso y solicita ayuda a una persona con experiencia antes de continuar.
</div>

<h2>Configuración después de instalar Windows</h2>

<p>Cuando termine la instalación, es necesario realizar algunas configuraciones para que la computadora funcione correctamente.</p>

<ul>
    <li>Configurar la región y el idioma del sistema.</li>
    <li>Conectar la computadora a una red de internet.</li>
    <li>Configurar una cuenta de usuario.</li>
    <li>Revisar las actualizaciones disponibles.</li>
    <li>Comprobar que el teclado, el sonido, la pantalla y la conexión de red funcionen correctamente.</li>
    <li>Instalar los programas que se necesiten.</li>
</ul>

<h2>Instalar los controladores</h2>

<p>Los controladores permiten que Windows se comunique correctamente con los componentes de la computadora. Algunos dispositivos pueden no funcionar de manera adecuada hasta que se instalen sus controladores.</p>

<table>
    <thead>
        <tr>
            <th>Controlador</th>
            <th>Función</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Gráficos</td>
            <td>Permite utilizar correctamente la tarjeta gráfica.</td>
        </tr>
        <tr>
            <td>Audio</td>
            <td>Permite reproducir y grabar sonido.</td>
        </tr>
        <tr>
            <td>Red</td>
            <td>Permite conectarse a internet mediante Wi-Fi o cable.</td>
        </tr>
        <tr>
            <td>Chipset</td>
            <td>Ayuda a que la placa base y sus componentes se comuniquen.</td>
        </tr>
        <tr>
            <td>Bluetooth</td>
            <td>Permite conectar dispositivos inalámbricos compatibles.</td>
        </tr>
    </tbody>
</table>

<p>Se recomienda obtener los controladores desde Windows Update o desde el sitio oficial del fabricante de la computadora o de sus componentes.</p>

<h2>Comprobaciones después de la instalación</h2>

<p>Antes de dar por terminado el trabajo, comprueba que el sistema operativo y los componentes principales funcionen correctamente.</p>

<ul>
    <li>Verifica que Windows inicie sin mostrar errores.</li>
    <li>Comprueba que exista conexión a internet.</li>
    <li>Revisa que el sonido funcione.</li>
    <li>Comprueba que la resolución de pantalla sea adecuada.</li>
    <li>Revisa si existen controladores pendientes.</li>
    <li>Comprueba que el disco de almacenamiento tenga el espacio esperado.</li>
    <li>Realiza las actualizaciones disponibles.</li>
</ul>

<h2>Errores comunes durante la instalación</h2>

<table>
    <thead>
        <tr>
            <th>Problema</th>
            <th>Posible causa</th>
            <th>Recomendación</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>La USB no aparece</td>
            <td>El equipo no reconoce la memoria o el medio de instalación.</td>
            <td>Comprueba la memoria USB y consulta el manual del equipo.</td>
        </tr>
        <tr>
            <td>No aparece el disco</td>
            <td>Puede faltar un controlador de almacenamiento o existir un problema de conexión.</td>
            <td>Consulta la documentación del fabricante.</td>
        </tr>
        <tr>
            <td>La instalación se detiene</td>
            <td>Puede haber archivos dañados o problemas con el dispositivo.</td>
            <td>Verifica el medio de instalación y los requisitos del equipo.</td>
        </tr>
        <tr>
            <td>No hay conexión a internet</td>
            <td>Puede faltar el controlador de red.</td>
            <td>Consulta los controladores oficiales del fabricante.</td>
        </tr>
        <tr>
            <td>Windows no se activa</td>
            <td>La licencia puede no corresponder a la edición instalada.</td>
            <td>Verifica el estado de activación y la licencia.</td>
        </tr>
    </tbody>
</table>

<h2>Preguntas frecuentes</h2>

<details>
    <summary>¿Cuánto tiempo tarda instalar Windows?</summary>
    <p>El tiempo depende de la velocidad de la computadora, el dispositivo de almacenamiento y la conexión a internet. Puede tardar entre 30 y 90 minutos o más.</p>
</details>

<details>
    <summary>¿Se borran mis archivos al instalar Windows?</summary>
    <p>Depende del tipo de instalación y de las opciones seleccionadas. Una instalación limpia puede eliminar los datos de la partición elegida, por lo que siempre se debe realizar un respaldo.</p>
</details>

<details>
    <summary>¿Necesito internet para instalar Windows?</summary>
    <p>Algunas etapas pueden realizarse sin conexión, pero internet es recomendable para descargar actualizaciones, controladores y completar ciertas configuraciones.</p>
</details>

<details>
    <summary>¿Qué sucede si apago la computadora durante la instalación?</summary>
    <p>Interrumpir el proceso puede provocar errores y dejar Windows sin instalar correctamente. Es importante mantener el equipo conectado a la corriente y esperar a que termine.</p>
</details>

<details>
    <summary>¿Debo instalar los controladores después?</summary>
    <p>Sí. Es importante comprobar que los controladores estén actualizados para que los componentes funcionen correctamente.</p>
</details>

<details>
    <summary>¿Puedo instalar Windows en una computadora nueva?</summary>
    <p>Sí, siempre que el equipo cumpla con los requisitos del sistema operativo y tenga una unidad de almacenamiento compatible.</p>
</details>

<h2>Importancia de instalar correctamente Windows</h2>

<p>Instalar Windows de manera adecuada permite que la computadora cuente con un sistema operativo funcional para utilizar programas, administrar archivos y realizar diferentes actividades. También ayuda a preparar el equipo para recibir actualizaciones y controladores.</p>

<p>Es importante seguir cada paso con cuidado, respaldar la información y comprobar la compatibilidad del equipo antes de comenzar.</p>

<h2>Temas relacionados</h2>

<ul>
    <li><a href="{{ route('bios') }}">Cómo configurar la BIOS</a></li>
    <li><a href="{{ route('instalarlinux') }}">Cómo instalar Linux</a></li>
    <li><a href="{{ route('particiones') }}">Cómo funcionan las particiones del disco</a></li>
</ul>

@endsection
