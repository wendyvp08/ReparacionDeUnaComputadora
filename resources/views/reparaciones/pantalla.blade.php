
@extends('layouts.app')

@section('titulo','Pantalla')

@section('contenido')

<h1>Cambio de pantalla de laptop</h1>

<img class="imagen lado" src="{{ asset('imagenes/laptop.svg') }}" alt="Pantalla de una computadora portátil">

<p>
    La pantalla es uno de los componentes principales de una laptop,
    ya que permite visualizar imágenes, textos, videos y programas.
    Está conectada a la tarjeta madre mediante un cable de video
    que transmite la señal de imagen.
</p>

<p>
    Cuando presenta daños físicos, líneas, parpadeos o problemas
    de visualización, puede ser necesario realizar un diagnóstico
    y, si se confirma la falla, reemplazarla por una compatible.
</p>

<div class="limpiar"></div>

@include('partials.ficha',[
    'tiempo'=>'Depende del modelo',
    'nivel'=>'Intermedio',
    'costo'=>'Depende de la pantalla',
    'herramientas'=>'Manual del fabricante y pantalla compatible'
])

<h2>1. Función de la pantalla</h2>

<ul>
    <li>Mostrar la información procesada por la computadora.</li>
    <li>Permitir la interacción visual con el sistema operativo.</li>
    <li>Reproducir imágenes y contenido multimedia.</li>
    <li>Mostrar ventanas, aplicaciones y documentos.</li>
</ul>

<h2>2. Tipos de pantallas para laptop</h2>

<h3>LCD</h3>
<p>
    Utiliza cristales líquidos para formar imágenes y necesita
    un sistema de iluminación para mostrar el contenido.
</p>

<h3>LED</h3>
<p>
    Es una pantalla LCD que utiliza iluminación mediante LED.
    Es una tecnología muy común en computadoras portátiles.
</p>

<h3>IPS</h3>
<p>
    Es un tipo de panel LCD que ofrece buenos ángulos de visión
    y una reproducción de colores generalmente más uniforme.
</p>

<h3>OLED</h3>
<p>
    Cada píxel produce su propia luz, lo que permite obtener
    negros profundos y un alto contraste.
</p>

<h2>3. Señales de una pantalla dañada</h2>

<ul>
    <li>La pantalla presenta grietas o roturas.</li>
    <li>Aparecen líneas verticales u horizontales.</li>
    <li>Se observan manchas o zonas oscuras.</li>
    <li>La imagen parpadea constantemente.</li>
    <li>La pantalla permanece negra aunque la laptop encienda.</li>
    <li>Existen zonas donde la imagen no se visualiza correctamente.</li>
</ul>

<h2>4. Diagnóstico antes del reemplazo</h2>

<p>
    No todos los problemas de imagen significan que la pantalla
    esté dañada. También pueden estar relacionados con el cable
    de video, la tarjeta gráfica o el sistema.
</p>

<ul>
    <li>Comprueba que la laptop encienda correctamente.</li>
    <li>Observa si aparecen imágenes durante el inicio del equipo.</li>
    <li>Comprueba si el problema también aparece en una pantalla externa.</li>
    <li>Identifica si existen daños físicos visibles.</li>
    <li>Solicita una revisión técnica si no se identifica la causa.</li>
</ul>

<div class="consejo">
    <strong>Importante:</strong> Si una pantalla externa funciona
    correctamente, puede existir un problema en la pantalla integrada
    o en su conexión, pero esto no confirma por sí solo cuál componente
    está dañado.
</div>

<h2>5. Compatibilidad de la pantalla</h2>

<p>
    Antes de adquirir una pantalla nueva, es necesario verificar
    sus características técnicas para evitar incompatibilidades.
</p>

<table>
    <thead>
        <tr>
            <th>Característica</th>
            <th>Qué se debe comprobar</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Modelo</td>
            <td>Número de parte de la pantalla original.</td>
        </tr>
        <tr>
            <td>Tamaño</td>
            <td>Medida diagonal en pulgadas.</td>
        </tr>
        <tr>
            <td>Resolución</td>
            <td>Por ejemplo, HD, Full HD o superior.</td>
        </tr>
        <tr>
            <td>Conector</td>
            <td>Tipo, ubicación y cantidad de pines.</td>
        </tr>
        <tr>
            <td>Frecuencia</td>
            <td>Compatibilidad con los Hz admitidos por el equipo.</td>
        </tr>
        <tr>
            <td>Montaje</td>
            <td>Posición de soportes y puntos de fijación.</td>
        </tr>
    </tbody>
