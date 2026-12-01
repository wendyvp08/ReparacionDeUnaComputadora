
@extends('layouts.app')
@section('titulo','Cambio de disco duro')
@section('contenido')

<h1>Cómo cambiar el disco duro</h1>

<img class="imagen lado" src="{{ asset('imagenes/discoduro.svg') }}" alt="Disco duro de una computadora">

<p>
El disco duro es un componente encargado de almacenar el sistema operativo,
los programas y los archivos personales de una computadora. Con el paso
del tiempo puede presentar fallas, quedarse sin espacio o funcionar
lentamente, haciendo necesario reemplazarlo por una nueva unidad.
</p>

<p>
Cambiar un disco duro por una unidad nueva permite recuperar el espacio
de almacenamiento y, si se instala un SSD compatible, mejorar la velocidad
de inicio del sistema y la apertura de programas.
</p>

<div class="limpiar"></div>

@include('partials.ficha',[
    'tiempo'=>'30 a 60 minutos',
    'nivel'=>'Intermedio',
    'costo'=>'Disco SSD o HDD: de 400 a 1,500 pesos aproximadamente',
    'herramientas'=>'Desarmador Phillips, pulsera antiestática, recipiente para tornillos y unidad de almacenamiento nueva'
])

<h2>¿Para qué sirve el disco duro?</h2>

<p>
El disco duro permite guardar información de manera permanente, incluso
cuando la computadora está apagada. En él se almacenan documentos,
fotografías, videos, aplicaciones y el sistema operativo.
</p>

<p>
Existen diferentes tipos de unidades de almacenamiento. Cada una tiene
características particulares de velocidad, capacidad, tamaño y conexión.
Por eso es importante comprobar la compatibilidad antes de comprar
un repuesto.
</p>

<h2>Señales de que necesitas cambiarlo</h2>

<ul>
    <li>La computadora tarda demasiado en iniciar.</li>
    <li>Los archivos tardan mucho en abrirse o guardarse.</li>
    <li>Aparecen errores frecuentes al leer o guardar información.</li>
    <li>El sistema operativo presenta bloqueos inesperados.</li>
    <li>La computadora no reconoce la unidad de almacenamiento.</li>
    <li>Un programa de diagnóstico indica problemas en el disco.</li>
    <li>El disco duro mecánico produce ruidos anormales.</li>
    <li>La capacidad de almacenamiento resulta insuficiente.</li>
</ul>

<p>
<strong>Importante:</strong> si el disco presenta ruidos anormales o señales
de daño físico, evita seguir utilizándolo. Si contiene información importante,
solicita asesoría especializada para intentar recuperarla.
</p>

<h2>Tipos de unidades de almacenamiento</h2>

<table>
<thead>
<tr>
    <th>Tipo</th>
    <th>Características</th>
    <th>Uso recomendado</th>
</tr>
</thead>
<tbody>
<tr>
    <td>HDD</td>
    <td>Utiliza discos magnéticos giratorios y ofrece capacidades amplias.</td>
    <td>Almacenamiento de archivos y documentos.</td>
</tr>
<tr>
    <td>SSD SATA</td>
    <td>Utiliza memoria electrónica y ofrece mayor velocidad que un HDD.</td>
    <td>Mejorar el rendimiento de computadoras compatibles.</td>
</tr>
<tr>
    <td>SSD NVMe M.2</td>
    <td>Es una unidad compacta que puede alcanzar velocidades de transferencia elevadas.</td>
    <td>Equipos con ranura M.2 compatible.</td>
</tr>
</tbody>
</table>

<h2>Herramientas y materiales necesarios</h2>

<ul>
    <li>Desarmador Phillips adecuado para el equipo.</li>
    <li>Unidad de almacenamiento nueva y compatible.</li>
    <li>Pulsera antiestática.</li>
    <li>Recipiente para organizar los tornillos.</li>
    <li>Adaptador SATA a USB, si necesitas transferir información.</li>
    <li>Memoria USB de instalación de Windows, si se instalará nuevamente el sistema.</li>
    <li>Dispositivo externo para realizar copias de seguridad.</li>
