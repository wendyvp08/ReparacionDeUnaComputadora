
@extends('layouts.app')

@section('titulo','BIOS')

@section('contenido')

<h1>Cómo entrar a la BIOS y al menú de arranque</h1>

<img class="imagen lado" src="{{ asset('imagenes/portada.svg') }}" alt="Ilustración de la BIOS de una computadora">

<p>
    La BIOS es un programa integrado en la tarjeta madre que se encarga de
    iniciar y revisar los componentes principales de una computadora antes
    de cargar el sistema operativo. En los equipos modernos también se
    utiliza UEFI, que es una versión más actual de este sistema.
</p>

<p>
    Entrar a la BIOS permite consultar información del equipo, revisar
    algunos dispositivos y modificar determinadas opciones de inicio.
    Por otra parte, el menú de arranque permite seleccionar desde qué
    dispositivo se iniciará la computadora, por ejemplo, desde un disco
    duro o una memoria USB.
</p>

<div class="limpiar"></div>

@include('partials.ficha',[
    'tiempo'=>'2 a 5 minutos',
    'nivel'=>'Básico',
    'costo'=>'Gratis',
    'herramientas'=>'Teclado y computadora'
])

<h2>1. ¿Qué es la BIOS?</h2>

<p>
    BIOS significa Sistema Básico de Entrada y Salida. Es un firmware
    que se encuentra en la tarjeta madre y ayuda a preparar el hardware
    para que la computadora pueda iniciar correctamente.
</p>

<p>Entre sus funciones principales se encuentran:</p>

<ul>
    <li>Comprobar que los componentes principales funcionen.</li>
    <li>Reconocer la memoria RAM y las unidades de almacenamiento.</li>
    <li>Permitir la configuración de ciertos dispositivos.</li>
    <li>Controlar el orden de arranque de la computadora.</li>
    <li>Iniciar el proceso para cargar Windows, Linux u otro sistema operativo.</li>
</ul>

<h2>2. Diferencia entre BIOS y UEFI</h2>

<p>
    BIOS y UEFI cumplen una función similar: preparar el equipo para
    iniciar el sistema operativo. Sin embargo, UEFI es una tecnología
    más moderna que ofrece mayores posibilidades de configuración.
</p>

<table>
    <thead>
        <tr>
            <th>Característica</th>
            <th>BIOS</th>
            <th>UEFI</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Antigüedad</td>
            <td>Tecnología tradicional</td>
            <td>Tecnología moderna</td>
        </tr>
        <tr>
            <td>Interfaz</td>
            <td>Generalmente sencilla</td>
            <td>Puede incluir gráficos y mouse</td>
        </tr>
        <tr>
            <td>Arranque</td>
            <td>Compatible con sistemas tradicionales</td>
            <td>Admite opciones modernas de arranque</td>
        </tr>
        <tr>
            <td>Seguridad</td>
            <td>Funciones más limitadas</td>
            <td>Puede incluir Secure Boot</td>
        </tr>
    </tbody>
</table>

<h2>3. Teclas para entrar a la BIOS según la marca</h2>

<p>
    Cada fabricante utiliza diferentes teclas para acceder a la BIOS
    o al menú de arranque. En muchos equipos es necesario presionar
    la tecla varias veces inmediatamente después de encenderlos.
</p>

<table>
    <thead>
        <tr>
            <th>Marca</th>
            <th>BIOS</th>
            <th>Menú de arranque</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>HP</td>
            <td><kbd>F10</kbd></td>
            <td><kbd>Esc</kbd> y luego <kbd>F9</kbd></td>
        </tr>
        <tr>
            <td>Dell</td>
            <td><kbd>F2</kbd></td>
            <td><kbd>F12</kbd></td>
        </tr>
        <tr>
            <td>Lenovo</td>
            <td><kbd>F1</kbd> o <kbd>F2</kbd></td>
            <td><kbd>F12</kbd></td>
        </tr>
        <tr>
            <td>Acer</td>
            <td><kbd>F2</kbd></td>
            <td><kbd>F12</kbd></td>
        </tr>
        <tr>
            <td>Asus</td>
            <td><kbd>F2</kbd> o <kbd>Supr</kbd></td>
            <td><kbd>F8</kbd></td>
        </tr>
    </tbody>
</table>

<div class="consejo">
    <strong>Importante:</strong> Las teclas pueden cambiar según el modelo
    de computadora y la versión del firmware. Consulta el manual del
    fabricante si las teclas indicadas no funcionan.
</div>

<h2>4. Pasos para entrar a la BIOS</h2>

<ol>
    <li>Apaga completamente la computadora.</li>
    <li>Localiza la tecla de acceso correspondiente a la marca del equipo.</li>
    <li>Enciende la computadora.</li>
    <li>Presiona repetidamente la tecla desde el inicio.</li>
    <li>Espera a que aparezca la pantalla de configuración de BIOS o UEFI.</li>
    <li>Utiliza las teclas indicadas en pantalla para desplazarte por las opciones.</li>
</ol>

<p>
    Si aparece el logotipo de Windows, probablemente no se presionó
    la tecla a tiempo. Apaga el equipo e intenta nuevamente.
