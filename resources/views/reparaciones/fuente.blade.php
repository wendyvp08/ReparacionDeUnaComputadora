
@extends('layouts.app')

@section('titulo','Fuente de poder')

@section('contenido')

<h1>Fuente de poder</h1>

<img class="imagen lado" src="{{ asset('imagenes/portada.svg') }}" alt="Fuente de poder de una computadora">

<p>
    La fuente de poder, también conocida como PSU (Power Supply Unit),
    es uno de los componentes fundamentales de una computadora.
    Su función principal es convertir la corriente alterna (CA)
    que recibe del enchufe en corriente continua (CC), que utilizan
    los componentes internos para funcionar.
</p>

<p>
    Además de proporcionar energía, regula los voltajes y ayuda
    a proteger el equipo contra determinadas irregularidades eléctricas.
    Una fuente de mala calidad, dañada o insuficiente puede provocar
    inestabilidad y afectar el funcionamiento de la computadora.
</p>

<div class="limpiar"></div>

@include('partials.ficha',[
    'tiempo'=>'20 a 30 minutos de revisión externa',
    'nivel'=>'Intermedio',
    'costo'=>'Depende de la capacidad y calidad',
    'herramientas'=>'Inspección visual y documentación del fabricante'
])

<h2>1. Funciones principales</h2>

<ul>
    <li><strong>Conversión eléctrica:</strong> transforma la corriente alterna en corriente continua.</li>
    <li><strong>Regulación de voltaje:</strong> proporciona niveles de tensión adecuados para los componentes.</li>
    <li><strong>Distribución de energía:</strong> suministra electricidad a la tarjeta madre, procesador, almacenamiento y tarjeta gráfica.</li>
    <li><strong>Protección eléctrica:</strong> incorpora mecanismos de protección ante determinadas condiciones anormales.</li>
    <li><strong>Estabilidad:</strong> ayuda a mantener un suministro eléctrico adecuado durante el funcionamiento.</li>
</ul>

<h2>2. Voltajes de la fuente de poder</h2>

<p>
    Las fuentes de alimentación modernas proporcionan diferentes
    líneas de voltaje para alimentar los componentes de la computadora.
</p>

<table>
    <thead>
        <tr>
            <th>Voltaje</th>
            <th>Función principal</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>+12 V</td>
            <td>Alimenta motores, ventiladores y diferentes circuitos de la computadora.</td>
        </tr>
        <tr>
            <td>+5 V</td>
            <td>Se utiliza en determinados circuitos y dispositivos.</td>
        </tr>
        <tr>
            <td>+3.3 V</td>
            <td>Alimenta diferentes circuitos electrónicos y componentes.</td>
        </tr>
        <tr>
            <td>5VSB</td>
            <td>Proporciona alimentación de espera cuando el equipo está apagado pero conectado.</td>
        </tr>
    </tbody>
</table>

<h2>3. Partes principales</h2>

<ul>
    <li><strong>Ventilador:</strong> ayuda a expulsar el calor generado durante su funcionamiento.</li>
    <li><strong>Carcasa:</strong> protege los componentes internos.</li>
    <li><strong>Conector ATX de 24 pines:</strong> proporciona alimentación principal a la tarjeta madre.</li>
    <li><strong>Conector EPS de 4 u 8 pines:</strong> suministra energía al procesador.</li>
    <li><strong>Conectores PCIe:</strong> proporcionan energía adicional a determinadas tarjetas gráficas.</li>
    <li><strong>Conectores SATA:</strong> alimentan unidades de almacenamiento y otros dispositivos.</li>
    <li><strong>Circuitos electrónicos:</strong> realizan la conversión, regulación y protección de la energía.</li>
</ul>

<h2>4. Tipos de fuentes de poder</h2>

<h3>Fuente ATX</h3>
<p>
    Es el formato más utilizado en computadoras de escritorio.
    Se encuentra en diferentes tamaños y capacidades.
</p>

<h3>Fuente SFX</h3>
<p>
    Es una fuente de tamaño reducido, diseñada principalmente
    para gabinetes compactos y computadoras pequeñas.
</p>

<h3>Fuente modular</h3>
<p>
    Permite conectar únicamente los cables necesarios,
    lo que facilita la organización dentro del gabinete.
</p>

<h3>Fuente semimodular</h3>
<p>
    Incluye algunos cables fijos y permite conectar otros
    según las necesidades del equipo.
</p>

<h3>Fuente no modular</h3>
<p>
    Tiene todos sus cables conectados permanentemente.
    Es una opción común en diferentes computadoras.
</p>

<h2>5. Capacidad y potencia</h2>

<p>
    La potencia de una fuente se mide en watts (W). Indica la cantidad
    de energía que puede suministrar bajo las condiciones especificadas
    por el fabricante.
</p>

