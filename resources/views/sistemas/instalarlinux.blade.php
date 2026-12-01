
@extends('layouts.app')
@section('titulo','Instalar Linux')
@section('contenido')

<h1>Cómo instalar Linux paso a paso</h1>

<img class="imagen lado" src="{{ asset('imagenes/linux.png') }}" alt="Instalación del sistema operativo Linux">

<p>Linux es un sistema operativo de código abierto que permite utilizar una computadora para realizar actividades escolares, laborales, personales y de programación. Se caracteriza por ofrecer diferentes distribuciones que se adaptan a las necesidades de cada usuario.</p>

<p>Instalar Linux puede ser una buena opción para aprovechar una computadora, aprender sobre sistemas operativos o utilizar herramientas de desarrollo. El proceso se realiza mediante una memoria USB que contiene los archivos necesarios para iniciar el instalador.</p>

<div class="limpiar"></div>

@include('partials.ficha',[
    'tiempo'=>'30 a 90 minutos',
    'nivel'=>'Intermedio',
    'costo'=>'Generalmente gratuito',
    'herramientas'=>'Computadora compatible, memoria USB de 8 GB o más, conexión a internet y respaldo de archivos'
])

<h2>¿Qué es Linux?</h2>

<p>Linux es el núcleo de un sistema operativo. Existen diferentes distribuciones que utilizan este núcleo y agregan programas, herramientas y entornos gráficos para ofrecer una experiencia completa.</p>

<p>Muchas distribuciones son gratuitas y permiten modificar o estudiar su código. También cuentan con comunidades de usuarios que publican documentación y ayudan a resolver problemas.</p>

<h2>Distribuciones de Linux más conocidas</h2>

<p>Una distribución es una versión de Linux que incluye herramientas y programas seleccionados para diferentes tipos de usuarios.</p>

<table>
    <thead>
        <tr>
            <th>Distribución</th>
            <th>Características</th>
            <th>Uso recomendado</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Ubuntu</td>
            <td>Interfaz sencilla, documentación amplia y comunidad activa.</td>
            <td>Principiantes y uso general.</td>
        </tr>
        <tr>
            <td>Linux Mint</td>
            <td>Entorno familiar y fácil de utilizar.</td>
            <td>Personas que comienzan a utilizar Linux.</td>
        </tr>
        <tr>
            <td>Fedora</td>
            <td>Incluye tecnologías y herramientas recientes.</td>
            <td>Desarrollo y usuarios con experiencia.</td>
        </tr>
        <tr>
            <td>Debian</td>
            <td>Conocido por su estabilidad y gran cantidad de paquetes.</td>
            <td>Computadoras personales y servidores.</td>
        </tr>
        <tr>
            <td>Linux Lite</td>
            <td>Distribución ligera y de uso sencillo.</td>
            <td>Equipos modestos compatibles.</td>
        </tr>
    </tbody>
</table>

<h2>Requisitos antes de instalar Linux</h2>

<p>Antes de comenzar, es importante revisar que la computadora sea compatible con la distribución elegida. Los requisitos pueden cambiar dependiendo de la versión y del entorno gráfico.</p>

<ul>
    <li>Una computadora compatible con la distribución.</li>
    <li>Una memoria USB de al menos 8 GB.</li>
    <li>Conexión a internet para descargar la imagen del sistema y posibles actualizaciones.</li>
    <li>Espacio disponible en el disco de almacenamiento.</li>
    <li>Una copia de seguridad de los archivos importantes.</li>
    <li>El cargador conectado si se utiliza una computadora portátil.</li>
</ul>

<h2>Preparar la memoria USB de instalación</h2>

<p>Para instalar Linux es necesario preparar una memoria USB de arranque. Esta memoria contiene una imagen ISO, que incluye los archivos del sistema operativo.</p>

<ol>
    <li><strong>Elegir una distribución:</strong> selecciona la versión de Linux que deseas instalar.</li>
    <li><strong>Descargar la imagen ISO:</strong> entra al sitio oficial de la distribución y descarga el archivo correspondiente.</li>
    <li><strong>Conectar la memoria USB:</strong> utiliza una memoria de al menos 8 GB.</li>
    <li><strong>Preparar la USB:</strong> utiliza una herramienta confiable para crear el medio de instalación a partir de la imagen ISO.</li>
    <li><strong>Esperar a que termine:</strong> comprueba que el programa haya finalizado correctamente.</li>
</ol>

<div class="consejo">
    <strong>Importante:</strong> preparar una USB de arranque normalmente elimina todos los archivos que contiene. Guarda primero cualquier información que necesites conservar.
</div>

<h2>Medidas de seguridad antes de instalar</h2>

<p>Antes de modificar el disco o instalar otro sistema operativo, es importante tomar algunas precauciones.</p>

