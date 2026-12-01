
@extends('layouts.app')
@section('titulo','Síntomas')
@section('contenido')

<h1>Síntomas comunes en una computadora</h1>

<p>
    Las computadoras pueden presentar diferentes fallas durante su uso.
    Algunos problemas afectan el encendido, otros provocan lentitud,
    errores en la pantalla o dificultades para utilizar los dispositivos.
    Identificar los síntomas permite realizar un diagnóstico y encontrar
    una solución adecuada.
</p>

<h2>Tabla de síntomas, causas y soluciones</h2>

<table>
    <thead>
        <tr>
            <th>Síntoma</th>
            <th>Causa probable</th>
            <th>Solución</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>No enciende</td>
            <td>Fuente de alimentación, cable o conexión eléctrica dañada.</td>
            <td>Revisar las conexiones y comprobar el cable. Solicitar revisión de la fuente.</td>
        </tr>

        <tr>
            <td>Se apaga solo</td>
            <td>Sobrecalentamiento o problemas de alimentación.</td>
            <td>Revisar la ventilación, los ventiladores y las temperaturas.</td>
        </tr>

        <tr>
            <td>Pantalla negra</td>
            <td>Problemas de RAM, monitor, cable de video o tarjeta gráfica.</td>
            <td>Comprobar el monitor y sus conexiones. Revisar la memoria RAM con el equipo desconectado.</td>
        </tr>

        <tr>
            <td>Muy lento</td>
            <td>Disco lleno, poca memoria RAM o programas innecesarios.</td>
            <td>Liberar espacio, revisar los programas de inicio y comprobar el estado del almacenamiento.</td>
        </tr>

        <tr>
            <td>Ruido de clics</td>
            <td>Posible daño mecánico en el disco duro.</td>
            <td>Dejar de utilizar el disco si es posible, respaldar la información si todavía se puede acceder y solicitar revisión técnica.</td>
        </tr>

        <tr>
            <td>Se reinicia constantemente</td>
            <td>Errores del sistema, controladores o problemas de hardware.</td>
            <td>Revisar los mensajes de error, los controladores y los componentes.</td>
        </tr>

        <tr>
            <td>Teclado no funciona</td>
            <td>Cable desconectado, controlador dañado o teclado defectuoso.</td>
            <td>Comprobar la conexión, probar otro puerto o revisar los controladores.</td>
        </tr>

        <tr>
            <td>Mouse no responde</td>
            <td>Problemas de conexión, batería o controlador.</td>
            <td>Revisar el cable o la batería y probar otro puerto USB.</td>
        </tr>

        <tr>
            <td>No hay conexión a internet</td>
            <td>Problemas del router, adaptador de red o configuración.</td>
            <td>Comprobar la conexión, reiniciar el router y revisar la configuración de red.</td>
        </tr>

        <tr>
            <td>Se calienta demasiado</td>
            <td>Acumulación de polvo o ventilación deficiente.</td>
            <td>Revisar los ventiladores y realizar una limpieza adecuada.</td>
        </tr>

        <tr>
            <td>La computadora se congela</td>
            <td>Falta de memoria, errores de software o fallas de hardware.</td>
            <td>Revisar el consumo de recursos, los programas instalados y el estado de los componentes.</td>
        </tr>

        <tr>
            <td>No reconoce una USB</td>
            <td>Puerto dañado, memoria defectuosa o problemas de controladores.</td>
            <td>Probar otro puerto y comprobar la memoria USB en otro equipo.</td>
        </tr>

        <tr>
            <td>No reproduce sonido</td>
            <td>Controladores de audio o dispositivo de salida incorrecto.</td>
            <td>Comprobar el volumen, la salida de audio y los controladores.</td>
        </tr>

        <tr>
            <td>Windows no inicia</td>
            <td>Archivos del sistema dañados o problemas de arranque.</td>
            <td>Utilizar las herramientas de recuperación del sistema operativo.</td>
        </tr>

        <tr>
            <td>La pantalla parpadea</td>
            <td>Cable defectuoso, frecuencia incorrecta o controlador gráfico.</td>
            <td>Revisar las conexiones y actualizar el controlador de video.</td>
        </tr>
    </tbody>
</table>

<h2>¿Cómo identificar una falla?</h2>

<p>
    Para identificar correctamente un problema, es necesario observar
    el comportamiento de la computadora y recopilar información sobre
    lo que sucede. No todas las fallas tienen la misma causa, por lo que
    es importante revisar diferentes posibilidades antes de cambiar
    cualquier componente.
</p>

<ol>
    <li><strong>Observar el problema:</strong> identificar cuándo ocurre y qué comportamiento presenta el equipo.</li>
    <li><strong>Escuchar los sonidos:</strong> prestar atención a pitidos, ventiladores ruidosos o sonidos anormales.</li>
    <li><strong>Revisar las conexiones:</strong> comprobar que los cables estén conectados correctamente.</li>
    <li><strong>Analizar los mensajes:</strong> leer los avisos y códigos de error que aparecen en la pantalla.</li>
    <li><strong>Realizar pruebas:</strong> comprobar los componentes y programas relacionados con la falla.</li>
    <li><strong>Registrar los resultados:</strong> anotar las observaciones para determinar la causa más probable.</li>
</ol>

<h2>Recomendaciones para solucionar problemas</h2>

<ul>
    <li>Realizar un respaldo de los archivos importantes antes de reparaciones que puedan afectar la información.</li>
    <li>No reemplazar componentes sin comprobar primero que estén dañados.</li>
    <li>Mantener actualizado el sistema operativo y los controladores.</li>
    <li>Evitar instalar programas de fuentes desconocidas.</li>
    <li>Realizar mantenimiento preventivo periódicamente.</li>
    <li>Consultar con un técnico cuando la falla requiera conocimientos o herramientas especializadas.</li>
</ul>

<h2>Importancia del diagnóstico</h2>

<p>
    El diagnóstico es una parte fundamental de la reparación de computadoras,
    porque permite conocer el origen de los problemas y elegir el procedimiento
    adecuado. Una revisión correcta ayuda a evitar gastos innecesarios,
    prevenir daños adicionales y recuperar el funcionamiento del equipo.
</p>

@endsection
