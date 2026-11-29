<aside class="sidebar">
  <div>
    <div class="brand-logo">
      <div class="logo-badge">R</div>
      <div class="logo-text">
        <span>PARKING</span>
        <small>MASTER</small>
      </div>
    </div>

    <nav class="nav-menu">
      <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="fa-solid fa-house fa-fw"></i> Inicio
      </a>
      <a href="{{ route('parking.espacios') }}" class="nav-item {{ request()->routeIs('parking.espacios') ? 'active' : '' }}">
        <i class="fa-solid fa-table-cells-large fa-fw"></i> Gestión de espacios
      </a>
      <a href="{{ route('parking.entradas') }}" class="nav-item {{ request()->routeIs('parking.entradas') ? 'active' : '' }}">
        <i class="fa-solid fa-right-to-bracket fa-fw"></i> Registrar entrada
      </a>
      <a href="{{ route('parking.salidas') }}" class="nav-item {{ request()->routeIs('parking.salidas') ? 'active' : '' }}">
        <i class="fa-solid fa-right-from-bracket fa-fw"></i> Registrar salida
      </a>
      <a href="{{ route('parking.reservas') }}" class="nav-item {{ request()->routeIs('parking.reservas') ? 'active' : '' }}">
        <i class="fa-solid fa-calendar-days fa-fw"></i> Reservas
      </a>
      <a href="{{ route('parking.historial') }}" class="nav-item {{ request()->routeIs('parking.historial') ? 'active' : '' }}">
        <i class="fa-solid fa-clock-rotate-left fa-fw"></i> Historial
      </a>

      <hr style="border: 0; border-top: 1px solid var(--border-color); margin: 0.6rem 0;">

      <a href="{{ route('parking.configuracion') }}" class="nav-item {{ request()->routeIs('parking.configuracion') ? 'active' : '' }}">
        <i class="fa-solid fa-gear fa-fw"></i> Configuración
      </a>
    </nav>
  </div>

  <div class="sidebar-footer">
    <div class="user-card">
      <div class="user-avatar">
        {{ strtoupper(substr(Auth::user()->name ?? 'AD', 0, 2)) }}
      </div>
      <div class="user-info">
        <strong>{{ Auth::user()->name ?? 'Administrador' }}</strong>
        <small>Turno Activo</small>
      </div>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
      @csrf
    </form>
    <button type="button" id="btn-logout" class="btn-logout">
      <i class="fa-solid fa-arrow-right-from-bracket"></i> Cerrar Sesión
    </button>
  </div>
</aside>