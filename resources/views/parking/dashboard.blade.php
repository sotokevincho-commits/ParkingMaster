@extends('layouts.parking')

@section('title', 'Panel de Control | Parking Master')

@section('content')
@php
  $totalCeldas = $espacios->count();
  $ocupadas = $espacios->filter(fn($e) => strtolower((string) $e->estado) === 'ocupado')->count();
  $disponibles = $totalCeldas - $ocupadas;
  $placasPorEspacio = $movimientosActivos->keyBy(fn($m) => $m->numeroEspacio . '|' . $m->nombreParqueadero);
@endphp

<div class="app-layout">
  <!-- Sidebar -->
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
        <a href="{{ route('parking.dashboard') }}" class="nav-item active">Panel General</a>
      </nav>
    </div>

    <div class="sidebar-footer">
      <div class="user-chip">
        <span class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'OP', 0, 2)) }}</span>
        <div>
          <strong>{{ auth()->user()->name ?? 'Operador' }}</strong>
          <small>Turno Activo</small>
        </div>
      </div>

      <form action="{{ route('logout') }}" method="POST" id="logout-form">
        @csrf
        <button type="button" id="btn-logout" class="btn btn-danger-outline btn-full">Cerrar Sesión</button>
      </form>
    </div>
  </aside>

  <!-- Contenido Principal -->
  <main class="main-content">
    <header class="topbar">
      <div>
        <h1>Control de Parqueadero</h1>
        <p class="subtitle">{{ \Carbon\Carbon::now()->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY') }}</p>
      </div>
      <div class="tarifa-badge">
        Tarifas activas: <strong>{{ $tarifas->count() }} categorías (por minuto)</strong>
      </div>
    </header>

    <!-- KPIs -->
    <section class="kpi-grid">
      <div class="kpi-card">
        <span class="kpi-label">Celdas Totales</span>
        <strong class="kpi-value">{{ $totalCeldas }}</strong>
      </div>
      <div class="kpi-card available">
        <span class="kpi-label">Disponibles</span>
        <strong class="kpi-value">{{ $disponibles }}</strong>
      </div>
      <div class="kpi-card occupied">
        <span class="kpi-label">Ocupadas</span>
        <strong class="kpi-value">{{ $ocupadas }}</strong>
      </div>
      <div class="kpi-card revenue">
        <span class="kpi-label">Recaudo Hoy</span>
        <strong class="kpi-value">${{ number_format($recaudoHoy, 0, ',', '.') }}</strong>
      </div>
    </section>

    <!-- Formulario de Ingreso + Mapa de Celdas -->
    <section class="workspace-grid">
      <!-- Registrar Ingreso -->
      <div class="card">
        <h3>Registrar Ingreso de Vehículo</h3>
        <form action="{{ route('movimientos.store') }}" method="POST" id="entry-form">
          @csrf
          <div class="form-group">
            <label for="plate-input">Placa del Vehículo *</label>
            <input type="text" id="plate-input" name="placa" placeholder="Ej: ABC-123" maxlength="10" required />
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="vehicle-type">Tipo / Tarifa *</label>
              <select id="vehicle-type" name="tipo" required>
                @forelse($tarifas as $tarifa)
                  <option value="{{ $tarifa->tipoVehiculo }}">
                    {{ $tarifa->tipoVehiculo }} (${{ number_format($tarifa->valorPorHora, 0, ',', '.') }}/min)
                  </option>
                @empty
                  <option value="">Sin tarifas registradas</option>
                @endforelse
              </select>
            </div>

            <div class="form-group">
              <label for="slot-select">Celda Disponible *</label>
              <select id="slot-select" name="espacio" required>
                @forelse($espacios->filter(fn($e) => strtolower((string) $e->estado) !== 'ocupado') as $espacio)
                  <option value="{{ $espacio->numero }}|{{ $espacio->nombreParqueadero }}">
                    {{ $espacio->numero }} ({{ $espacio->tipoVehiculo ?? 'General' }})
                  </option>
                @empty
                  <option value="">No hay celdas libres</option>
                @endforelse
              </select>
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="marca-input">Marca (Opcional)</label>
              <input type="text" id="marca-input" name="marca" placeholder="Ej: Mazda / Yamaha" />
            </div>
            <div class="form-group">
              <label for="color-input">Color (Opcional)</label>
              <input type="text" id="color-input" name="color" placeholder="Ej: Negro" />
            </div>
          </div>

          <button type="submit" class="btn btn-primary btn-full">Registrar Entrada</button>
        </form>
      </div>

      <!-- Mapa de Celdas -->
      <div class="card">
        <div class="card-header">
          <h3>Estado de Celdas</h3>
          <div class="legend">
            <span><i class="dot free"></i> Disponible</span>
            <span><i class="dot busy"></i> Ocupada</span>
          </div>
        </div>

        <div class="slots-grid">
          @forelse($espacios as $espacio)
            @php
              $esOcupado = strtolower((string) $espacio->estado) === 'ocupado';
              $mov = $placasPorEspacio->get($espacio->numero . '|' . $espacio->nombreParqueadero);
            @endphp
            <div class="slot-box {{ $esOcupado ? 'busy' : 'free' }}">
              <span class="slot-code">{{ $espacio->numero }}</span>
              <span class="slot-status">
                {{ $esOcupado ? ($mov->placaVehiculo ?? 'Ocupada') : 'Disponible' }}
              </span>
            </div>
          @empty
            <p class="subtitle">No hay espacios de parqueo registrados en la base de datos.</p>
          @endforelse
        </div>
      </div>
    </section>

    <!-- Tabla de Vehículos Estacionados -->
    <section class="card table-section">
      <div class="card-header">
        <h3>Vehículos Estacionados Actualmente</h3>
        <input type="text" id="search-plate" class="search-input" placeholder="Filtrar por placa..." />
      </div>

      <div class="table-responsive">
        <table id="vehicles-table">
          <thead>
            <tr>
              <th>Mov #</th>
              <th>Celda</th>
              <th>Placa</th>
              <th>Tipo</th>
              <th>Hora Ingreso</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            @forelse($movimientosActivos as $mov)
              <tr data-placa="{{ strtoupper($mov->placaVehiculo) }}">
                <td><strong>#{{ str_pad($mov->idMovimiento, 5, '0', STR_PAD_LEFT) }}</strong></td>
                <td>{{ $mov->numeroEspacio }}</td>
                <td><strong>{{ $mov->placaVehiculo }}</strong></td>
                <td>{{ $mov->tipoVehiculoTarifa }}</td>
                <td>{{ $mov->horaIngreso->format('h:i A') }}</td>
                <td class="actions-cell">
                  <button type="button"
                          class="btn btn-success btn-checkout"
                          data-url="{{ route('movimientos.checkout', $mov->idMovimiento) }}"
                          data-placa="{{ $mov->placaVehiculo }}"
                          data-tipo="{{ $mov->tipoVehiculoTarifa }}"
                          data-espacio="{{ $mov->numeroEspacio }}"
                          data-ingreso="{{ $mov->horaIngreso->toIso8601String() }}"
                          data-valor-minuto="{{ $mov->tarifa->valorPorHora ?? 0 }}">
                    Cobrar / Salida
                  </button>

                  <button type="button"
                          class="btn btn-edit btn-edit-mov"
                          data-url="{{ route('movimientos.update', $mov->idMovimiento) }}"
                          data-placa="{{ $mov->placaVehiculo }}"
                          data-marca="{{ $mov->vehiculo->marca ?? '' }}"
                          data-color="{{ $mov->vehiculo->color ?? '' }}">
                    Editar
                  </button>

                  <button type="button"
                          class="btn btn-danger-outline btn-delete-mov"
                          data-url="{{ route('movimientos.destroy', $mov->idMovimiento) }}"
                          data-placa="{{ $mov->placaVehiculo }}"
                          data-espacio="{{ $mov->numeroEspacio }}">
                    Anular
                  </button>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" style="text-align:center; color:#94a3b8;">
                  No hay vehículos estacionados en este momento.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </main>
</div>

<!-- Formulario oculto reutilizable para Checkout, Edición y Anulación -->
<form id="dynamic-action-form" method="POST" style="display:none;">
  @csrf
  <input type="hidden" name="_method" id="dynamic-method" value="POST" />
  <div id="dynamic-inputs"></div>
</form>
@endsection