</p>

<h2>5. Cómo entrar al menú de arranque</h2>

<p>
    El menú de arranque permite seleccionar temporalmente el dispositivo
    desde el cual se iniciará la computadora. Es especialmente útil cuando
    se necesita iniciar desde una memoria USB para instalar Windows o Linux.
</p>

<ol>
    <li>Conecta la memoria USB de arranque, si vas a utilizar una.</li>
    <li>Apaga la computadora.</li>
    <li>Enciende el equipo y presiona repetidamente la tecla del menú de arranque.</li>
    <li>Espera a que aparezca la lista de dispositivos disponibles.</li>
    <li>Selecciona el dispositivo correcto utilizando las teclas de dirección.</li>
    <li>Presiona <kbd>Enter</kbd> para confirmar.</li>
</ol>

<h2>6. Opciones principales de la BIOS</h2>

<p>
    Dentro de la BIOS o UEFI existen diferentes apartados. Los nombres
    pueden variar dependiendo del fabricante y del modelo.
</p>

<table>
    <thead>
        <tr>
            <th>Opción</th>
            <th>Función</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Main o Information</td>
            <td>Muestra información del procesador, memoria y equipo.</td>
        </tr>
        <tr>
            <td>Boot</td>
            <td>Permite consultar el orden de arranque.</td>
        </tr>
        <tr>
            <td>Security</td>
            <td>Incluye configuraciones relacionadas con la seguridad.</td>
        </tr>
        <tr>
            <td>Advanced</td>
            <td>Contiene configuraciones avanzadas del hardware.</td>
        </tr>
        <tr>
            <td>Exit</td>
            <td>Permite guardar cambios o salir sin guardarlos.</td>
        </tr>
    </tbody>
</table>

<h2>7. Recomendaciones antes de modificar la BIOS</h2>

<ul>
    <li>No cambies opciones que no conozcas.</li>
    <li>Anota la configuración original antes de realizar modificaciones.</li>
    <li>No desactives funciones de seguridad sin conocer sus consecuencias.</li>
    <li>No cambies el modo de almacenamiento sin verificar la compatibilidad del sistema.</li>
    <li>Si la computadora funciona correctamente, evita modificar configuraciones innecesarias.</li>
</ul>

<div class="consejo">
    <strong>Precaución:</strong> Una configuración incorrecta puede impedir
    que el sistema operativo inicie. Si no sabes qué opción modificar,
    consulta a un técnico o solicita ayuda a una persona con experiencia.
</div>

<h2>8. Problemas frecuentes</h2>

<h3>La computadora no entra a la BIOS</h3>
<p>
    Comprueba que estés utilizando la tecla correcta y presiónala varias
    veces inmediatamente después de encender el equipo.
</p>

<h3>El teclado no responde</h3>
<p>
    Comprueba la conexión del teclado. Si utilizas uno inalámbrico,
    prueba con un teclado USB compatible.
</p>

<h3>La memoria USB no aparece en el menú de arranque</h3>
<p>
    Comprueba que la memoria esté correctamente preparada, que funcione
    y que sea compatible con el modo de arranque del equipo.
</p>

<h3>La computadora inicia directamente Windows</h3>
<p>
    Es posible que no se haya presionado la tecla a tiempo o que el
    equipo utilice un inicio rápido. Consulta el procedimiento
    específico del fabricante.
</p>

<h2>9. Preguntas frecuentes</h2>

<details>
    <summary>¿Entrar a la BIOS puede dañar la computadora?</summary>
    <p>
        Entrar y consultar sus opciones normalmente no causa problemas.
        El riesgo aparece cuando se modifican configuraciones sin conocer
        su función.
    </p>
</details>

<details>
    <summary>¿Cuál es la diferencia entre BIOS y menú de arranque?</summary>
    <p>
        La BIOS permite configurar diferentes funciones del equipo,
        mientras que el menú de arranque sirve para seleccionar el
        dispositivo desde el que se iniciará la computadora.
    </p>
</details>

<details>
    <summary>¿Puedo instalar Windows desde el menú de arranque?</summary>
    <p>
        Sí. Puedes seleccionar una memoria USB que contenga los archivos
        de instalación preparados correctamente.
    </p>
</details>

<details>
    <summary>¿Es necesario entrar a la BIOS para usar la computadora?</summary>
    <p>
        No. La mayoría de las computadoras utilizan su configuración
        predeterminada y no necesitan que el usuario entre a la BIOS.
    </p>
</details>

<h2>10. Conclusión</h2>

<p>
    Conocer cómo entrar a la BIOS y al menú de arranque es importante
    para realizar tareas de diagnóstico, revisar componentes y preparar
    la instalación de un sistema operativo. Identificar las teclas
    correspondientes a cada fabricante facilita el acceso a estas
    herramientas y permite trabajar con mayor seguridad.
</p>

<h2>Temas relacionados</h2>

<ul>
    <li><a href="{{ route('instalarwindows') }}">Instalación de Windows</a></li>
    <li><a href="{{ route('instalarlinux') }}">Instalación de Linux</a></li>
    <li><a href="{{ route('particiones') }}">Particiones del disco</a></li>
</ul>

@endsection