</ul>

<h2>¿Qué revisar antes de comprar un disco?</h2>

<table>
<thead>
<tr>
    <th>Característica</th>
    <th>Qué debes comprobar</th>
    <th>Importancia</th>
</tr>
</thead>
<tbody>
<tr>
    <td>Capacidad</td>
    <td>250 GB, 500 GB, 1 TB o más.</td>
    <td>Determina cuánto contenido puedes almacenar.</td>
</tr>
<tr>
    <td>Conexión</td>
    <td>SATA o M.2 NVMe, según el equipo.</td>
    <td>Permite conectar correctamente la unidad.</td>
</tr>
<tr>
    <td>Tamaño</td>
    <td>2.5 pulgadas, 3.5 pulgadas o formato M.2.</td>
    <td>Determina si cabe en el compartimento correspondiente.</td>
</tr>
<tr>
    <td>Compatibilidad</td>
    <td>Especificaciones de la tarjeta madre y del fabricante.</td>
    <td>Evita comprar una unidad que no funcione con el equipo.</td>
</tr>
</tbody>
</table>

<h2>Procedimiento paso a paso</h2>

<ol>
    <li>
        <strong>Respalda tus archivos:</strong>
        Guarda documentos, fotografías, videos y demás información
        importante en una unidad externa o en otro lugar seguro.
    </li>

    <li>
        <strong>Apaga la computadora:</strong>
        Apaga completamente el equipo y desconecta el cable de alimentación.
        En laptops, sigue las indicaciones del fabricante para desconectar
        la batería de forma segura.
    </li>

    <li>
        <strong>Prepara el área de trabajo:</strong>
        Utiliza una mesa limpia, seca y bien iluminada. Toma precauciones
        para evitar descargas de electricidad estática.
    </li>

    <li>
        <strong>Identifica la unidad:</strong>
        Consulta el manual de la computadora para localizar el disco duro
        y conocer cómo acceder a su compartimento.
    </li>

    <li>
        <strong>Retira la unidad anterior:</strong>
        Sigue las instrucciones del fabricante para desconectar los cables
        o retirar el módulo de almacenamiento sin forzar sus conexiones.
    </li>

    <li>
        <strong>Prepara el nuevo disco:</strong>
        Comprueba que la nueva unidad tenga el tamaño, formato y conexión
        adecuados para la computadora.
    </li>

    <li>
        <strong>Instala la nueva unidad:</strong>
        Coloca el repuesto en el espacio correspondiente y asegúrate
        de que quede correctamente sujeto.
    </li>

    <li>
        <strong>Realiza una revisión:</strong>
        Comprueba que las conexiones estén correctamente colocadas
        y que no queden tornillos ni herramientas sueltas.
    </li>

    <li>
        <strong>Cierra el equipo:</strong>
        Coloca nuevamente las cubiertas y asegúrate de que estén
        correctamente ajustadas.
    </li>

    <li>
        <strong>Comprueba el funcionamiento:</strong>
        Enciende la computadora y verifica que el sistema reconozca
        la nueva unidad de almacenamiento.
    </li>
</ol>

<h2>Instalación del sistema operativo</h2>

<p>
Cuando se instala un disco nuevo, es posible que no tenga un sistema
operativo. En ese caso, será necesario instalar Windows mediante
una memoria USB de instalación o restaurar una copia de seguridad.
</p>

<p>
Durante la instalación se debe seleccionar correctamente la unidad
de destino y comprobar que los archivos importantes estén respaldados.
</p>

<p>
Consulta nuestra guía de
<a href="{{ route('instalarwindows') }}">instalación de Windows</a>
para conocer más sobre este procedimiento.
</p>

<h2>Cómo comprobar que el nuevo disco funciona</h2>

<ul>
    <li>Verifica que la computadora reconozca la unidad.</li>
    <li>Comprueba que la capacidad de almacenamiento sea correcta.</li>
    <li>Revisa que el sistema operativo inicie correctamente.</li>
    <li>Comprueba que los archivos puedan guardarse y abrirse.</li>
    <li>Realiza una prueba de lectura y escritura.</li>
    <li>Revisa que no aparezcan mensajes de error relacionados con el almacenamiento.</li>