<ul>
    <li>Respaldar documentos, fotografías y archivos importantes.</li>
    <li>Comprobar que la memoria USB contiene la distribución correcta.</li>
    <li>Verificar cuánto espacio libre existe en el disco.</li>
    <li>Si se desea conservar Windows, identificar cuidadosamente sus particiones.</li>
    <li>Comprobar la compatibilidad del equipo con la distribución elegida.</li>
    <li>Mantener la computadora conectada a la corriente durante el proceso.</li>
</ul>

<h2>Pasos para instalar Linux</h2>

<p>Después de preparar la memoria USB, se puede iniciar el proceso de instalación. Los nombres de algunas opciones pueden variar según la distribución.</p>

<ol>
    <li><strong>Conectar la memoria USB:</strong> inserta la memoria que contiene los archivos de instalación.</li>

    <li><strong>Iniciar desde la USB:</strong> reinicia la computadora y selecciona la memoria desde el menú de arranque. Puedes consultar la guía de <a href="{{ route('bios') }}">configuración de BIOS</a>.</li>

    <li><strong>Seleccionar la opción de inicio:</strong> cuando aparezca el menú de Linux, elige la opción para probar o iniciar el sistema.</li>

    <li><strong>Probar Linux:</strong> algunas distribuciones permiten utilizar el sistema desde la memoria USB sin instalarlo. Esto ayuda a comprobar si funcionan la pantalla, el teclado, el sonido y la conexión de red.</li>

    <li><strong>Abrir el instalador:</strong> desde el escritorio, selecciona el icono o la opción llamada <em>Instalar</em>.</li>

    <li><strong>Elegir el idioma:</strong> selecciona el idioma que deseas utilizar durante la instalación.</li>

    <li><strong>Configurar el teclado:</strong> selecciona la distribución de teclado que corresponda a tu equipo.</li>

    <li><strong>Configurar la conexión:</strong> conecta la computadora a internet si el instalador ofrece esta opción.</li>

    <li><strong>Seleccionar el tipo de instalación:</strong> elige la opción que corresponda a tus necesidades, teniendo cuidado con las opciones que modifican el disco.</li>

    <li><strong>Revisar las particiones:</strong> comprueba cuidadosamente qué disco y particiones se utilizarán antes de confirmar los cambios.</li>

    <li><strong>Crear el usuario:</strong> escribe tu nombre, el nombre del equipo y una contraseña segura.</li>

    <li><strong>Esperar la instalación:</strong> el sistema copiará los archivos y configurará los componentes necesarios.</li>

    <li><strong>Finalizar:</strong> cuando aparezca el mensaje correspondiente, reinicia la computadora y retira la memoria USB cuando el instalador lo indique.</li>
</ol>

<div class="consejo">
    <strong>Precaución:</strong> la opción de borrar el disco elimina los sistemas y archivos que se encuentren en la unidad seleccionada. Si deseas conservar Windows o tienes dudas sobre las particiones, no continúes hasta recibir ayuda de una persona con experiencia.
</div>

<h2>Formas de instalar Linux</h2>

<p>Existen diferentes maneras de instalar Linux dependiendo de si se desea utilizar únicamente este sistema operativo o conservar otro sistema instalado.</p>

<table>
    <thead>
        <tr>
            <th>Tipo de instalación</th>
            <th>Descripción</th>
            <th>Consideración</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Instalación limpia</td>
            <td>Linux ocupa el espacio de almacenamiento seleccionado.</td>
            <td>Puede borrar los datos y sistemas existentes.</td>
        </tr>
        <tr>
            <td>Junto a Windows</td>
            <td>Permite conservar ambos sistemas operativos en una computadora compatible.</td>
            <td>Necesita espacio suficiente y una configuración correcta.</td>
        </tr>
        <tr>
            <td>Máquina virtual</td>
            <td>Linux se ejecuta dentro de un programa instalado en otro sistema operativo.</td>
            <td>Es útil para aprender sin modificar las particiones principales.</td>
        </tr>
        <tr>
            <td>USB en modo prueba</td>
            <td>Permite utilizar Linux temporalmente desde la memoria USB.</td>
            <td>Los cambios pueden no conservarse al reiniciar.</td>
        </tr>
    </tbody>
</table>

<h2>Configuración después de instalar Linux</h2>

<p>Cuando termine la instalación, es recomendable realizar algunas configuraciones para preparar el sistema.</p>

<ul>
    <li>Comprobar que el idioma y la distribución del teclado sean correctos.</li>
    <li>Conectarse a una red de internet.</li>
    <li>Instalar las actualizaciones disponibles.</li>
    <li>Revisar que el sonido y la pantalla funcionen correctamente.</li>
    <li>Comprobar el funcionamiento de Wi-Fi y Bluetooth.</li>
    <li>Instalar los programas necesarios.</li>
    <li>Configurar las opciones de privacidad y seguridad.</li>