</table>

<h2>6. Herramientas y materiales</h2>

<ul>
    <li>Destornilladores de precisión adecuados.</li>
    <li>Herramientas plásticas de apertura.</li>
    <li>Paño de microfibra.</li>
    <li>Superficie de trabajo limpia y protegida.</li>
    <li>Pantalla de reemplazo compatible.</li>
    <li>Manual de servicio del fabricante.</li>
</ul>

<h2>7. Procedimiento general de reemplazo</h2>

<p>
    El cambio de pantalla depende del diseño de cada laptop.
    Algunos modelos utilizan marcos con tornillos, mientras que
    otros tienen piezas sujetas mediante adhesivos o sistemas
    especiales de montaje.
</p>

<ol>
    <li>Identifica el modelo exacto de la laptop.</li>
    <li>Consulta el manual de servicio para conocer el procedimiento autorizado.</li>
    <li>Apaga completamente el equipo y desconecta el cargador.</li>
    <li>Comprueba el tipo de batería y el procedimiento de desconexión indicado por el fabricante.</li>
    <li>Verifica que la pantalla nueva tenga las especificaciones compatibles.</li>
    <li>Solicita a una persona capacitada realizar el desmontaje y la desconexión del cable de video.</li>
    <li>Comprueba que la nueva pantalla funcione correctamente antes de cerrar el equipo.</li>
</ol>

<div class="consejo">
    <strong>Precaución:</strong> No fuerces el marco ni tires del cable
    de video. Los conectores y las piezas de la pantalla son delicados.
    Si no tienes experiencia, es mejor que el reemplazo lo realice
    un técnico especializado.
</div>

<h2>8. Problemas después del cambio</h2>

<table>
    <thead>
        <tr>
            <th>Problema</th>
            <th>Posible causa</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Pantalla negra</td>
            <td>Conexión incorrecta o pantalla incompatible.</td>
        </tr>
        <tr>
            <td>Imagen con líneas</td>
            <td>Problema de panel o conexión.</td>
        </tr>
        <tr>
            <td>Resolución incorrecta</td>
            <td>Configuración o controlador de video.</td>
        </tr>
        <tr>
            <td>Parpadeo</td>
            <td>Problema de pantalla, conexión o alimentación.</td>
        </tr>
        <tr>
            <td>Colores diferentes</td>
            <td>Características del panel o configuración de imagen.</td>
        </tr>
    </tbody>
</table>

<h2>9. Cuidados para evitar daños</h2>

<ul>
    <li>No presiones la pantalla con objetos pesados.</li>
    <li>Evita cerrar la laptop cuando haya objetos sobre el teclado.</li>
    <li>Limpia la superficie con un paño de microfibra adecuado.</li>
    <li>No rocíes líquidos directamente sobre la pantalla.</li>
    <li>Transporta la laptop en una funda protectora.</li>
    <li>Abre y cierra la tapa sin aplicar fuerza excesiva.</li>
</ul>

<h2>Conclusión</h2>

<p>
    La pantalla permite visualizar toda la información de una laptop.
    Cuando presenta daños, es importante realizar un diagnóstico
    antes de comprar un reemplazo. Elegir una pantalla compatible
    y realizar una instalación adecuada ayuda a recuperar el
    funcionamiento visual del equipo y evitar daños adicionales.
</p>

<h2>Temas relacionados</h2>

<ul>
    <li><a href="{{ route('seguridad') }}">Medidas de seguridad</a></li>
    <li><a href="{{ route('repuestos') }}">Repuestos de computadora</a></li>
    <li><a href="{{ route('mantenimiento') }}">Mantenimiento preventivo</a></li>
    <li><a href="{{ route('temperaturas') }}">Temperaturas de la computadora</a></li>
</ul>

@endsection