</ul>

<h2>Errores comunes al cambiar el disco duro</h2>

<ul>
    <li><strong>No realizar un respaldo:</strong> puede provocar la pérdida de archivos importantes.</li>
    <li><strong>Comprar una unidad incompatible:</strong> puede impedir su instalación o funcionamiento.</li>
    <li><strong>Forzar los conectores:</strong> puede dañar los puertos o las conexiones.</li>
    <li><strong>No sujetar correctamente el disco:</strong> puede provocar movimientos o vibraciones.</li>
    <li><strong>Olvidar instalar el sistema operativo:</strong> una unidad nueva puede no iniciar por sí sola.</li>
    <li><strong>No comprobar el funcionamiento:</strong> impide detectar problemas después del reemplazo.</li>
</ul>

<div class="consejo">
    Consejo: si tu computadora todavía utiliza un HDD y es compatible,
    cambiarlo por un SSD puede mejorar considerablemente el tiempo de
    inicio y la velocidad al abrir programas. Antes de comprarlo,
    comprueba las conexiones y especificaciones del equipo.
</div>

<h2>Preguntas frecuentes</h2>

<details>
    <summary>¿Cuál es la diferencia entre un HDD y un SSD?</summary>
    <p>
        El HDD utiliza discos magnéticos giratorios para almacenar información,
        mientras que el SSD utiliza memoria electrónica. Generalmente,
        el SSD ofrece mayor velocidad y resistencia a movimientos.
    </p>
</details>

<details>
    <summary>¿Puedo cambiar un HDD por un SSD?</summary>
    <p>
        Sí, siempre que el equipo sea compatible con el formato y la conexión
        de la nueva unidad. También puedes transferir la información
        mediante un proceso de clonación cuando sea posible.
    </p>
</details>

<details>
    <summary>¿Se pierden mis archivos al cambiar el disco?</summary>
    <p>
        Los archivos que están almacenados únicamente en el disco anterior
        no aparecerán automáticamente en el nuevo. Por eso es importante
        realizar un respaldo o transferir la información antes del cambio.
    </p>
</details>

<details>
    <summary>¿Es necesario instalar Windows nuevamente?</summary>
    <p>
        Si el nuevo disco está vacío, necesitarás instalar un sistema operativo
        o restaurar una copia de seguridad para poder utilizar la computadora
        normalmente.
    </p>
</details>

<details>
    <summary>¿Cuánto tiempo dura un disco duro?</summary>
    <p>
        La duración depende de la calidad, el uso, las condiciones de temperatura
        y otros factores. Es recomendable revisar periódicamente su estado
        y mantener copias de seguridad.
    </p>
</details>

<details>
    <summary>¿Puedo utilizar un disco duro externo?</summary>
    <p>
        Sí. Un disco externo permite guardar copias de seguridad, fotografías,
        documentos y otros archivos mediante una conexión USB.
    </p>
</details>

<h2>Importancia del mantenimiento del almacenamiento</h2>

<p>
El almacenamiento es fundamental para el funcionamiento de una computadora.
Mantener una unidad en buen estado, revisar periódicamente sus condiciones
y realizar copias de seguridad ayuda a proteger la información y evitar
pérdidas importantes.
</p>

<p>
<strong>Recuerda:</strong> antes de cambiar un disco duro, verifica la
compatibilidad del repuesto y protege tus archivos mediante un respaldo.
Si la unidad presenta daños físicos o contiene información importante
que no puedes recuperar, solicita ayuda técnica especializada.
</p>

<h2>Temas relacionados</h2>

<p>
    <a href="{{ route('instalarwindows') }}">Instalación de Windows</a> |
    <a href="{{ route('limpiezainterna') }}">Limpieza interna</a> |
    <a href="{{ route('repuestos') }}">Compra de repuestos</a>
</p>

@endsection
