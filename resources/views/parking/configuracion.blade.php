@extends('layouts.parking')

@section('content')
<div class="app-layout">
  @include('parking.partials.sidebar')

  <main class="main-content">
    <header class="topbar">
      <div>
        <h1>Configuración</h1>
        <p class="subtitle">Administra las tarifas por minuto y los parámetros del parqueadero.</p>
      </div>
    </header>

    <div class="two-col-grid">
      <section class="panel-card">
        <h3 style="margin-bottom:1rem;">Tarifas Activas (Cobro por Minuto)</h3>
        @foreach($tarifas as $tarifa)
          <form action="{{ route('parking.tarifas.update', $tarifa->idTarifa) }}" method="POST" style="display:flex; gap:0.75rem; align-items:end; margin-bottom:1rem;">
            @csrf
            @method('PUT')
            <div class="form-group" style="flex:1; margin:0;">
              <label>{{ $tarifa->tipoVehiculo }} ($ / minuto)</label>
              <input type="number" step="1" name="valorPorHora" value="{{ (int) $tarifa->valorPorHora }}" required>
            </div>
            <button type="submit" class="btn-gold">Guardar</button>
          </form>
        @endforeach
      </section>

      <section class="panel-card">
        <h3 style="margin-bottom:1rem;">Información del Parqueadero</h3>
        <div class="form-group">
          <label>Nombre de la Sede</label>
          <input type="text" value="Parqueadero Central" readonly>
        </div>
        <div class="form-group">
          <label>Capacidad Total Configurada</label>
          <input type="text" value="{{ $totalEspacios }} espacios" readonly>
        </div>
        <div class="form-group">
          <label>Modalidad de Facturación</label>
          <input type="text" value="Fracción / Minuto exacto" readonly>
        </div>
      </section>
    </div>
  </main>
</div>
@endsection

