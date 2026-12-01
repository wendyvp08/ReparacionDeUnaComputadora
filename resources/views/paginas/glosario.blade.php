
@extends('layouts.app')
@section('titulo','Glosario')
@section('contenido')

<h1>Glosario de informática y reparación</h1>

<p>
    En este glosario encontrarás definiciones de los términos más utilizados
    en informática, mantenimiento y reparación de computadoras. Su propósito
    es facilitar la comprensión de los componentes, herramientas y procesos
    que permiten mantener un equipo en buen funcionamiento.
</p>

<h2>Componentes internos de la computadora</h2>

<dl>
    <dt><abbr title="Unidad Central de Procesamiento">CPU</abbr></dt>
    <dd>Es el procesador y se considera el cerebro de la computadora, ya que se encarga de ejecutar instrucciones, realizar cálculos y procesar los datos de los programas.</dd>

    <dt><abbr title="Memoria de Acceso Aleatorio">RAM</abbr></dt>
    <dd>Es una memoria temporal que almacena los datos de los programas que se encuentran en uso. Una mayor capacidad de RAM permite trabajar con varias aplicaciones al mismo tiempo.</dd>

    <dt><abbr title="Unidad de Estado Sólido">SSD</abbr></dt>
    <dd>Es un dispositivo de almacenamiento que utiliza memoria electrónica para guardar información. Ofrece velocidades de lectura y escritura superiores a las de un disco duro tradicional.</dd>

    <dt><abbr title="Unidad de Disco Duro">HDD</abbr></dt>
    <dd>Es un dispositivo de almacenamiento que utiliza discos magnéticos giratorios para guardar documentos, fotografías, videos y programas.</dd>

    <dt><abbr title="Placa base">Motherboard</abbr></dt>
    <dd>Es la tarjeta principal de la computadora. Conecta todos los componentes, como el procesador, la memoria RAM, el almacenamiento y las tarjetas de expansión.</dd>

    <dt><abbr title="Unidad de Procesamiento Gráfico">GPU</abbr></dt>
    <dd>Es el componente encargado de procesar gráficos, imágenes y videos. Puede estar integrada en el procesador o instalada como una tarjeta gráfica independiente.</dd>

    <dt>Fuente de alimentación</dt>
    <dd>Es el componente que transforma la energía eléctrica y distribuye los voltajes necesarios para que funcionen las diferentes partes de la computadora.</dd>

    <dt>Disipador de calor</dt>
    <dd>Es una pieza metálica que ayuda a eliminar el calor producido por el procesador y otros componentes, evitando temperaturas demasiado elevadas.</dd>

    <dt>Ventilador</dt>
    <dd>Es un dispositivo que mueve el aire dentro del gabinete para mantener una temperatura adecuada y evitar el sobrecalentamiento.</dd>

    <dt>Tarjeta de red</dt>
    <dd>Es el componente que permite conectar la computadora a una red mediante un cable Ethernet o una conexión inalámbrica.</dd>
</dl>

<h2>Software y sistemas operativos</h2>

<dl>
    <dt>Sistema operativo</dt>
    <dd>Es el software principal que administra los recursos de la computadora y permite utilizar programas y dispositivos. Algunos ejemplos son Windows, Linux y macOS.</dd>

    <dt><abbr title="Sistema Básico de Entrada y Salida">BIOS</abbr></dt>
    <dd>Es un firmware que realiza comprobaciones básicas del hardware y ayuda a iniciar el equipo cuando se enciende.</dd>

    <dt>UEFI</dt>
    <dd>Es una interfaz de firmware moderna que reemplaza al BIOS tradicional en muchos equipos. Permite administrar el inicio del sistema y configurar diferentes opciones del hardware.</dd>

    <dt>Controladores (Drivers)</dt>
    <dd>Son programas que permiten que el sistema operativo se comunique correctamente con dispositivos como impresoras, tarjetas gráficas, teclados y adaptadores de red.</dd>

    <dt>Antivirus</dt>
    <dd>Es un programa de seguridad diseñado para detectar, bloquear y eliminar software malicioso que puede afectar el funcionamiento de la computadora.</dd>

    <dt>Malware</dt>
    <dd>Es cualquier programa creado con fines dañinos, como robar información, alterar archivos o afectar el funcionamiento del sistema.</dd>

    <dt>Firmware</dt>
    <dd>Es un tipo de software integrado en un dispositivo electrónico que controla sus funciones básicas y permite que el hardware opere correctamente.</dd>

    <dt>Partición</dt>
    <dd>Es una división lógica de una unidad de almacenamiento que permite organizar los datos y administrar diferentes espacios dentro de un mismo disco.</dd>
</dl>

<h2>Herramientas y materiales de reparación</h2>