</ul>

<h2>Actualizar Linux</h2>

<p>Las actualizaciones permiten corregir errores, mejorar la seguridad y mantener los programas en versiones recientes. La mayoría de las distribuciones incluyen una herramienta gráfica para administrar las actualizaciones.</p>

<p>También existen comandos para actualizar el sistema. Por ejemplo, en Ubuntu y distribuciones basadas en Debian se utiliza la terminal:</p>

<pre>
sudo apt update
sudo apt upgrade
</pre>

<p>El primer comando actualiza la información de los paquetes disponibles y el segundo instala las actualizaciones correspondientes. Estos comandos son específicos de distribuciones que utilizan APT.</p>

<h2>Problemas comunes durante la instalación</h2>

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
            <td>La USB no inicia</td>
            <td>El medio de instalación puede estar mal preparado.</td>
            <td>Verificar la imagen ISO y la memoria USB.</td>
        </tr>
        <tr>
            <td>No aparece el disco</td>
            <td>Puede existir una incompatibilidad o faltar un controlador.</td>
            <td>Consultar la documentación del fabricante.</td>
        </tr>
        <tr>
            <td>No funciona el Wi-Fi</td>
            <td>Puede faltar compatibilidad con el adaptador inalámbrico.</td>
            <td>Consultar la lista de dispositivos compatibles de la distribución.</td>
        </tr>
        <tr>
            <td>La pantalla aparece en negro</td>
            <td>Puede existir un problema de compatibilidad gráfica.</td>
            <td>Consultar las opciones de inicio recomendadas por la distribución.</td>
        </tr>
        <tr>
            <td>Linux no aparece al encender</td>
            <td>Puede existir un problema con el orden de arranque o el gestor de inicio.</td>
            <td>Revisar la configuración de arranque con ayuda técnica.</td>
        </tr>
        <tr>
            <td>La instalación se detiene</td>
            <td>Puede haber errores en la memoria USB o en los archivos descargados.</td>
            <td>Comprobar el medio de instalación y volver a consultar la documentación oficial.</td>
        </tr>
    </tbody>
</table>

<h2>Preguntas frecuentes</h2>

<details>
    <summary>¿Linux es gratuito?</summary>
    <p>Muchas distribuciones de Linux se pueden descargar y utilizar gratuitamente. Algunas empresas también ofrecen servicios de soporte o versiones especializadas.</p>
</details>

<details>
    <summary>¿Puedo instalar Linux junto a Windows?</summary>
    <p>Sí. Algunas distribuciones permiten instalar ambos sistemas operativos en una misma computadora. Es necesario comprobar la compatibilidad y preparar correctamente el espacio de almacenamiento.</p>
</details>

<details>
    <summary>¿Necesito internet para instalar Linux?</summary>
    <p>No siempre. Algunas distribuciones permiten instalarse sin conexión, aunque internet es recomendable para descargar actualizaciones y programas adicionales.</p>
</details>

<details>
    <summary>¿Puedo probar Linux sin instalarlo?</summary>
    <p>Sí. Algunas distribuciones incluyen un modo de prueba que permite utilizar el sistema desde una memoria USB sin modificar la instalación principal del disco.</p>
</details>

<details>
    <summary>¿Linux puede utilizarse en computadoras antiguas?</summary>
    <p>Algunas distribuciones tienen requisitos modestos y pueden funcionar en equipos antiguos compatibles. Es necesario revisar los requisitos de la versión elegida.</p>
</details>

<details>
    <summary>¿Se puede utilizar Linux para estudiar y trabajar?</summary>
    <p>Sí. Existen programas para navegar por internet, crear documentos, programar, editar imágenes y realizar muchas otras actividades.</p>
</details>

<h2>Importancia de instalar Linux correctamente</h2>

<p>Instalar Linux permite conocer otro sistema operativo y aprovechar diferentes herramientas de software libre. También ayuda a desarrollar conocimientos sobre administración de sistemas, almacenamiento y mantenimiento de computadoras.</p>

<p>Para realizar una instalación segura es importante respaldar los archivos, comprobar la compatibilidad del equipo y revisar cuidadosamente las opciones relacionadas con las particiones. Así se puede disfrutar de Linux sin poner en riesgo la información existente.</p>

<h2>Temas relacionados</h2>

<ul>
    <li><a href="{{ route('bios') }}">Configuración de la BIOS</a></li>
    <li><a href="{{ route('instalarwindows') }}">Instalación de Windows</a></li>
    <li><a href="{{ route('particiones') }}">Particiones del disco</a></li>
</ul>

@endsection
