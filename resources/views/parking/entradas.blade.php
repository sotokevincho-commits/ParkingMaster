@extends('layouts.parking')

@section('content')
<div class="app-layout">
  @include('parking.partials.sidebar')

  <main class="main-content">
    <header class="topbar">
      <div>
        <h1>Registrar entrada</h1>
        <p class="subtitle">Registra un vehículo que ingresa al parqueadero.</p>
      </div>
    </header>

    <div class="two-col-grid">
      <!-- Formulario Izquierdo -->
      <section class="panel-card">
        <form action="{{ route('movimientos.store') }}" method="POST">
          @csrf
          <div class="form-group">
            <label for="placa">Placa del vehículo *</label>
            <input type="text" id="placa" name="placa" placeholder="Ej. ABC123" required style="text-transform:uppercase;">
          </div>

          <div class="form-group">
            <label for="idTarifa">Tipo de vehículo *</label>
            <select id="idTarifa" name="idTarifa" required>
              <option value="">Selecciona un tipo</option>
              @foreach($tarifas as $tarifa)
                <option value="{{ $tarifa->idTarifa }}">
                  {{ $tarifa->tipoVehiculo }} (${{ number_format($tarifa->valorPorHora, 0, ',', '.') }}/min)
                </option>
              @endforeach
            </select>
          </div>

          <div class="form-group">
            <label for="espacio">Espacio asignado *</label>
            <select id="espacio" name="espacio" required>
              <option value="">Selecciona un espacio</option>
              @foreach($espaciosDisponibles as $esp)
                <option value="{{ $esp->numero }}|{{ $esp->nombreParqueadero }}">
                  {{ $esp->numero }} — {{ $esp->nombreParqueadero }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label>Fecha de entrada</label>
              <input type="text" value="{{ now()->format('d/m/Y') }}" readonly>
            </div>
            <div class="form-group">
              <label>Hora de entrada</label>
              <input type="text" value="{{ now()->format('H:i') }}" readonly>
            </div>
          </div>

          <button type="submit" class="btn-gold" style="width:100%; padding:0.85rem; margin-top:0.5rem;">
            REGISTRAR ENTRADA
          </button>
        </form>
      </section>

      <!-- Tarjeta Derecha: Últimas entradas -->
      <section class="panel-card">
        <h3 style="margin-bottom: 1rem;">Últimas entradas</h3>
        <div class="activity-list">
          @forelse($ultimasEntradas as $item)
            <div class="activity-row">
              <strong>{{ $item->placaVehiculo }}</strong>
              <span style="color: var(--text-muted);">{{ $item->numeroEspacio ?? $item->espacio_numero ?? '-' }}</span>
              <span style="color: var(--text-muted);">{{ \Carbon\Carbon::parse($item->horaIngreso)->format('H:i') }}</span>
            </div>
          @empty
            <p class="subtitle">Aún no hay entradas registradas.</p>
          @endforelse
        </div>
      </section>
    </div>
  </main>
</div>
@endsection