<dl>
    <dt>Destornillador</dt>
    <dd>Es una herramienta utilizada para colocar o retirar tornillos durante el desmontaje y montaje de los componentes de una computadora.</dd>

    <dt>Pasta térmica</dt>
    <dd>Es un compuesto que mejora la transferencia de calor entre el procesador y el disipador, ayudando a mantener una temperatura adecuada.</dd>

    <dt>Aire comprimido</dt>
    <dd>Es un producto utilizado para retirar polvo y suciedad acumulada en ventiladores, rejillas y otras zonas de difícil acceso.</dd>

    <dt>Pulsera antiestática</dt>
    <dd>Es un accesorio de seguridad que ayuda a descargar la electricidad estática del cuerpo para reducir el riesgo de dañar componentes electrónicos.</dd>

    <dt>Alcohol isopropílico</dt>
    <dd>Es un líquido utilizado para limpiar determinados componentes electrónicos, siempre siguiendo las recomendaciones del fabricante y evitando encender el equipo mientras esté húmedo.</dd>

    <dt>Multímetro</dt>
    <dd>Es un instrumento de medición que permite comprobar valores eléctricos como voltaje, resistencia y continuidad.</dd>
</dl>

<h2>Conceptos de mantenimiento y reparación</h2>

<dl>
    <dt>Mantenimiento preventivo</dt>
    <dd>Consiste en realizar revisiones y limpiezas periódicas para evitar fallas, reducir la acumulación de polvo y prolongar la vida útil de la computadora.</dd>

    <dt>Mantenimiento correctivo</dt>
    <dd>Consiste en reparar o reemplazar componentes que presentan fallas para recuperar el funcionamiento normal del equipo.</dd>

    <dt>Formateo</dt>
    <dd>Es un procedimiento que prepara una unidad de almacenamiento para guardar información. En algunos procesos de reinstalación del sistema operativo puede implicar borrar los datos existentes.</dd>

    <dt>Respaldo de información</dt>
    <dd>Es una copia de seguridad de documentos, fotografías, videos y otros archivos importantes que permite recuperarlos en caso de pérdida o daño.</dd>

    <dt>Sobrecalentamiento</dt>
    <dd>Es el aumento excesivo de temperatura de los componentes internos. Puede provocar lentitud, apagados inesperados y problemas de funcionamiento.</dd>

    <dt>Diagnóstico</dt>
    <dd>Es el proceso de revisar y analizar una computadora para identificar el origen de una falla y determinar qué reparación necesita.</dd>

    <dt>Electricidad estática</dt>
    <dd>Es una acumulación de cargas eléctricas que puede descargarse al tocar un componente electrónico y ocasionar daños en sus circuitos.</dd>

    <dt>Reinicio</dt>
    <dd>Es el proceso de apagar y volver a iniciar el sistema para actualizar su funcionamiento o solucionar determinados problemas temporales.</dd>

    <dt>Arranque</dt>
    <dd>Es el proceso mediante el cual la computadora inicia sus componentes y carga el sistema operativo para quedar lista para utilizarse.</dd>
</dl>

<h2>Conexiones y dispositivos periféricos</h2>

<dl>
    <dt>USB</dt>
    <dd>Es un estándar de conexión que permite conectar dispositivos externos como memorias, teclados, ratones, impresoras y teléfonos.</dd>

    <dt>HDMI</dt>
    <dd>Es una conexión digital que transmite audio y video hacia monitores, televisores y proyectores.</dd>

    <dt>Ethernet</dt>
    <dd>Es una tecnología que permite conectar computadoras a una red mediante un cable, proporcionando comunicación entre dispositivos.</dd>

    <dt>Periféricos</dt>
    <dd>Son dispositivos externos que permiten introducir, recibir o almacenar información. Algunos ejemplos son el teclado, el ratón, el monitor y la impresora.</dd>

    <dt>Monitor</dt>
    <dd>Es un dispositivo de salida que muestra información visual, como imágenes, textos, videos y elementos del sistema operativo.</dd>

    <dt>Teclado</dt>
    <dd>Es un dispositivo de entrada que permite escribir textos, introducir comandos y controlar diferentes funciones de la computadora.</dd>

    <dt>Ratón (Mouse)</dt>
    <dd>Es un dispositivo de entrada que permite mover el cursor, seleccionar elementos y realizar acciones en la pantalla.</dd>
</dl>

<h2>Importancia de conocer estos términos</h2>

<p>
    Conocer los conceptos básicos de informática facilita la identificación
    de los componentes de una computadora y permite comprender mejor los
    procedimientos de mantenimiento y reparación. También ayuda a utilizar
    correctamente las herramientas, prevenir daños y reconocer posibles
    problemas antes de que se conviertan en fallas mayores.
</p>

@endsection
