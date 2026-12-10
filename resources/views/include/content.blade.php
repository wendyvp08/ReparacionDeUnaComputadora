
<div class="layout">

    <aside class="sidebar sidebar-izquierda">
        <p class="side-title">Mapa del sitio</p>

        <ul class="site-links">
            <li class="group">Principal</li>
            <li><a href="{{ route('inicio') }}">⌂ Inicio</a></li>
            <li><a href="{{ route('acercade') }}">Acerca del proyecto</a></li>
            <li><a href="{{ route('contacto') }}">Contacto</a></li>
            <li><a href="{{ route('mapa') }}">Mapa completo</a></li>

            <li class="group">Aprende</li>
            <li><a href="{{ route('guias.index') }}">Guías</a></li>
            <li><a href="{{ route('categorias.index') }}">Categorías</a></li>
            <li><a href="{{ route('herramientas.index') }}">Herramientas</a></li>
            <li><a href="{{ route('diagnostico') }}">Diagnóstico</a></li>

            <li class="group">Reparación y cuidado</li>
            <li><a href="{{ route('reparaciones') }}">Reparaciones</a></li>
            <li><a href="{{ route('mantenimiento') }}">Mantenimiento</a></li>
            <li><a href="{{ route('calendario') }}">Calendario</a></li>

            <li class="group">Sistemas</li>
            <li><a href="{{ route('sistemas.index') }}">Sistemas operativos</a></li>
            <li><a href="{{ route('windows') }}">Windows</a></li>
            <li><a href="{{ route('linux') }}">Linux</a></li>

           <li class="group">Consultas</li>
           <li><a href="{{ route('consultas.crear') }}">Enviar consulta</a></li>
           <li><a href="{{ route('admin.login') }}">Ver consultas</a></li>
        </ul>
    </aside>

    <main class="content-panel">

        @if(session('mensaje'))
            <p class="aviso">{{ session('mensaje') }}</p>
        @endif

        @yield('contenido')

        <div class="limpiar"></div>

    </main>

    <aside class="sidebar sidebar-derecha">

        <p class="side-title">Explora y consulta</p>

        <div class="side-card">
            <strong>¿Problemas con tu equipo?</strong>
            <p>Describe la falla y consulta las opciones para encontrar orientación.</p>
            <a class="side-cta" href="{{ route('consultas.crear') }}">Enviar consulta →</a>
        </div>

        <div class="side-card">
            <strong>Diagnóstico rápido</strong>
            <p>Identifica síntomas, revisa posibles causas y sigue recomendaciones.</p>
            <a class="side-cta" href="{{ route('diagnostico') }}">Ir al diagnóstico →</a>
        </div>

        <div class="side-card">
            <strong>Consejo de mantenimiento</strong>
            <p>Mantén tu equipo limpio, ventilado y actualizado para prolongar su vida útil.</p>
            <a class="side-cta" href="{{ route('mantenimiento') }}">Ver mantenimiento →</a>
        </div>

    </aside>

</div>