<table>
    <thead>
        <tr>
            <th>Capacidad aproximada</th>
            <th>Uso habitual</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>300 a 450 W</td>
            <td>Equipos básicos de oficina.</td>
        </tr>
        <tr>
            <td>450 a 550 W</td>
            <td>Computadoras de uso general.</td>
        </tr>
        <tr>
            <td>550 a 750 W</td>
            <td>Equipos de mayor rendimiento.</td>
        </tr>
        <tr>
            <td>750 W o más</td>
            <td>Equipos de alto consumo, según sus componentes.</td>
        </tr>
    </tbody>
</table>

<div class="consejo">
    <strong>Importante:</strong> Estos valores son orientativos.
    La potencia adecuada depende del procesador, la tarjeta gráfica,
    los demás componentes y las recomendaciones de sus fabricantes.
    No se debe elegir una fuente solamente por su cantidad de watts.
</div>

<h2>6. Certificación 80 PLUS</h2>

<p>
    La certificación 80 PLUS identifica niveles de eficiencia energética
    de determinadas fuentes de alimentación. Una mayor eficiencia
    significa que se desperdicia menos energía en forma de calor
    al convertir la electricidad.
</p>

<ul>
    <li>80 PLUS White.</li>
    <li>80 PLUS Bronze.</li>
    <li>80 PLUS Silver.</li>
    <li>80 PLUS Gold.</li>
    <li>80 PLUS Platinum.</li>
    <li>80 PLUS Titanium.</li>
</ul>

<p>
    La certificación de eficiencia no garantiza por sí sola que una
    fuente tenga buena calidad o todas las protecciones necesarias.
    También se deben revisar el modelo, las especificaciones y las
    pruebas independientes.
</p>

<h2>7. Fallas más comunes</h2>

<table>
    <thead>
        <tr>
            <th>Problema</th>
            <th>Posible causa</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>No enciende la computadora</td>
            <td>Falta de alimentación o falla de la fuente.</td>
        </tr>
        <tr>
            <td>Apagados repentinos</td>
            <td>Suministro inestable, sobrecalentamiento u otra falla.</td>
        </tr>
        <tr>
            <td>Reinicios inesperados</td>
            <td>Problemas eléctricos, de hardware o software.</td>
        </tr>
        <tr>
            <td>Olor a quemado</td>
            <td>Posible daño eléctrico interno.</td>
        </tr>
        <tr>
            <td>Ruidos inusuales</td>
            <td>Posible problema en el ventilador u otro componente.</td>
        </tr>
    </tbody>
</table>

<h2>8. Cómo identificar una posible falla</h2>

<ol>
    <li>Comprueba que el cable de alimentación no esté dañado.</li>
    <li>Verifica que el contacto eléctrico funcione correctamente.</li>
    <li>Revisa el interruptor externo de la fuente, si dispone de uno.</li>
    <li>Observa si existen daños visibles en los cables y conectores.</li>
    <li>Identifica si la computadora presenta apagados o reinicios inesperados.</li>
    <li>Solicita una evaluación técnica para confirmar si la fuente está dañada.</li>
</ol>

<div class="consejo">
    <strong>Advertencia de seguridad:</strong> Nunca abras una fuente
    de poder ni intentes medir sus circuitos internos. Puede conservar
    cargas eléctricas peligrosas incluso después de desconectarla.
    Las pruebas eléctricas deben realizarlas técnicos capacitados.
</div>

<h2>9. Mantenimiento preventivo</h2>

<ul>
    <li>Mantener libres las entradas y salidas de ventilación.</li>
    <li>Evitar la acumulación de polvo en el exterior.</li>
    <li>Comprobar periódicamente el estado de los cables.</li>
    <li>Evitar colocar el gabinete en lugares sin ventilación.</li>
    <li>Utilizar una instalación eléctrica adecuada.</li>
    <li>Reemplazar la fuente cuando se confirme que está dañada.</li>
</ul>

<h2>10. Recomendaciones para elegir una fuente</h2>

<ul>
    <li>Calcular las necesidades energéticas de todos los componentes.</li>
    <li>Elegir una potencia adecuada y contar con margen suficiente.</li>
    <li>Comprobar que tenga los conectores necesarios.</li>
    <li>Verificar que sea compatible con el gabinete.</li>
    <li>Preferir fabricantes y modelos con buenas pruebas de calidad.</li>
    <li>Revisar las protecciones eléctricas y la garantía.</li>
</ul>

<h2>Conclusión</h2>

<p>
    La fuente de poder es indispensable para el funcionamiento de
    una computadora, ya que distribuye energía a todos sus componentes.
    Elegir un modelo adecuado y mantener sus ventilaciones limpias
    ayuda a mejorar la estabilidad y confiabilidad del equipo.
    Ante una falla, lo más seguro es solicitar una revisión técnica
    y reemplazar la unidad si es necesario.
</p>

<h2>Temas relacionados</h2>

<ul>
    <li><a href="{{ route('seguridad') }}">Medidas de seguridad</a></li>
    <li><a href="{{ route('mantenimiento') }}">Mantenimiento preventivo</a></li>
    <li><a href="{{ route('temperaturas') }}">Temperaturas de la computadora</a></li>
    <li><a href="{{ route('procesador') }}">El procesador</a></li>
</ul>

@endsection
